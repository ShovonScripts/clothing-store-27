<?php

declare(strict_types=1);

namespace App\Filament\Resources\Coupons\Tables;

use App\Models\Coupon;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CouponsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label(__('Code'))
                    ->badge()
                    ->copyable()
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('name')
                    ->label(__('Name'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('discount_display')
                    ->label(__('Discount'))
                    ->state(function (Coupon $record): string {
                        if ($record->type === 'fixed') {
                            return '৳'.number_format($record->value / 100, 2);
                        }

                        $text = $record->value.'%';
                        if ($record->max_discount) {
                            $text .= ' ('.__('max').' ৳'.number_format($record->max_discount / 100, 2).')';
                        }

                        return $text;
                    }),

                TextColumn::make('min_order_amount')
                    ->label(__('Min Order'))
                    ->formatStateUsing(fn (int $state): string => $state > 0 ? '৳'.number_format($state / 100, 2) : __('None'))
                    ->sortable(),

                TextColumn::make('usage_display')
                    ->label(__('Usage'))
                    ->state(fn (Coupon $record): string => $record->usage_limit
                        ? "{$record->used_count} / {$record->usage_limit}"
                        : "{$record->used_count} / ∞"),

                TextColumn::make('ends_at')
                    ->label(__('Expires'))
                    ->dateTime('d M Y, H:i')
                    ->placeholder(__('No expiry'))
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label(__('Active'))
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                SelectFilter::make('is_active')
                    ->label(__('Status'))
                    ->options([
                        '1' => __('Active'),
                        '0' => __('Inactive'),
                    ]),
                SelectFilter::make('type')
                    ->label(__('Type'))
                    ->options([
                        'percentage' => __('Percentage'),
                        'fixed' => __('Fixed Amount'),
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([]);
    }
}
