<?php

declare(strict_types=1);

namespace App\Filament\Resources\Categories\Schemas;

use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Basic Information'))
                    ->description(__('Leave Parent Category empty for a top-level category. Choose an existing top-level category to add this as a child category.'))
                    ->schema([
                        Select::make('parent_id')
                            ->label(__('Parent Category (optional)'))
                            ->placeholder(__('Top-level category (no parent)'))
                            ->relationship(
                                'parent',
                                'name',
                                modifyQueryUsing: fn (Builder $query, ?Category $record) => $query
                                    ->whereNull('parent_id')
                                    ->when($record, fn (Builder $query) => $query->whereKeyNot($record->getKey())->whereNotIn('id', $record->descendants()->select('id'))),
                            )
                            ->searchable()
                            ->preload()
                            ->helperText(__('No selection means this is a parent category. Choose a parent to make this a child.'))
                            ->getOptionLabelFromRecordUsing(fn (Category $record) => ($record->parent
                                ? $record->parent->getDisplayNameAttribute().' / '
                                : '').$record->getDisplayNameAttribute()),
                        TextInput::make('name')
                            ->label(__('Name (English)'))
                            ->required()
                            ->maxLength(255),
                        TextInput::make('name_bn')
                            ->label(__('Name (Bengali)'))
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label(__('Slug'))
                            ->placeholder(__('Generated from the name if left blank'))
                            ->dehydrateStateUsing(fn (?string $state, Get $get): string => filled($state)
                                ? Str::slug($state)
                                : Str::slug($get('name') ?? ''))
                            ->maxLength(255)
                            ->unique(Category::class, 'slug', ignoreRecord: true),
                        Textarea::make('description')
                            ->label(__('Description'))
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label(__('Image'))
                            ->image()
                            ->disk('public')
                            ->directory('categories')
                            ->visibility('public')
                            ->imagePreviewHeight('150')
                            ->maxSize(5120)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->imageResizeTargetWidth('800')
                            ->imageResizeTargetHeight('600')
                            ->imageResizeMode('cover'),
                    ])->columns(2),

                Section::make(__('Display Settings'))
                    ->schema([
                        TextInput::make('sort_order')
                            ->label(__('Sort Order'))
                            ->required()
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_active')
                            ->label(__('Active'))
                            ->required()
                            ->default(true),
                        Toggle::make('show_on_home')
                            ->label(__('Show on Homepage'))
                            ->required()
                            ->default(false),
                    ])->columns(3),

                Section::make(__('SEO'))
                    ->schema([
                        TextInput::make('meta_title')
                            ->label(__('Meta Title'))
                            ->maxLength(255),
                        TextInput::make('meta_description')
                            ->label(__('Meta Description'))
                            ->maxLength(500),
                    ])->columns(2),
            ]);
    }
}
