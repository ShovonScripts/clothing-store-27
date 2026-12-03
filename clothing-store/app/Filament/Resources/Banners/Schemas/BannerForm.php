<?php

declare(strict_types=1);

namespace App\Filament\Resources\Banners\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Basic Information'))
                    ->schema([
                        TextInput::make('title')
                            ->label(__('Title'))
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('subtitle')
                            ->label(__('Supporting text'))
                            ->maxLength(255)
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label(__('Banner Image'))
                            ->image()
                            ->disk('public')
                            ->directory('banners')
                            ->imagePreviewHeight('150')
                            ->maxSize(5120)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->imageResizeTargetWidth('1920')
                            ->imageResizeTargetHeight('1200')
                            ->imageResizeMode('cover'),
                        TextInput::make('button_text')
                            ->label(__('Call to action'))
                            ->maxLength(80)
                            ->placeholder(__('Shop the collection')),
                        TextInput::make('button_link')
                            ->label(__('Destination URL'))
                            ->maxLength(255)
                            ->placeholder('/shop')
                            ->helperText(__('Use a store path such as /shop or a full external URL.')),
                    ])->columns(2),

                Section::make(__('Display Settings'))
                    ->schema([
                        Select::make('placement')
                            ->label(__('Homepage slot'))
                            ->options([
                                'home_primary' => __('Homepage — Main banner'),
                                'home_support_1' => __('Homepage — Supporting banner 1'),
                                'home_support_2' => __('Homepage — Supporting banner 2'),
                                'hero' => __('Legacy hero (shown as main if no main banner is set)'),
                            ])
                            ->required()
                            ->unique(
                                ignoreRecord: true,
                                modifyRuleUsing: fn ($rule) => $rule->whereIn('placement', ['home_primary', 'home_support_1', 'home_support_2']),
                            )
                            ->default('home_primary')
                            ->native(false)
                            ->helperText(__('Use one record per homepage slot. Supporting banners are shown in the two smaller cards.')),
                        TextInput::make('sort_order')
                            ->label(__('Sort Order'))
                            ->required()
                            ->numeric()
                            ->default(0),
                        DateTimePicker::make('starts_at')
                            ->label(__('Starts At'))
                            ->native(false),
                        DateTimePicker::make('ends_at')
                            ->label(__('Ends At'))
                            ->native(false),
                        Toggle::make('is_active')
                            ->label(__('Active'))
                            ->required()
                            ->default(true),
                    ])->columns(2),
            ]);
    }
}
