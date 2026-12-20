<?php

declare(strict_types=1);

namespace App\Filament\Resources\Products\Tables;

use App\Filament\Resources\Inventory\InventoryResource;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('firstMediaUrl')
                    ->label(__('Image'))
                    ->getStateUsing(function (Product $record): ?string {
                        $url = $record->getFirstImageUrl('thumb') ?: $record->getFirstImageUrl('');

                        if (! filled($url)) {
                            return null;
                        }

                        return str_starts_with($url, '/') ? asset(ltrim($url, '/')) : $url;
                    })
                    ->imageWidth(40)
                    ->imageHeight(48)
                    ->defaultImageUrl(asset('images/placeholder.svg'))
                    ->extraImgAttributes(['class' => 'object-cover']),

                TextColumn::make('name')
                    ->label(__('global.product'))
                    ->searchable(['name', 'name_bn', 'sku'])
                    ->sortable()
                    ->weight('semibold')
                    ->description(fn (Product $record): string => $record->sku ? 'SKU: '.$record->sku : ($record->name_bn ?? ''))
                    ->limit(28)
                    ->tooltip(fn (Product $record): string => $record->name.($record->name_bn ? ' — '.$record->name_bn : '')),

                TextColumn::make('category.name')
                    ->label(__('Category'))
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info')
                    ->limit(18)
                    ->tooltip(fn (Product $record): ?string => $record->category?->name),

                TextColumn::make('price')
                    ->label(__('Price'))
                    ->formatStateUsing(fn (?int $state): string => '৳'.number_format(($state ?? 0) / 100))
                    ->description(function (Product $record): ?string {
                        if (! $record->compare_at_price || $record->compare_at_price <= $record->price) {
                            return null;
                        }
                        $pct = (int) round((($record->compare_at_price - $record->price) / $record->compare_at_price) * 100);

                        return 'Was ৳'.number_format($record->compare_at_price / 100)." (-{$pct}%)";
                    })
                    ->sortable()
                    ->alignEnd()
                    ->weight('bold'),

                TextColumn::make('variants_sum_stock')
                    ->label(__('Stock'))
                    ->formatStateUsing(fn ($state): int => (int) ($state ?? 0))
                    ->numeric()
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color(fn ($state): string => (int) ($state ?? 0) <= 0 ? 'danger' : ((int) ($state ?? 0) <= 10 ? 'warning' : 'success')),

                IconColumn::make('is_active')
                    ->label(__('Active'))
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),

                IconColumn::make('is_featured')
                    ->label(__('Featured'))
                    ->boolean()
                    ->trueIcon('heroicon-o-star')
                    ->falseIcon('heroicon-o-minus')
                    ->trueColor('warning')
                    ->falseColor('gray')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('is_new')
                    ->label(__('New'))
                    ->boolean()
                    ->trueIcon('heroicon-o-sparkles')
                    ->falseIcon('heroicon-o-minus')
                    ->trueColor('primary')
                    ->falseColor('gray')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->filters([
                SelectFilter::make('category_id')
                    ->label(__('Category'))
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->getDisplayNameAttribute()),

                SelectFilter::make('is_active')
                    ->label(__('Status'))
                    ->options([
                        '1' => __('Active'),
                        '0' => __('Inactive'),
                    ]),

                SelectFilter::make('is_featured')
                    ->label(__('Featured'))
                    ->options([
                        '1' => __('Yes'),
                        '0' => __('No'),
                    ]),

                SelectFilter::make('is_new')
                    ->label(__('New Arrival'))
                    ->options([
                        '1' => __('Yes'),
                        '0' => __('No'),
                    ]),
            ])
            ->recordActions([
                Action::make('inventory')
                    ->label('')
                    ->tooltip(__('Manage stock in Inventory'))
                    ->icon(Heroicon::OutlinedArchiveBox)
                    ->color('gray')
                    ->url(fn (Product $record): string => InventoryResource::getUrl('index', [
                        'tableSearch' => $record->sku ?: $record->name,
                    ])),

                Action::make('view_store')
                    ->label('')
                    ->tooltip(__('View on storefront'))
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('info')
                    ->url(fn (Product $record): string => route('product.show', $record->slug), shouldOpenInNewTab: true)
                    ->visible(fn (Product $record): bool => (bool) $record->is_active),

                EditAction::make()
                    ->label('')
                    ->tooltip(__('Edit product')),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('activate')
                        ->label(__('Activate Selected'))
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->color('success')
                        ->visible(fn (): bool => (bool) auth()->user()?->can('edit_products'))
                        ->action(function (Collection $records): void {
                            $records->each->update(['is_active' => true]);
                            Notification::make()->title(__(':count products activated', ['count' => $records->count()]))->success()->send();
                        }),

                    BulkAction::make('deactivate')
                        ->label(__('Deactivate Selected'))
                        ->icon(Heroicon::OutlinedXCircle)
                        ->color('danger')
                        ->visible(fn (): bool => (bool) auth()->user()?->can('edit_products'))
                        ->action(function (Collection $records): void {
                            $records->each->update(['is_active' => false]);
                            Notification::make()->title(__(':count products deactivated', ['count' => $records->count()]))->warning()->send();
                        }),

                    BulkAction::make('mark_featured')
                        ->label(__('Mark Featured'))
                        ->icon(Heroicon::OutlinedStar)
                        ->color('warning')
                        ->visible(fn (): bool => (bool) auth()->user()?->can('edit_products'))
                        ->action(function (Collection $records): void {
                            $records->each->update(['is_featured' => true]);
                            Notification::make()->title(__(':count products marked featured', ['count' => $records->count()]))->success()->send();
                        }),
                ]),
            ])
            ->paginated([15, 25, 50])
            ->defaultPaginationPageOption(25);
    }
}
