<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\ProductVariant;
use App\Services\SettingsService;
use Filament\Actions\Action;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LowStockAlertsWidget extends BaseWidget
{
    protected static ?int $sort = 6;

    protected static ?string $heading = 'Low Stock Alerts';

    protected static ?string $subheading = 'Active variants at or below the low-stock threshold';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $threshold = app(SettingsService::class)->lowStockThreshold();

        return $table
            ->query(
                ProductVariant::query()
                    ->where('is_active', true)
                    ->where('stock', '<=', $threshold)
                    ->where('stock', '>', 0)
                    ->with('product.media', 'color:id,name,hex')
                    ->orderBy('stock')
                    ->limit(10)
            )
            ->columns([
                ImageColumn::make('productImage')
                    ->label(__('Image'))
                    ->getStateUsing(function (ProductVariant $record): ?string {
                        $url = $record->product?->getFirstImageUrl('thumb') ?: $record->product?->getFirstImageUrl('');

                        if (! filled($url)) {
                            return null;
                        }

                        return str_starts_with($url, '/') ? asset(ltrim($url, '/')) : $url;
                    })
                    ->imageWidth(38)
                    ->imageHeight(46)
                    ->extraImgAttributes(['class' => 'object-cover']),

                TextColumn::make('product.name')
                    ->label(__('global.product'))
                    ->searchable()
                    ->weight('medium')
                    ->url(fn ($record): string => route('filament.admin.resources.products.edit', $record->product_id))
                    ->limit(36),

                TextColumn::make('sku')
                    ->label(__('SKU'))
                    ->badge()
                    ->color('gray'),

                TextColumn::make('variant_label')
                    ->label(__('Variant'))
                    ->state(fn ($record): string => "Size: {$record->size}".($record->color ? ", Color: {$record->color->name}" : '')),

                TextColumn::make('stock')
                    ->label(__('Stock'))
                    ->badge()
                    ->color(fn (int $state): string => $state <= 2 ? 'danger' : 'warning')
                    ->formatStateUsing(fn (int $state): string => __(':count left', ['count' => $state]))
                    ->alignCenter(),

                TextColumn::make('effective_price')
                    ->label(__('Price'))
                    ->state(function ($record): string {
                        $minor = (int) ($record->price ?? $record->product?->price ?? 0);

                        return "\u{09F3}".number_format($minor / 100, 2);
                    })
                    ->alignEnd(),
            ])
            ->defaultSort('stock', 'asc')
            ->paginated(false)
            ->emptyStateHeading(__('Stock levels look healthy'))
            ->emptyStateDescription(__('No active variants are currently at or below the low-stock threshold.'))
            ->emptyStateIcon('heroicon-o-check-circle')
            ->headerActions([
                Action::make('view_all_products')
                    ->label(__('Manage Products'))
                    ->url(route('filament.admin.resources.products.index'))
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('primary'),
            ]);
    }
}
