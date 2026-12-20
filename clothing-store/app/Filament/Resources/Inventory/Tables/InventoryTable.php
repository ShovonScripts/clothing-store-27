<?php

declare(strict_types=1);

namespace App\Filament\Resources\Inventory\Tables;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Category;
use App\Models\Color;
use App\Models\ProductVariant;
use App\Services\InventoryAdjustmentService;
use App\Services\SettingsService;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InventoryTable
{
    public static function configure(Table $table): Table
    {
        $defaultThreshold = app(SettingsService::class)->lowStockThreshold();

        return $table
            ->columns([
                ImageColumn::make('variantImage')
                    ->label(__('Image'))
                    ->getStateUsing(function (ProductVariant $record): ?string {
                        $product = $record->product;
                        if (! $product) {
                            return null;
                        }

                        $url = null;
                        if ($record->color_id) {
                            $matched = $product->getMedia('gallery')
                                ->first(fn ($m) => (int) $m->getCustomProperty('color_id') === (int) $record->color_id);
                            $url = $matched?->getUrl('thumb') ?: $matched?->getUrl();
                        }

                        $url = $url ?: ($product->getFirstImageUrl('thumb') ?: $product->getFirstImageUrl(''));

                        if (! filled($url)) {
                            return null;
                        }

                        return str_starts_with($url, '/') ? asset(ltrim($url, '/')) : $url;
                    })
                    ->imageWidth(40)
                    ->imageHeight(48)
                    ->defaultImageUrl(asset('images/placeholder.svg'))
                    ->extraImgAttributes(['class' => 'object-cover']),

                TextColumn::make('product.name')
                    ->label(__('global.product'))
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->description(fn (ProductVariant $record): string => $record->product?->category?->name ?? __('Uncategorized'))
                    ->url(fn (ProductVariant $record): string => ProductResource::getUrl('edit', ['record' => $record->product_id]))
                    ->limit(36),

                TextColumn::make('sku')
                    ->label(__('SKU'))
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage(__('SKU copied'))
                    ->fontFamily('mono')
                    ->size('sm')
                    ->placeholder('—'),

                TextColumn::make('color.name')
                    ->label(__('Color'))
                    ->sortable()
                    ->formatStateUsing(function (?string $state, ProductVariant $record): string {
                        if (! $state) {
                            return '—';
                        }

                        $hex = e($record->color?->hex ?? '#9ca3af');
                        $label = e($state);

                        return "<span class=\"inline-flex items-center gap-1.5\"><span style=\"background-color: {$hex}; width: 0.75rem; height: 0.75rem; border-radius: 9999px; border: 1px solid rgba(15,23,42,0.18); display: inline-block; flex-shrink: 0;\"></span><span>{$label}</span></span>";
                    })
                    ->html(),

                TextColumn::make('size')
                    ->label(__('Size'))
                    ->badge()
                    ->color('gray')
                    ->sortable()
                    ->alignCenter(),

                TextColumn::make('stock')
                    ->label(__('Stock'))
                    ->sortable()
                    ->alignCenter()
                    ->weight('bold')
                    ->badge()
                    ->color(function (ProductVariant $record) use ($defaultThreshold): string {
                        if (! $record->is_active) {
                            return 'gray';
                        }

                        $limit = $record->low_stock_threshold ?? $defaultThreshold;

                        return match (true) {
                            $record->stock <= 0 => 'danger',
                            $record->stock <= $limit => 'warning',
                            default => 'success',
                        };
                    }),

                TextColumn::make('stock_status')
                    ->label(__('Status'))
                    ->getStateUsing(function (ProductVariant $record) use ($defaultThreshold): string {
                        if (! $record->is_active) {
                            return __('Inactive');
                        }

                        $limit = $record->low_stock_threshold ?? $defaultThreshold;

                        return match (true) {
                            $record->stock <= 0 => __('Out of Stock'),
                            $record->stock <= $limit => __('Low Stock'),
                            default => __('In Stock'),
                        };
                    })
                    ->badge()
                    ->color(function (ProductVariant $record) use ($defaultThreshold): string {
                        if (! $record->is_active) {
                            return 'gray';
                        }

                        $limit = $record->low_stock_threshold ?? $defaultThreshold;

                        return match (true) {
                            $record->stock <= 0 => 'danger',
                            $record->stock <= $limit => 'warning',
                            default => 'success',
                        };
                    }),

                TextColumn::make('low_stock_threshold')
                    ->label(__('Threshold'))
                    ->alignCenter()
                    ->formatStateUsing(fn (?int $state): string => $state !== null ? (string) $state : __('Default (:n)', ['n' => $defaultThreshold]))
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('effective_price')
                    ->label(__('Unit Price'))
                    ->getStateUsing(fn (ProductVariant $record): int => $record->getEffectivePrice())
                    ->formatStateUsing(fn (int $state): string => '৳'.number_format($state / 100, 2))
                    ->alignEnd()
                    ->toggleable(),

                TextColumn::make('stock_value')
                    ->label(__('Stock Value'))
                    ->getStateUsing(fn (ProductVariant $record): int => $record->getEffectivePrice() * max(0, (int) $record->stock))
                    ->formatStateUsing(fn (int $state): string => '৳'.number_format($state / 100, 2))
                    ->alignEnd()
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('is_active')
                    ->label(__('Active'))
                    ->boolean()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('stock', 'asc')
            ->filters([
                SelectFilter::make('category')
                    ->label(__('Category'))
                    ->options(fn (): array => Category::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->query(fn (Builder $query, array $data): Builder => filled($data['value'] ?? null)
                        ? $query->whereHas('product', fn (Builder $pq) => $pq->where('category_id', $data['value']))
                        : $query),

                SelectFilter::make('color_id')
                    ->label(__('Color'))
                    ->options(fn (): array => Color::query()->orderBy('sort_order')->pluck('name', 'id')->all()),

                SelectFilter::make('size')
                    ->label(__('Size'))
                    ->options(fn (): array => ProductVariant::query()
                        ->select('size')
                        ->distinct()
                        ->orderBy('size')
                        ->pluck('size', 'size')
                        ->all()),

                TernaryFilter::make('is_active')
                    ->label(__('Variant Active')),
            ])
            ->recordActions([
                Action::make('quick_sell')
                    ->label('-1')
                    ->tooltip(__('Quick deduct -1 unit (walk-in sale)'))
                    ->color('danger')
                    ->visible(fn (ProductVariant $record): bool => (bool) auth()->user()?->can('edit_products') && $record->stock > 0)
                    ->action(function (ProductVariant $record, $livewire): void {
                        app(InventoryAdjustmentService::class)->adjust(
                            $record,
                            'subtract',
                            1,
                            auth()->user(),
                            'Quick deduct (-1)',
                        );

                        $livewire->dispatch('inventory-updated');

                        Notification::make()
                            ->title(__('Deducted 1 unit from :sku', ['sku' => $record->sku ?: "#{$record->id}"]))
                            ->info()
                            ->send();
                    }),

                Action::make('quick_restock')
                    ->label('+5')
                    ->tooltip(__('Quick restock +5 units'))
                    ->icon(Heroicon::OutlinedPlusCircle)
                    ->color('success')
                    ->visible(fn (): bool => (bool) auth()->user()?->can('edit_products'))
                    ->action(function (ProductVariant $record, $livewire): void {
                        app(InventoryAdjustmentService::class)->adjust(
                            $record,
                            'add',
                            5,
                            auth()->user(),
                            'Quick restock (+5)',
                        );

                        $livewire->dispatch('inventory-updated');

                        Notification::make()
                            ->title(__('Added 5 units to :sku', ['sku' => $record->sku ?: "#{$record->id}"]))
                            ->success()
                            ->send();
                    }),

                Action::make('view_product')
                    ->label('')
                    ->tooltip(__('View product on storefront'))
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn (ProductVariant $record): ?string => $record->product ? route('product.show', $record->product->slug).($record->color_id ? '?color='.$record->color_id : '') : null, shouldOpenInNewTab: true)
                    ->visible(fn (ProductVariant $record): bool => (bool) $record->product?->is_active),

                Action::make('adjust_stock')
                    ->label(__('Adjust'))
                    ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                    ->color('info')
                    ->visible(fn (): bool => (bool) auth()->user()?->can('edit_products'))
                    ->modalHeading(fn (ProductVariant $record): string => __('Adjust Stock — :name (:variant)', [
                        'name' => $record->product?->name ?? __('global.product'),
                        'variant' => $record->getVariantLabel(),
                    ]))
                    ->modalSubmitActionLabel(__('Save Adjustment'))
                    ->fillForm(fn (ProductVariant $record): array => [
                        'mode' => 'add',
                        'quantity' => 1,
                        'low_stock_threshold' => $record->low_stock_threshold,
                        'reason' => '',
                    ])
                    ->schema([
                        Radio::make('mode')
                            ->label(__('Adjustment Type'))
                            ->options([
                                'add' => __('Add stock (Restock)'),
                                'subtract' => __('Deduct stock (Damage / Return to supplier)'),
                                'set' => __('Set exact stock count'),
                            ])
                            ->default('add')
                            ->required(),

                        TextInput::make('quantity')
                            ->label(__('Quantity'))
                            ->numeric()
                            ->minValue(0)
                            ->required(),

                        TextInput::make('low_stock_threshold')
                            ->label(__('Custom Low-Stock Threshold (optional)'))
                            ->helperText(__('Leave blank to use global default (:count)', ['count' => $defaultThreshold]))
                            ->numeric()
                            ->minValue(0)
                            ->nullable(),

                        Textarea::make('reason')
                            ->label(__('Reason / Note'))
                            ->placeholder(__('e.g., New shipment received, physical count correction'))
                            ->rows(2)
                            ->maxLength(255),
                    ])
                    ->action(function (ProductVariant $record, array $data, $livewire): void {
                        $threshold = isset($data['low_stock_threshold']) && $data['low_stock_threshold'] !== ''
                            ? (int) $data['low_stock_threshold']
                            : null;

                        $updated = app(InventoryAdjustmentService::class)->adjust(
                            $record,
                            (string) $data['mode'],
                            (int) $data['quantity'],
                            auth()->user(),
                            $data['reason'] ?? null,
                            $threshold,
                        );

                        $livewire->dispatch('inventory-updated');

                        Notification::make()
                            ->title(__('Stock updated to :count units', ['count' => $updated->stock]))
                            ->success()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_restock')
                        ->label(__('Bulk Restock (+)'))
                        ->icon(Heroicon::OutlinedPlusCircle)
                        ->color('success')
                        ->visible(fn (): bool => (bool) auth()->user()?->can('edit_products'))
                        ->schema([
                            TextInput::make('quantity')
                                ->label(__('Units to add to each selected variant'))
                                ->numeric()
                                ->minValue(1)
                                ->default(10)
                                ->required(),
                            Textarea::make('reason')
                                ->label(__('Reason'))
                                ->default('Bulk restock')
                                ->rows(2),
                        ])
                        ->action(function (Collection $records, array $data, $livewire): void {
                            $count = app(InventoryAdjustmentService::class)->bulkAdjust(
                                $records,
                                'add',
                                (int) $data['quantity'],
                                auth()->user(),
                                $data['reason'] ?? null,
                            );

                            $livewire->dispatch('inventory-updated');

                            Notification::make()
                                ->title(__('Restocked :count variants (+:qty each)', ['count' => $count, 'qty' => (int) $data['quantity']]))
                                ->success()
                                ->send();
                        }),

                    BulkAction::make('bulk_set_stock')
                        ->label(__('Set Exact Stock'))
                        ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                        ->color('info')
                        ->visible(fn (): bool => (bool) auth()->user()?->can('edit_products'))
                        ->schema([
                            TextInput::make('quantity')
                                ->label(__('Exact stock count'))
                                ->numeric()
                                ->minValue(0)
                                ->required(),
                            Textarea::make('reason')
                                ->label(__('Reason'))
                                ->default('Bulk stock count sync')
                                ->rows(2),
                        ])
                        ->action(function (Collection $records, array $data, $livewire): void {
                            $count = app(InventoryAdjustmentService::class)->bulkAdjust(
                                $records,
                                'set',
                                (int) $data['quantity'],
                                auth()->user(),
                                $data['reason'] ?? null,
                            );

                            $livewire->dispatch('inventory-updated');

                            Notification::make()
                                ->title(__('Updated stock on :count variants', ['count' => $count]))
                                ->success()
                                ->send();
                        }),

                    BulkAction::make('bulk_activate')
                        ->label(__('Activate Selected Variants'))
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->color('success')
                        ->visible(fn (): bool => (bool) auth()->user()?->can('edit_products'))
                        ->action(function (Collection $records, $livewire): void {
                            $records->each->update(['is_active' => true]);
                            $livewire->dispatch('inventory-updated');
                            Notification::make()->title(__(':count variants activated', ['count' => $records->count()]))->success()->send();
                        }),

                    BulkAction::make('bulk_deactivate')
                        ->label(__('Deactivate Selected Variants'))
                        ->icon(Heroicon::OutlinedXCircle)
                        ->color('danger')
                        ->visible(fn (): bool => (bool) auth()->user()?->can('edit_products'))
                        ->action(function (Collection $records, $livewire): void {
                            $records->each->update(['is_active' => false]);
                            $livewire->dispatch('inventory-updated');
                            Notification::make()->title(__(':count variants deactivated', ['count' => $records->count()]))->warning()->send();
                        }),

                    BulkAction::make('bulk_export_csv')
                        ->label(__('Export Selected CSV'))
                        ->icon(Heroicon::OutlinedArrowDownTray)
                        ->color('gray')
                        ->action(fn (Collection $records): StreamedResponse => self::streamCsv($records)),
                ]),
            ])
            ->striped()
            ->paginated([15, 25, 50, 100])
            ->defaultPaginationPageOption(25)
            ->emptyStateHeading(__('No inventory variants found'))
            ->emptyStateDescription(__('Create products with variants to manage live stock levels here.'))
            ->emptyStateIcon(Heroicon::OutlinedArchiveBox);
    }

    /**
     * Stream a UTF-8 CSV export for the supplied variants.
     *
     * @param  Collection<int, ProductVariant>  $variants
     */
    public static function streamCsv(iterable $variants): StreamedResponse
    {
        $filename = 'inventory-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($variants): void {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for proper Excel rendering
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'SKU',
                'Product',
                'Category',
                'Color',
                'Size',
                'Stock',
                'Low Stock Threshold',
                'Unit Price (BDT)',
                'Stock Value (BDT)',
                'Active',
            ]);

            $defaultThreshold = app(SettingsService::class)->lowStockThreshold();

            foreach ($variants as $variant) {
                $unitPrice = $variant->getEffectivePrice() / 100;
                $value = $unitPrice * max(0, (int) $variant->stock);

                fputcsv($out, [
                    $variant->sku,
                    $variant->product?->name ?? '',
                    $variant->product?->category?->name ?? '',
                    $variant->color?->name ?? '',
                    $variant->size,
                    $variant->stock,
                    $variant->low_stock_threshold ?? $defaultThreshold,
                    number_format($unitPrice, 2, '.', ''),
                    number_format($value, 2, '.', ''),
                    $variant->is_active ? 'Yes' : 'No',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
