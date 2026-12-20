<?php

declare(strict_types=1);

namespace App\Filament\Resources\Inventory\Widgets;

use App\Models\ProductVariant;
use App\Services\SettingsService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Livewire\Attributes\On;

class InventoryStatsWidget extends BaseWidget
{
    protected ?string $pollingInterval = null;

    #[On('inventory-updated')]
    public function refreshStats(): void
    {
        // Trigger Livewire re-render after stock adjustments.
    }

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $threshold = app(SettingsService::class)->lowStockThreshold();

        $totalVariants = ProductVariant::query()->count();
        $activeVariants = ProductVariant::query()->where('is_active', true)->count();

        $totals = ProductVariant::query()
            ->join('products', 'products.id', '=', 'product_variants.product_id')
            ->where('product_variants.is_active', true)
            ->selectRaw('COALESCE(SUM(product_variants.stock), 0) as total_units')
            ->selectRaw('COALESCE(SUM(product_variants.stock * COALESCE(product_variants.price, products.price)), 0) as retail_value')
            ->first();

        $totalUnits = (int) ($totals?->total_units ?? 0);
        $retailValue = (int) ($totals?->retail_value ?? 0);

        $lowStockCount = ProductVariant::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->whereRaw('stock <= COALESCE(low_stock_threshold, ?)', [$threshold])
            ->count();

        $outOfStockCount = ProductVariant::query()
            ->where('is_active', true)
            ->where('stock', '<=', 0)
            ->count();

        $valueDescription = '৳'.number_format($retailValue / 100, 0).' '.__('retail stock value');

        if (auth()->user()?->can('view_cost_price')) {
            $costRow = ProductVariant::query()
                ->join('products', 'products.id', '=', 'product_variants.product_id')
                ->where('product_variants.is_active', true)
                ->selectRaw('COALESCE(SUM(product_variants.stock * COALESCE(products.cost_price, 0)), 0) as cost_value')
                ->first();
            $costValue = (int) ($costRow?->cost_value ?? 0);
            if ($costValue > 0) {
                $valueDescription .= ' · '.__('Cost').': ৳'.number_format($costValue / 100, 0);
            }
        }

        return [
            Stat::make(__('Total SKUs'), number_format($totalVariants))
                ->description(__(':count active variants', ['count' => $activeVariants]))
                ->descriptionIcon('heroicon-m-squares-2x2')
                ->color('info'),

            Stat::make(__('Units in Stock'), number_format($totalUnits))
                ->description($valueDescription)
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make(__('Low Stock'), number_format($lowStockCount))
                ->description(__('At or below threshold (:count default)', ['count' => $threshold]))
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($lowStockCount > 0 ? 'warning' : 'success'),

            Stat::make(__('Out of Stock'), number_format($outOfStockCount))
                ->description(__('Needs immediate restock'))
                ->descriptionIcon('heroicon-m-x-circle')
                ->color($outOfStockCount > 0 ? 'danger' : 'success'),
        ];
    }
}
