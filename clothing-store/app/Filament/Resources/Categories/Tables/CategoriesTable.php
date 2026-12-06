<?php

declare(strict_types=1);

namespace App\Filament\Resources\Categories\Tables;

use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->deferFilters(false)
            ->modifyQueryUsing(fn ($query) => $query
                ->with('parent')
                ->orderByRaw('COALESCE((SELECT parent.sort_order FROM categories AS parent WHERE parent.id = categories.parent_id), categories.sort_order)')
                ->orderByRaw('COALESCE((SELECT parent.id FROM categories AS parent WHERE parent.id = categories.parent_id), categories.id)')
                ->orderByRaw('CASE WHEN categories.parent_id IS NULL THEN 0 ELSE 1 END')
                ->orderBy('categories.sort_order'))
            ->columns([
                TextColumn::make('name')
                    ->label(__('Name'))
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->getStateUsing(fn ($record) => $record->parent_id
                        ? '├─ '.$record->name
                        : $record->name),
                TextColumn::make('parent.name')
                    ->label(__('Parent Category'))
                    ->searchable()
                    ->sortable()
                    ->toggleable()
                    ->placeholder('—'),
                TextColumn::make('slug')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                ImageColumn::make('image_path')
                    ->label(__('Image'))
                    ->disk('public')
                    ->square()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('sort_order')
                    ->label(__('Sort'))
                    ->numeric()
                    ->sortable()
                    ->width(80),
                ToggleColumn::make('is_active')
                    ->label(__('Active'))
                    ->disabled(fn (): bool => ! auth()->user()?->can('manage_categories'))
                    ->beforeStateUpdated(fn ($record) => Gate::authorize('update', $record))
                    ->width(80),
                IconColumn::make('show_on_home')
                    ->label(__('Home'))
                    ->boolean()
                    ->trueIcon('heroicon-o-home')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('primary')
                    ->falseColor('gray')
                    ->width(80),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('parent_id')
                    ->label(__('Parent Category'))
                    ->placeholder(__('All categories'))
                    ->relationship(
                        'parent',
                        'name',
                        modifyQueryUsing: fn (Builder $query) => $query->whereNull('parent_id')->whereHas('children'),
                        hasEmptyOption: true,
                    )
                    ->emptyRelationshipOptionLabel(__('Top-level categories'))
                    ->searchable()
                    ->preload()
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->getDisplayNameAttribute()),
                Filter::make('sort_order')
                    ->label(__('Sort order'))
                    ->schema([
                        TextInput::make('value')
                            ->label(__('Exact sort order'))
                            ->numeric()
                            ->minValue(0),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        filled($data['value'] ?? null),
                        fn (Builder $query) => $query->where('categories.sort_order', (int) $data['value']),
                    )),
                SelectFilter::make('is_active')
                    ->label(__('Status'))
                    ->options([
                        '1' => __('Active'),
                        '0' => __('Inactive'),
                    ]),
            ], FiltersLayout::AboveContent)
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                // Bulk actions
            ]);
    }
}
