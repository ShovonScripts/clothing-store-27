<?php

declare(strict_types=1);

namespace App\Filament\Resources\Combos\Tables;

use App\Models\Combo;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CombosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('gallery')
                    ->label(__('Image'))
                    ->circular()
                    ->size(40)
                    ->getStateUsing(fn (Combo $record) => $record->getFirstImageUrl('thumb')),

                TextColumn::make('name')
                    ->label(__('Name'))
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->limit(40)
                    ->tooltip(fn (Combo $record) => $record->name),

                TextColumn::make('combo_price')
                    ->label(__('Combo Price'))
                    ->formatStateUsing(fn (?int $state): string => $state !== null ? '৳'.number_format($state / 100, 2) : '—')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('individual_total_price')
                    ->label(__('Individual Total'))
                    ->formatStateUsing(fn (?int $state): string => $state !== null ? '৳'.number_format($state / 100, 2) : '—')
                    ->sortable()
                    ->toggleable()
                    ->toggledHiddenByDefault(),

                BadgeColumn::make('savings_percentage')
                    ->label(__('Savings'))
                    ->getStateUsing(fn (Combo $record) => $record->getSavingsPercentage() > 0 ? $record->getSavingsPercentage().'%' : '—')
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

                TextColumn::make('items_count')
                    ->label(__('Items'))
                    ->numeric()
                    ->getStateUsing(fn (Combo $record) => $record->items()->count())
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
