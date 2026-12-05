<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\OutOfStockException;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function reserve(array $items): bool
    {
        if (empty($items)) {
            return true;
        }

        // Aggregate required quantities per variant and lock in deterministic ID order
        // so every component is validated before any stock is decremented.
        $requiredByVariant = [];
        foreach ($items as $item) {
            $variantId = (int) $item['variant_id'];
            $qty = (int) $item['qty'];
            if ($qty <= 0) {
                throw new \InvalidArgumentException('Quantity must be at least 1');
            }
            $requiredByVariant[$variantId] = ($requiredByVariant[$variantId] ?? 0) + $qty;
        }
        ksort($requiredByVariant);

        DB::transaction(function () use ($requiredByVariant) {
            $lockedVariants = [];

            foreach ($requiredByVariant as $variantId => $qty) {
                $variant = ProductVariant::where('id', $variantId)
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($variant->stock < $qty) {
                    throw new OutOfStockException($variant, $qty);
                }

                $lockedVariants[$variantId] = $variant;
            }

            foreach ($requiredByVariant as $variantId => $qty) {
                $lockedVariants[$variantId]->decrement('stock', $qty);
            }
        });

        return true;
    }

    public function release(array $items): void
    {
        DB::transaction(function () use ($items) {
            foreach ($items as $item) {
                $variant = ProductVariant::where('id', $item['variant_id'])
                    ->lockForUpdate()
                    ->first();

                if ($variant) {
                    $variant->increment('stock', $item['qty']);
                }
            }
        });
    }

    public function releaseForOrder(Order $order): void
    {
        if ($order->stock_released_at) {
            return;
        }

        $items = $order->items()->get(['variant_id', 'qty'])
            ->map(fn ($item) => ['variant_id' => $item->variant_id, 'qty' => $item->qty])
            ->all();

        if (! empty($items)) {
            $this->release($items);
            $order->update(['stock_released_at' => now()]);
        }
    }

    public function checkAvailability(array $items): array
    {
        $results = [];
        foreach ($items as $item) {
            $variant = ProductVariant::where('id', $item['variant_id'])
                ->where('is_active', true)
                ->first();

            $results[$item['variant_id']] = [
                'available' => $variant?->stock ?? 0,
                'requested' => $item['qty'],
                'sufficient' => ($variant?->stock ?? 0) >= $item['qty'],
            ];
        }

        return $results;
    }
}
