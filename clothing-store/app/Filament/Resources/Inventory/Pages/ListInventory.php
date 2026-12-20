<?php

declare(strict_types=1);

namespace App\Filament\Resources\Inventory\Pages;

use App\Filament\Resources\Inventory\InventoryResource;
use App\Filament\Resources\Inventory\Tables\InventoryTable;
use App\Filament\Resources\Inventory\Widgets\InventoryStatsWidget;
use App\Models\ProductVariant;
use App\Services\SettingsService;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\Models\Activity;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListInventory extends ListRecords
{
    protected static string $resource = InventoryResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            InventoryStatsWidget::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('stock_history')
                ->label(__('Stock History'))
                ->icon(Heroicon::OutlinedClock)
                ->color('gray')
                ->slideOver()
                ->modalHeading(__('Recent Stock Adjustments'))
                ->modalSubmitAction(false)
                ->modalCancelActionLabel(__('Close'))
                ->modalContent(function (): View {
                    $logs = Activity::query()
                        ->where('log_name', 'inventory')
                        ->with('causer:id,name')
                        ->latest()
                        ->limit(30)
                        ->get();

                    return view('filament.inventory.stock-history', [
                        'logs' => $logs,
                    ]);
                }),

            Action::make('export_all_csv')
                ->label(__('Export CSV'))
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('primary')
                ->action(function (): StreamedResponse {
                    $variants = ProductVariant::query()
                        ->with(['product.category', 'color'])
                        ->orderBy('stock')
                        ->get();

                    return InventoryTable::streamCsv($variants);
                }),
        ];
    }

    public function getTabs(): array
    {
        $threshold = app(SettingsService::class)->lowStockThreshold();

        $allCount = ProductVariant::query()->count();
        $inStockCount = ProductVariant::query()
            ->where('is_active', true)
            ->whereRaw('stock > COALESCE(low_stock_threshold, ?)', [$threshold])
            ->count();
        $lowStockCount = ProductVariant::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->whereRaw('stock <= COALESCE(low_stock_threshold, ?)', [$threshold])
            ->count();
        $outOfStockCount = ProductVariant::query()
            ->where('is_active', true)
            ->where('stock', '<=', 0)
            ->count();
        $inactiveCount = ProductVariant::query()
            ->where('is_active', false)
            ->count();

        return [
            'all' => Tab::make(__('All Variants'))
                ->badge($allCount),

            'in_stock' => Tab::make(__('In Stock'))
                ->badge($inStockCount)
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query
                    ->where('is_active', true)
                    ->whereRaw('stock > COALESCE(low_stock_threshold, ?)', [$threshold])),

            'low_stock' => Tab::make(__('Low Stock'))
                ->badge($lowStockCount)
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query
                    ->where('is_active', true)
                    ->where('stock', '>', 0)
                    ->whereRaw('stock <= COALESCE(low_stock_threshold, ?)', [$threshold])),

            'out_of_stock' => Tab::make(__('Out of Stock'))
                ->badge($outOfStockCount)
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query
                    ->where('is_active', true)
                    ->where('stock', '<=', 0)),

            'inactive' => Tab::make(__('Inactive'))
                ->badge($inactiveCount)
                ->badgeColor('gray')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query
                    ->where('is_active', false)),
        ];
    }
}
