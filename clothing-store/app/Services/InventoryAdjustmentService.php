<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InventoryAdjustmentService
{
    /**
     * Adjust a single variant's stock atomically ('add', 'subtract', or 'set').
     */
    public function adjust(
        ProductVariant $variant,
        string $mode,
        int $quantity,
        ?User $by = null,
        ?string $reason = null,
        ?int $lowStockThreshold = null,
    ): ProductVariant {
        if ($quantity < 0) {
            throw new InvalidArgumentException(__('Quantity cannot be negative.'));
        }

        if (! in_array($mode, ['add', 'subtract', 'set'], true)) {
            throw new InvalidArgumentException(__('Invalid adjustment mode.'));
        }

        return DB::transaction(function () use ($variant, $mode, $quantity, $by, $reason, $lowStockThreshold): ProductVariant {
            /** @var ProductVariant $locked */
            $locked = ProductVariant::query()
                ->with(['product:id,name,sku', 'color:id,name'])
                ->lockForUpdate()
                ->findOrFail($variant->id);

            $oldStock = (int) $locked->stock;
            $newStock = match ($mode) {
                'add' => $oldStock + $quantity,
                'subtract' => max(0, $oldStock - $quantity),
                'set' => $quantity,
            };

            $delta = $newStock - $oldStock;
            $updates = ['stock' => $newStock];
            $thresholdChanged = false;

            if ($lowStockThreshold !== null && $lowStockThreshold >= 0 && $lowStockThreshold !== $locked->low_stock_threshold) {
                $updates['low_stock_threshold'] = $lowStockThreshold;
                $thresholdChanged = true;
            }

            if ($delta === 0 && ! $thresholdChanged) {
                return $locked;
            }

            $locked->update($updates);

            $sku = $locked->sku ?: "#{$locked->id}";
            $productName = $locked->product?->name ?? __('global.product');
            $deltaLabel = $delta > 0 ? "+{$delta}" : (string) $delta;
            $description = $delta !== 0
                ? "Stock adjusted ({$deltaLabel}) for {$productName} [{$sku}]: {$oldStock} → {$newStock}"
                : "Low-stock threshold updated for {$productName} [{$sku}]";

            $builder = activity('inventory')
                ->performedOn($locked)
                ->withProperties([
                    'variant_id' => $locked->id,
                    'product_id' => $locked->product_id,
                    'product_name' => $productName,
                    'sku' => $sku,
                    'size' => $locked->size,
                    'color' => $locked->color?->name,
                    'mode' => $mode,
                    'old_stock' => $oldStock,
                    'new_stock' => $newStock,
                    'delta' => $delta,
                    'low_stock_threshold' => $locked->low_stock_threshold,
                    'reason' => filled($reason) ? trim($reason) : null,
                ]);

            if ($by) {
                $builder->causedBy($by);
            }

            $builder->log($description);

            return $locked->fresh(['product', 'color']);
        });
    }

    /**
     * Adjust stock for a collection of variants inside a single transaction.
     *
     * @param  Collection<int, ProductVariant>  $variants
     */
    public function bulkAdjust(
        Collection $variants,
        string $mode,
        int $quantity,
        ?User $by = null,
        ?string $reason = null,
    ): int {
        return DB::transaction(function () use ($variants, $mode, $quantity, $by, $reason): int {
            $updated = 0;

            foreach ($variants as $variant) {
                $old = (int) $variant->stock;
                $result = $this->adjust($variant, $mode, $quantity, $by, $reason);

                if ((int) $result->stock !== $old) {
                    $updated++;
                }
            }

            return $updated;
        });
    }
}
