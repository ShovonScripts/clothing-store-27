<?php

declare(strict_types=1);

namespace App\Filament\Resources\Inventory;

use App\Enums\NavigationGroup;
use App\Filament\Resources\Inventory\Pages\ListInventory;
use App\Filament\Resources\Inventory\Tables\InventoryTable;
use App\Models\ProductVariant;
use App\Services\SettingsService;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class InventoryResource extends Resource
{
    protected static ?string $model = ProductVariant::class;

    protected static ?string $slug = 'inventory';

    protected static \BackedEnum|string|null $navigationIcon = Heroicon::OutlinedArchiveBox;

    protected static \UnitEnum|string|null $navigationGroup = NavigationGroup::Catalog;

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'sku';

    public static function getNavigationLabel(): string
    {
        return __('Inventory');
    }

    public static function getModelLabel(): string
    {
        return __('Inventory Item');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Inventory');
    }

    public static function getNavigationBadge(): ?string
    {
        $threshold = app(SettingsService::class)->lowStockThreshold();

        $alertCount = ProductVariant::query()
            ->where('is_active', true)
            ->whereRaw('stock <= COALESCE(low_stock_threshold, ?)', [$threshold])
            ->count();

        return $alertCount > 0 ? (string) $alertCount : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return __('Active variants at low stock or out of stock');
    }

    public static function canViewAny(): bool
    {
        return (bool) auth()->user()?->can('view_products');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return (bool) auth()->user()?->can('edit_products');
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['product.category', 'product.media', 'color']);
    }

    public static function table(Table $table): Table
    {
        return InventoryTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInventory::route('/'),
        ];
    }
}
