<?php

declare(strict_types=1);

namespace App\Filament\Resources\SizeCharts\Tables;

use App\Models\SizeChart;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SizeChartsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('Name'))
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('headers')
                    ->label(__('Columns'))
                    ->state(fn (SizeChart $record): string => implode(', ', $record->headers ?? [])),

                TextColumn::make('rows_count')
                    ->label(__('Rows'))
                    ->state(fn (SizeChart $record): int => count($record->rows ?? []))
                    ->alignCenter(),

                IconColumn::make('is_active')
                    ->label(__('Active'))
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('danger'),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('name')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([]);
    }
}
