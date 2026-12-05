<?php

declare(strict_types=1);

namespace App\Filament\Resources\Offers\Schemas;

use App\Models\Category;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class OfferForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('tabs')
                    ->tabs([
                        Tab::make(__('General'))
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Section::make(__('Basic Information'))
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('name')
                                                ->label(__('Name (English)'))
                                                ->required()
                                                ->maxLength(255)
                                                ->live(onBlur: true)
                                                ->afterStateUpdated(function ($state, $set) {
                                                    if (empty($state)) {
                                                        return;
                                                    }
                                                    $slug = Str::slug($state);
                                                    $set('slug', $slug);
                                                })
                                                ->columnSpan(1),
                                            TextInput::make('name_bn')
                                                ->label(__('Name (Bangla)'))
                                                ->maxLength(255)
                                                ->columnSpan(1),
                                            TextInput::make('slug')
                                                ->label(__('Slug'))
                                                ->required()
                                                ->maxLength(255)
                                                ->unique(ignoreRecord: true)
                                                ->columnSpan(1),
                                            Select::make('category_id')
                                                ->label(__('Category'))
                                                ->options(Category::active()->pluck('name', 'id'))
                                                ->searchable()
                                                ->preload()
                                                ->columnSpan(1),
                                        ]),
                                        Textarea::make('short_description')
                                            ->label(__('Short Description'))
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->columnSpanFull(),
                                        MarkdownEditor::make('description')
                                            ->label(__('Description'))
                                            ->toolbarButtons([
                                                'bold', 'italic', 'strike', 'link', 'heading', 'bulletList', 'orderedList', 'blockquote', 'codeBlock', 'undo', 'redo',
                                            ])
                                            ->columnSpanFull(),
                                        MarkdownEditor::make('specifications')
                                            ->label(__('Specifications'))
                                            ->toolbarButtons([
                                                'bold', 'italic', 'strike', 'link', 'heading', 'bulletList', 'orderedList', 'blockquote', 'codeBlock', 'undo', 'redo',
                                            ])
                                            ->columnSpanFull(),
                                        MarkdownEditor::make('delivery_info')
                                            ->label(__('Delivery Information'))
                                            ->toolbarButtons([
                                                'bold', 'italic', 'strike', 'link', 'heading', 'bulletList', 'orderedList', 'blockquote', 'codeBlock', 'undo', 'redo',
                                            ])
                                            ->columnSpanFull(),
                                        MarkdownEditor::make('return_info')
                                            ->label(__('Return/Exchange Information'))
                                            ->toolbarButtons([
                                                'bold', 'italic', 'strike', 'link', 'heading', 'bulletList', 'orderedList', 'blockquote', 'codeBlock', 'undo', 'redo',
                                            ])
                                            ->columnSpanFull(),
                                        TextInput::make('youtube_url')
                                            ->label(__('YouTube Video URL'))
                                            ->url()
                                            ->maxLength(500)
                                            ->placeholder('https://www.youtube.com/watch?v=...')
                                            ->helperText(__('Supported formats: youtube.com/watch?v=..., youtu.be/..., youtube.com/embed/..., youtube.com/shorts/...'))
                                            ->columnSpanFull(),
                                    ]),

                                Tab::make(__('Pricing & Inventory'))
                                    ->icon('heroicon-o-currency-bangladeshi')
                                    ->schema([
                                        Section::make(__('Pricing'))
                                            ->schema([
                                                Grid::make(3)->schema([
                                                    TextInput::make('regular_price')
                                                        ->label(__('Regular Price (BDT)'))
                                                        ->numeric()
                                                        ->minValue(0)
                                                        ->prefix('৳')
                                                        ->live(onBlur: true)
                                                        ->afterStateUpdated(function ($state, $set, $get) {
                                                            $regular = (int) $state;
                                                            $offer = (int) $get('offer_price');
                                                            if ($regular > 0 && $offer > 0 && $offer < $regular) {
                                                                $discount = round((($regular - $offer) / $regular) * 100);
                                                            }
                                                        })
                                                        ->columnSpan(1),
                                                    TextInput::make('offer_price')
                                                        ->label(__('Offer Price (BDT)'))
                                                        ->numeric()
                                                        ->minValue(0)
                                                        ->prefix('৳')
                                                        ->live(onBlur: true)
                                                        ->afterStateUpdated(function ($state, $set, $get) {
                                                            $offer = (int) $state;
                                                            $regular = (int) $get('regular_price');
                                                            if ($regular > 0 && $offer > 0 && $offer < $regular) {
                                                                $discount = round((($regular - $offer) / $regular) * 100);
                                                            }
                                                        })
                                                        ->columnSpan(1),
                                                    TextInput::make('cost_price')
                                                        ->label(__('Cost Price (BDT)'))
                                                        ->numeric()
                                                        ->minValue(0)
                                                        ->prefix('৳')
                                                        ->visible(fn (): bool => auth()->user()?->can('view_cost_price') ?? false)
                                                        ->columnSpan(1),
                                                ]),
                                            ]),

                                        Tab::make(__('Media'))
                                            ->icon('heroicon-o-photo')
                                            ->schema([
                                                Section::make(__('Image Gallery'))
                                                    ->schema([
                                                        FileUpload::make('gallery')
                                                            ->label(__('Gallery Images'))
                                                            ->image()
                                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                                            ->maxSize(5120)
                                                            ->disk('public')
                                                            ->directory('offers/gallery')
                                                            ->visibility('public')
                                                            ->multiple()
                                                            ->reorderable()
                                                            ->imagePreviewHeight('120')
                                                            ->imageEditor()
                                                            ->imageEditorAspectRatios([
                                                                null,
                                                                '1:1',
                                                                '4:3',
                                                                '16:9',
                                                            ])
                                                            ->panelLayout('grid')
                                                            ->panelLazyLoad()
                                                            ->panelGrouping('gallery')
                                                            ->columnSpanFull(),
                                                    ]),
                                                Section::make(__('Open Graph Image'))
                                                    ->schema([
                                                        FileUpload::make('og_image_path')
                                                            ->label(__('Open Graph Image'))
                                                            ->image()
                                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                                            ->maxSize(2048)
                                                            ->disk('public')
                                                            ->directory('offers/og')
                                                            ->visibility('public')
                                                            ->imagePreviewHeight('150')
                                                            ->columnSpanFull(),
                                                    ]),
                                            ]),

                                        Tab::make(__('Publishing'))
                                            ->icon('heroicon-o-calendar-days')
                                            ->schema([
                                                Section::make(__('Status'))
                                                    ->schema([
                                                        Grid::make(2)->schema([
                                                            Toggle::make('is_active')
                                                                ->label(__('Active'))
                                                                ->default(false)
                                                                ->inline(false)
                                                                ->columnSpan(1),
                                                            Toggle::make('is_featured')
                                                                ->label(__('Featured'))
                                                                ->default(false)
                                                                ->inline(false)
                                                                ->columnSpan(1),
                                                            Toggle::make('is_combo')
                                                                ->label(__('Is a Combo'))
                                                                ->default(false)
                                                                ->inline(false)
                                                                ->columnSpan(1),
                                                            Toggle::make('is_featured')
                                                                ->label(__('Featured'))
                                                                ->default(false)
                                                                ->inline(false)
                                                                ->columnSpan(1),
                                                        ]),
                                                    ]),
                                                Section::make(__('Publication Schedule'))
                                                    ->schema([
                                                        Grid::make(2)->schema([
                                                            DateTimePicker::make('published_at')
                                                                ->label(__('Published At'))
                                                                ->seconds(false)
                                                                ->displayFormat('Y-m-d H:i')
                                                                ->columnSpan(1),
                                                            DateTimePicker::make('promo_starts_at')
                                                                ->label(__('Promotion Starts At'))
                                                                ->seconds(false)
                                                                ->displayFormat('Y-m-d H:i')
                                                                ->columnSpan(1),
                                                            DateTimePicker::make('promo_ends_at')
                                                                ->label(__('Promotion Ends At'))
                                                                ->seconds(false)
                                                                ->displayFormat('Y-m-d H:i')
                                                                ->columnSpan(1),
                                                        ]),
                                                    ]),
                                                Section::make(__('Display'))
                                                    ->schema([
                                                        TextInput::make('sort_order')
                                                            ->label(__('Sort Order'))
                                                            ->numeric()
                                                            ->minValue(0)
                                                            ->default(0)
                                                            ->columnSpan(1),
                                                    ]),
                                            ]),

                                        Tab::make(__('SEO'))
                                            ->icon('heroicon-o-globe-alt')
                                            ->schema([
                                                Section::make(__('Meta Information'))
                                                    ->schema([
                                                        Grid::make(2)->schema([
                                                            TextInput::make('meta_title')
                                                                ->label(__('Meta Title'))
                                                                ->maxLength(60)
                                                                ->helperText(__('Recommended: 50-60 characters'))
                                                                ->columnSpan(1),
                                                            TextInput::make('meta_description')
                                                                ->label(__('Meta Description'))
                                                                ->maxLength(160)
                                                                ->helperText(__('Recommended: 150-160 characters'))
                                                                ->columnSpan(1),
                                                            TextInput::make('meta_keywords')
                                                                ->label(__('Meta Keywords'))
                                                                ->maxLength(255)
                                                                ->helperText(__('Comma-separated keywords'))
                                                                ->columnSpan(1),
                                                            FileUpload::make('og_image_path')
                                                                ->label(__('Open Graph Image'))
                                                                ->image()
                                                                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                                                ->maxSize(2048)
                                                                ->disk('public')
                                                                ->directory('offers/og')
                                                                ->visibility('public')
                                                                ->imagePreviewHeight('100')
                                                                ->columnSpan(1),
                                                        ]),
                                                    ]),
                                            ]),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
