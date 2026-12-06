<?php

declare(strict_types=1);

namespace App\Filament\Resources\Offers\Tables;

use App\Models\Offer;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class OffersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('gallery')
                    ->label(__('Image'))
                    ->circular()
                    ->size(40)
                    ->getStateUsing(fn (Offer $record) => $record->getFirstImageUrl('thumb')),

                TextColumn::make('name')
                    ->label(__('Name'))
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->limit(40)
                    ->tooltip(fn (Offer $record) => $record->name),

                TextColumn::make('category.name')
                    ->label(__('Category'))
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('offer_price')
                    ->label(__('Offer Price'))
                    ->formatStateUsing(fn (?int $state): string => $state !== null ? '৳'.number_format($state / 100, 2) : '—')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('regular_price')
                    ->label(__('Regular Price'))
                    ->formatStateUsing(fn (?int $state): string => $state !== null ? '৳'.number_format($state / 100, 2) : '—')
                    ->sortable()
                    ->toggleable()
                    ->toggledHiddenByDefault(),

                BadgeColumn::make('discount_percentage')
                    ->label(__('Discount'))
                    ->getStateUsing(fn (Offer $record) => $record->getDiscountPercentage() > 0 ? $record->getDiscountPercentage().'%' : '—')
                    ->colors([
                        'success' => fn ($state) => (int) str_replace('%', '', $state) > 0,
                        'gray' => fn ($state) => $state === '—',
                    ])
                    ->sortable()
                    ->toggleable(),

                IconColumn::make('is_active')
                    ->label(__('Active'))
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable()
                    ->toggleable(),

                IconColumn::make('is_featured')
                    ->label(__('Featured'))
                    ->boolean()
                    ->trueIcon('heroicon-o-star')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('warning')
                    ->falseColor('gray')
                    ->sortable()
                    ->toggleable(),

                BadgeColumn::make('type')
                    ->label(__('Type'))
                    ->getStateUsing(fn (Offer $record) => $record->is_combo ? __('Combo') : __('Single Product'))
                    ->colors([
                        'info' => __('Combo'),
                        'success' => __('Single Product'),
                    ])
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('published_at')
                    ->label(__('Published'))
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->toggleable()
                    ->placeholder('—'),

                TextColumn::make('sort_order')
                    ->label(__('Sort'))
                    ->numeric()
                    ->sortable()
                    ->toggleable()
                    ->toggledHiddenByDefault(),

                TextColumn::make('created_at')
                    ->label(__('Created'))
                    ->dateTime('M d, Y H:i')
                    ->sortable()
                    ->toggleable()
                    ->toggledHiddenByDefault(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label(__('Active Status'))
                    ->placeholder(__('All'))
                    ->trueLabel(__('Active'))
                    ->falseLabel(__('Inactive')),

                TernaryFilter::make('is_featured')
                    ->label(__('Featured'))
                    ->placeholder(__('All'))
                    ->trueLabel(__('Featured'))
                    ->falseLabel(__('Not Featured')),

                TernaryFilter::make('is_combo')
                    ->label(__('Type'))
                    ->placeholder(__('All'))
                    ->trueLabel(__('Combo'))
                    ->falseLabel(__('Single Product')),

                SelectFilter::make('category_id')
                    ->label(__('Category'))
                    ->relationship('category', 'name')
                    ->preload()
                    ->searchable(),

                SelectFilter::make('promo_starts_at')
                    ->label(__('Promotion Period'))
                    ->options([
                        'upcoming' => __('Upcoming'),
                        'active' => __('Active Now'),
                        'expired' => __('Expired'),
                    ])
                    ->query(function ($query, $data) {
                        if ($data['value'] === 'upcoming') {
                            $query->where('promo_starts_at', '>', now());
                        } elseif ($data['value'] === 'active') {
                            $query->where('promo_starts_at', '<=', now())
                                ->where(function ($q) {
                                    $q->whereNull('promo_ends_at')
                                        ->orWhere('promo_ends_at', '>=', now());
                                });
                        } elseif ($data['value'] === 'expired') {
                            $query->where('promo_ends_at', '<', now());
                        }
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([])
            ->defaultSort('sort_order', 'asc')
            ->striped()
            ->paginated([10, 25, 50, 100]);
    }
}
