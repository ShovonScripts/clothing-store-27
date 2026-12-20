<?php

declare(strict_types=1);

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Inventory\InventoryResource;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use App\Services\SettingsService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('manage_inventory')
                ->label(__('Manage Inventory'))
                ->icon(Heroicon::OutlinedArchiveBox)
                ->color('gray')
                ->url(InventoryResource::getUrl('index')),

            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        $threshold = app(SettingsService::class)->lowStockThreshold();

        return [
            'all' => Tab::make(__('All'))
                ->badge(Product::query()->count()),

            'active' => Tab::make(__('Active'))
                ->badge(Product::query()->where('is_active', true)->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_active', true)),

            'featured' => Tab::make(__('Featured'))
                ->badge(Product::query()->where('is_featured', true)->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_featured', true)),

            'new' => Tab::make(__('New Arrivals'))
                ->badge(Product::query()->where('is_new', true)->count())
                ->badgeColor('info')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_new', true)),

            'low_stock' => Tab::make(__('Low Stock'))
                ->badge(Product::query()->where('is_active', true)->whereHas('variants', fn (Builder $q) => $q->where('is_active', true)->where('stock', '<=', $threshold))->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query
                    ->where('is_active', true)
                    ->whereHas('variants', fn (Builder $q) => $q->where('is_active', true)->where('stock', '<=', $threshold))),

            'inactive' => Tab::make(__('Inactive'))
                ->badge(Product::query()->where('is_active', false)->count())
                ->badgeColor('gray')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_active', false)),
        ];
    }
}
