<?php

declare(strict_types=1);

namespace App\Filament\Resources\Combos\Schemas;

use App\Models\Offer;
use App\Models\Product;
use App\Models\ProductVariant;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ComboForm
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
                                            Select::make('offer_id')
                                                ->label(__('Linked Offer (Optional)'))
                                                ->options(fn () => Offer::query()->orderByDesc('id')->pluck('name', 'id')->all())
                                                ->searchable()
                                                ->preload()
                                                ->helperText(__('Leave blank to automatically create a linked offer for this combo.'))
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
                                    ]),
                            ]),

                        Tab::make(__('Pricing'))
                            ->icon('heroicon-o-currency-bangladeshi')
                            ->schema([
                                Section::make(__('Pricing'))
                                    ->schema([
                                        Grid::make(3)->schema([
                                            TextInput::make('combo_price')
                                                ->label(__('Combo Price (BDT)'))
                                                ->numeric()
                                                ->minValue(1)
                                                ->required()
                                                ->prefix('৳')
                                                ->live(onBlur: true)
                                                ->afterStateUpdated(function ($state, $set, $get) {
                                                    $combo = (float) $state;
                                                    $individual = (float) $get('individual_total_price');
                                                    $set('savings_amount', $individual > $combo && $combo > 0 ? round($individual - $combo, 2) : 0);
                                                })
                                                ->columnSpan(1),
                                            TextInput::make('individual_total_price')
                                                ->label(__('Individual Total Price (BDT)'))
                                                ->numeric()
                                                ->minValue(0)
                                                ->prefix('৳')
                                                ->live(onBlur: true)
                                                ->afterStateUpdated(function ($state, $set, $get) {
                                                    $individual = (float) $state;
                                                    $combo = (float) $get('combo_price');
                                                    $set('savings_amount', $individual > $combo && $combo > 0 ? round($individual - $combo, 2) : 0);
                                                })
                                                ->columnSpan(1),
                                            TextInput::make('savings_amount')
                                                ->label(__('Savings Amount (BDT)'))
                                                ->numeric()
                                                ->minValue(0)
                                                ->prefix('৳')
                                                ->disabled()
                                                ->dehydrated()
                                                ->columnSpan(1),
                                        ]),
                                    ]),
                            ]),

                        Tab::make(__('Combo Items'))
                            ->icon('heroicon-o-cube-transparent')
                            ->schema([
                                Section::make(__('Combo Components'))
                                    ->description(__('Select products and variants to include in this combo'))
                                    ->schema([
                                        Repeater::make('items')
                                            ->label(__('Combo Items'))
                                            ->relationship('items')
                                            ->schema([
                                                Grid::make(3)->schema([
                                                    Select::make('product_id')
                                                        ->label(__('global.product'))
                                                        ->options(Product::active()->pluck('name', 'id'))
                                                        ->searchable()
                                                        ->preload()
                                                        ->required()
                                                        ->reactive()
                                                        ->afterStateUpdated(function ($state, $set) {
                                                            $set('product_variant_id', null);
                                                        })
                                                        ->columnSpan(1),
                                                    Select::make('product_variant_id')
                                                        ->label(__('Variant (Optional)'))
                                                        ->options(function (callable $get) {
                                                            $productId = $get('product_id');
                                                            if (! $productId) {
                                                                return [];
                                                            }

                                                            return ProductVariant::where('product_id', $productId)
                                                                ->where('is_active', true)
                                                                ->with('color')
                                                                ->get()
                                                                ->mapWithKeys(fn ($v) => [$v->id => $v->getVariantLabel()]);
                                                        })
                                                        ->searchable()
                                                        ->preload()
                                                        ->columnSpan(1),
                                                    TextInput::make('quantity')
                                                        ->label(__('Quantity'))
                                                        ->numeric()
                                                        ->minValue(1)
                                                        ->default(1)
                                                        ->required()
                                                        ->columnSpan(1),
                                                ]),
                                            ])
                                            ->defaultItems(0)
                                            ->minItems(1)
                                            ->maxItems(10)
                                            ->addActionLabel(__('Add Product'))
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => Product::find($state['product_id'])?->name)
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
                                                ->directory('combos/og')
                                                ->visibility('public')
                                                ->imagePreviewHeight('100')
                                                ->columnSpan(1),
                                        ]),
                                    ]),
                            ]),
                    ]),
            ])
            ->columns(1);
    }
}
