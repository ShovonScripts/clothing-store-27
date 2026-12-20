<?php

declare(strict_types=1);

namespace App\Filament\Resources\Banners\Schemas;

use App\Models\Banner;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Banner Content'))
                    ->schema([
                        TextInput::make('title')
                            ->label(__('Title'))
                            ->placeholder(__('e.g., Winter Sale — Up to 52% Off'))
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('subtitle')
                            ->label(__('Supporting Text'))
                            ->placeholder(__('Short promotional line shown under the headline'))
                            ->maxLength(255)
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label(__('Banner Image'))
                            ->image()
                            ->disk('public')
                            ->directory('banners')
                            ->visibility('public')
                            ->imagePreviewHeight('170')
                            ->maxSize(5120)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->helperText(fn (Get $get): string => match ($get('placement')) {
                                'popup' => __('Recommended size: 900×1000px (portrait or square modal image).'),
                                'shop_top', 'home_mid', 'home_bottom', 'facebook_cta' => __('Recommended size: 1600×400px (wide banner).'),
                                default => __('Recommended size: 1920×1080px for Hero, or 1200×800px for Supporting cards.'),
                            })
                            ->columnSpanFull(),
                        TextInput::make('button_text')
                            ->label(__('Button Text (CTA)'))
                            ->maxLength(80)
                            ->placeholder(__('Shop Now')),
                        TextInput::make('button_link')
                            ->label(__('Destination URL'))
                            ->maxLength(255)
                            ->placeholder('/shop')
                            ->helperText(__('Use a store path such as /shop, /offers or a full URL.')),
                    ])->columns(2),

                Section::make(__('Placement & Schedule'))
                    ->schema([
                        Select::make('placement')
                            ->label(__('Banner Type / Placement'))
                            ->options(Banner::PLACEMENT_OPTIONS)
                            ->required()
                            ->live()
                            ->rule(fn (?Banner $record): \Closure => function (string $attribute, mixed $value, \Closure $fail) use ($record): void {
                                if (! in_array($value, ['home_primary', 'home_support_1', 'home_support_2'], true)) {
                                    return;
                                }

                                $exists = Banner::query()
                                    ->where('placement', $value)
                                    ->when($record, fn ($query) => $query->where('id', '!=', $record->id))
                                    ->exists();

                                if ($exists) {
                                    $fail(__('This homepage slot already has a banner. Please edit the existing banner instead.'));
                                }
                            })
                            ->default('home_primary')
                            ->native(false)
                            ->helperText(__('Homepage slots allow one banner each. Pop-up, Shop Top, Mid-Page Promo, and Other banners support multiple scheduled campaigns.')),
                        TextInput::make('sort_order')
                            ->label(__('Priority / Sort Order'))
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->helperText(__('Lower numbers show first when multiple banners share a placement.')),
                        DateTimePicker::make('starts_at')
                            ->label(__('Starts At (Optional)'))
                            ->native(false),
                        DateTimePicker::make('ends_at')
                            ->label(__('Ends At (Optional)'))
                            ->native(false),
                        Toggle::make('is_active')
                            ->label(__('Active'))
                            ->required()
                            ->default(true)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }
}
