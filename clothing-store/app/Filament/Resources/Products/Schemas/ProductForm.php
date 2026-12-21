<?php

declare(strict_types=1);

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Tabs')
                    ->tabs([
                        Tab::make(__('General'))
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Section::make(__('Basic Information'))
                                    ->schema([
                                        Select::make('category_id')
                                            ->label(__('Category'))
                                            ->relationship(
                                                'category',
                                                'name',
                                                modifyQueryUsing: fn (Builder $query, ?Product $record) => $query->where(function (Builder $query) use ($record): void {
                                                    $query->where('is_active', true);
                                                    if ($record) {
                                                        $query->orWhere('id', $record->category_id);
                                                    }
                                                }),
                                            )
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->getOptionLabelFromRecordUsing(fn ($record) => ($record->parent
                                                ? $record->parent->getDisplayNameAttribute().' / '
                                                : '').$record->getDisplayNameAttribute()),
                                        TextInput::make('name')
                                            ->label(__('Name (English)'))
                                            ->placeholder(__('e.g., Woodland Denim Jeans'))
                                            ->required()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (?string $state, Set $set, Get $get, ?Product $record): void {
                                                if (! $record && blank($get('slug')) && filled($state)) {
                                                    $set('slug', Str::slug($state));
                                                }
                                            }),
                                        TextInput::make('name_bn')
                                            ->label(__('Name (Bengali)'))
                                            ->placeholder(__('যেমন: উডল্যান্ড ডেনিম জিন্স'))
                                            ->maxLength(255),
                                        TextInput::make('slug')
                                            ->label(__('Slug'))
                                            ->placeholder(__('Generated from product name if left blank'))
                                            ->helperText(__('Leave blank to generate a unique slug from the product name.'))
                                            ->dehydrateStateUsing(fn (?string $state, ?Product $record): string => filled($state)
                                                ? Str::slug($state)
                                                : ($record?->slug ?? ''))
                                            ->maxLength(255)
                                            ->unique(Product::class, 'slug', ignoreRecord: true),
                                        TextInput::make('sku')
                                            ->label(__('SKU'))
                                            ->maxLength(100)
                                            ->unique(Product::class, 'sku', ignoreRecord: true),
                                        TextInput::make('price')
                                            ->label(__('Offer / Selling Price (৳)'))
                                            ->required()
                                            ->numeric()
                                            ->minValue(0)
                                            ->prefix('৳')
                                            ->live(onBlur: true),
                                        TextInput::make('compare_at_price')
                                            ->label(__('Regular Price (৳)'))
                                            ->numeric()
                                            ->gt('price')
                                            ->minValue(0)
                                            ->prefix('৳')
                                            ->live(onBlur: true)
                                            ->helperText(function (Get $get): ?string {
                                                $price = (float) ($get('price') ?? 0);
                                                $reg = (float) ($get('compare_at_price') ?? 0);
                                                if ($price > 0 && $reg > $price) {
                                                    $pct = (int) round((($reg - $price) / $reg) * 100);

                                                    return __('Customer sees -:pct% OFF (saves ৳:amt)', [
                                                        'pct' => $pct,
                                                        'amt' => number_format($reg - $price),
                                                    ]);
                                                }

                                                return __('Optional higher price shown crossed out.');
                                            }),
                                        TextInput::make('cost_price')
                                            ->label(__('Cost Price (৳)'))
                                            ->numeric()
                                            ->minValue(0)
                                            ->prefix('৳')
                                            ->live(onBlur: true)
                                            ->helperText(function (Get $get): ?string {
                                                $price = (float) ($get('price') ?? 0);
                                                $cost = (float) ($get('cost_price') ?? 0);
                                                if ($price > 0 && $cost > 0) {
                                                    $profit = $price - $cost;
                                                    $margin = (int) round(($profit / $price) * 100);

                                                    return __('Profit: ৳:amt (:pct% margin)', [
                                                        'amt' => number_format($profit),
                                                        'pct' => $margin,
                                                    ]);
                                                }

                                                return null;
                                            })
                                            ->visible(fn () => auth()->user()?->can('view_cost_price')),
                                    ])->columns(2),

                                Section::make(__('Descriptions'))
                                    ->schema([
                                        TextInput::make('fabric')
                                            ->label(__('Fabric'))
                                            ->placeholder(__('e.g., Soft Cotton Fleece Blend'))
                                            ->formatStateUsing(fn (?string $state): ?string => $state !== null ? trim(strip_tags($state)) : null)
                                            ->dehydrateStateUsing(fn (?string $state): ?string => filled($state) ? trim(strip_tags($state)) : null)
                                            ->maxLength(255),
                                        TextInput::make('fit')
                                            ->label(__('Fit'))
                                            ->placeholder(__('e.g., Relaxed Comfort Fit'))
                                            ->formatStateUsing(fn (?string $state): ?string => $state !== null ? trim(strip_tags($state)) : null)
                                            ->dehydrateStateUsing(fn (?string $state): ?string => filled($state) ? trim(strip_tags($state)) : null)
                                            ->maxLength(50),
                                        RichEditor::make('short_description')
                                            ->label(__('Short Description'))
                                            ->placeholder(__('Write a brief summary shown near the price...'))
                                            ->toolbarButtons([
                                                ['bold', 'italic', 'underline', 'link'],
                                                ['bulletList', 'orderedList'],
                                                ['undo', 'redo'],
                                            ])
                                            ->columnSpanFull(),
                                        RichEditor::make('description')
                                            ->label(__('Full Description'))
                                            ->placeholder(__('Write product details, specifications, highlights...'))
                                            ->toolbarButtons([
                                                ['bold', 'italic', 'underline', 'strike', 'link'],
                                                ['h2', 'h3', 'blockquote'],
                                                ['bulletList', 'orderedList'],
                                                ['undo', 'redo'],
                                            ])
                                            ->columnSpanFull(),
                                        RichEditor::make('care')
                                            ->label(__('Care Instructions'))
                                            ->placeholder(__('e.g., Wash cold inside out. Do not bleach. Hang to dry.'))
                                            ->toolbarButtons([
                                                ['bold', 'italic', 'underline'],
                                                ['bulletList', 'orderedList'],
                                                ['undo', 'redo'],
                                            ])
                                            ->columnSpanFull(),
                                    ])->columns(2),

                            ]),

                        Tab::make(__('Images'))
                            ->icon('heroicon-o-photo')
                            ->schema([
                                FileUpload::make('gallery')
                                    ->label(__('Product Images'))
                                    ->helperText(__('Upload up to 10 product photos (max 15 MB each). Large photos are automatically resized & converted to lightweight JPG (≤ 350 KB). The first image is used as the main product image.'))
                                    ->multiple()
                                    ->reorderable()
                                    ->appendFiles()
                                    ->image()
                                    ->directory('products')
                                    ->disk('public')
                                    ->visibility('public')
                                    ->panelLayout('grid')
                                    ->itemPanelAspectRatio('1:1')
                                    ->imagePreviewHeight('150')
                                    ->maxSize(15360)
                                    ->maxFiles(10)
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->columnSpanFull(),

                                Section::make(__('Image Color & Size (Optional)'))
                                    ->description(__('Optionally link uploaded images to a specific color or size so the product gallery switches automatically when a customer selects that option.'))
                                    ->visible(fn (?Product $record): bool => (bool) $record?->exists && $record->getMedia('gallery')->isNotEmpty())
                                    ->schema([
                                        Repeater::make('gallery_tags')
                                            ->label('')
                                            ->addable(false)
                                            ->deletable(false)
                                            ->reorderable(false)
                                            ->schema([
                                                Grid::make(3)
                                                    ->schema([
                                                        Hidden::make('media_id'),
                                                        Hidden::make('preview_url'),
                                                        Placeholder::make('thumbnail')
                                                            ->label(__('Image'))
                                                            ->content(fn (Get $get): HtmlString => new HtmlString(
                                                                filled($get('preview_url'))
                                                                    ? '<img src="'.e((string) $get('preview_url')).'" alt="" class="h-16 w-16 rounded-lg object-cover border border-gray-200 dark:border-gray-700" />'
                                                                    : ''
                                                            )),
                                                        Select::make('color_id')
                                                            ->label(__('Color (Optional)'))
                                                            ->placeholder(__('Any Color'))
                                                            ->options(fn () => Color::query()
                                                                ->where('is_active', true)
                                                                ->orderBy('sort_order')
                                                                ->get()
                                                                ->mapWithKeys(fn (Color $color): array => [$color->id => $color->getDisplayNameAttribute()])
                                                                ->all())
                                                            ->searchable()
                                                            ->preload(),
                                                        Select::make('size')
                                                            ->label(__('Size (Optional)'))
                                                            ->placeholder(__('Any Size'))
                                                            ->options([
                                                                'S' => 'S', 'M' => 'M', 'L' => 'L', 'XL' => 'XL', 'XXL' => 'XXL', '3XL' => '3XL',
                                                                '28' => '28', '30' => '30', '32' => '32', '34' => '34', '36' => '36', '38' => '38', '40' => '40',
                                                                'Free' => 'Free',
                                                            ])
                                                            ->native(false),
                                                    ]),
                                            ]),
                                    ]),
                            ]),

                        Tab::make(__('Variants'))
                            ->icon('heroicon-o-squares-2x2')
                            ->schema([
                                Section::make(__('Product Variants'))
                                    ->description(__('Manage size × color variants with stock and price overrides'))
                                    ->schema([
                                        Repeater::make('variants')
                                            ->label('')
                                            ->minItems(1)
                                            ->helperText(__('Add one row for each size and color combination you sell. At least one variant is required.'))
                                            ->schema([
                                                Grid::make(4)
                                                    ->schema([
                                                        Hidden::make('id'),
                                                        Select::make('size')
                                                            ->label(__('Size'))
                                                            ->options([
                                                                'S' => 'S', 'M' => 'M', 'L' => 'L', 'XL' => 'XL', 'XXL' => 'XXL', '3XL' => '3XL',
                                                                '28' => '28', '30' => '30', '32' => '32', '34' => '34', '36' => '36', '38' => '38', '40' => '40',
                                                                'Free' => 'Free',
                                                            ])
                                                            ->required()
                                                            ->native(false),
                                                        Select::make('color_id')
                                                            ->label(__('Color'))
                                                            ->options(fn () => Color::query()
                                                                ->where('is_active', true)
                                                                ->orderBy('sort_order')
                                                                ->get()
                                                                ->mapWithKeys(fn (Color $color): array => [$color->id => $color->getDisplayNameAttribute()])
                                                                ->all())
                                                            ->searchable()
                                                            ->preload()
                                                            ->required(),
                                                        TextInput::make('price')
                                                            ->label(__('Price Override (৳)'))
                                                            ->numeric()
                                                            ->minValue(0)
                                                            ->prefix('৳')
                                                            ->helperText(__('Leave empty to use product price')),
                                                        TextInput::make('stock')
                                                            ->label(__('Stock'))
                                                            ->required()
                                                            ->numeric()
                                                            ->integer()
                                                            ->minValue(0)
                                                            ->default(0),
                                                        TextInput::make('low_stock_threshold')
                                                            ->label(__('Low-Stock Alert At'))
                                                            ->numeric()
                                                            ->integer()
                                                            ->minValue(0)
                                                            ->nullable()
                                                            ->placeholder('5')
                                                            ->helperText(__('Optional override for Inventory alerts')),
                                                        TextInput::make('sku')
                                                            ->label(__('SKU'))
                                                            ->maxLength(100)
                                                            ->helperText(__('Optional. A unique SKU is generated if left blank.'))
                                                            ->unique(
                                                                table: ProductVariant::class,
                                                                column: 'sku',
                                                                ignoreRecord: false,
                                                                modifyRuleUsing: fn ($rule, Get $get) => filled($get('id')) ? $rule->ignore($get('id')) : $rule,
                                                            ),
                                                        Toggle::make('is_active')
                                                            ->label(__('Active'))
                                                            ->default(true),
                                                    ])->columns(2),
                                            ])
                                            ->addActionLabel(__('Add Variant'))
                                            ->reorderable()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => trim(($state['size'] ?? '').' / '.(filled($state['color_id'] ?? null)
                                                ? Color::find($state['color_id'])?->getDisplayNameAttribute()
                                                : ''))
                                            )
                                            ->columns(1),
                                    ])
                                    ->columns(1),
                            ]),

                        Tab::make(__('SEO'))
                            ->icon('heroicon-o-magnifying-glass')
                            ->schema([
                                Section::make(__('Search Engine Optimization'))
                                    ->schema([
                                        TextInput::make('meta_title')
                                            ->label(__('Meta Title'))
                                            ->maxLength(255)
                                            ->helperText(__('Max 60 characters recommended')),
                                        Textarea::make('meta_description')
                                            ->label(__('Meta Description'))
                                            ->maxLength(500)
                                            ->rows(3)
                                            ->helperText(__('Max 160 characters recommended')),
                                    ])->columns(1),
                            ]),

                        Tab::make(__('Display'))
                            ->icon('heroicon-o-eye')
                            ->schema([
                                Section::make(__('Display Options'))
                                    ->schema([
                                        Toggle::make('is_active')
                                            ->label(__('Active'))
                                            ->default(true),
                                        Toggle::make('is_featured')
                                            ->label(__('Featured'))
                                            ->default(false),
                                        Toggle::make('is_new')
                                            ->label(__('New Arrival'))
                                            ->default(false),
                                        Select::make('size_chart_id')
                                            ->label(__('Size Chart'))
                                            ->relationship('sizeChart', 'name')
                                            ->searchable()
                                            ->preload(),
                                        DateTimePicker::make('published_at')
                                            ->label(__('Published At'))
                                            ->native(false),
                                    ])->columns(4),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
