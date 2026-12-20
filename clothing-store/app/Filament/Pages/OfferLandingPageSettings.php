<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Enums\NavigationGroup;
use App\Models\Combo;
use App\Models\OfferLandingPage;
use App\Models\Product;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;

class OfferLandingPageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.offer-landing-page-settings';

    protected static ?string $navigationLabel = 'Offers Landing Page';

    protected static string|\UnitEnum|null $navigationGroup = NavigationGroup::Marketing;

    protected static ?string $title = 'Offers Landing Page (/offers)';

    protected static ?int $navigationSort = 0;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    public ?array $data = [];

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->can('view_banners') || $user?->can('manage_banners') || $user?->can('manage_settings'));
    }

    public static function canEdit(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->can('manage_banners') || $user?->can('manage_settings'));
    }

    public function mount(): void
    {
        $landing = OfferLandingPage::current();

        if ($landing) {
            $this->form->fill([
                'target_type' => $landing->target_type,
                'product_id' => $landing->product_id,
                'combo_id' => $landing->combo_id,
                'headline' => $landing->headline,
                'description' => $landing->description,
                'promo_content' => $landing->promo_content,
                'hero_image' => $landing->hero_image,
                'youtube_url' => $landing->youtube_url,
                'regular_price_bdt' => $landing->regular_price ? round($landing->regular_price / 100, 2) : null,
                'offer_price_bdt' => $landing->offer_price ? round($landing->offer_price / 100, 2) : null,
                'cta_label' => $landing->cta_label ?: 'Buy Now',
                'is_published' => $landing->is_published,
                'meta_title' => $landing->meta_title,
                'meta_description' => $landing->meta_description,
                'meta_keywords' => $landing->meta_keywords,
                'og_image' => $landing->og_image,
            ]);
        } else {
            $this->form->fill([
                'target_type' => OfferLandingPage::TARGET_PRODUCT,
                'cta_label' => 'Buy Now',
                'is_published' => false,
            ]);
        }
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->disabled(fn (): bool => ! static::canEdit())
            ->schema([
                Tabs::make('offer_landing_tabs')
                    ->tabs([
                        Tab::make(__('Featured Offer'))
                            ->icon('heroicon-o-sparkles')
                            ->schema([
                                Section::make(__('Select Single Featured Target'))
                                    ->description(__('Choose either one Product OR one Combo to feature on /offers. Selecting one automatically clears the other.'))
                                    ->schema([
                                        Radio::make('target_type')
                                            ->label(__('Offer Type'))
                                            ->options([
                                                OfferLandingPage::TARGET_PRODUCT => __('Single Product'),
                                                OfferLandingPage::TARGET_COMBO => __('Combo Bundle'),
                                            ])
                                            ->inline()
                                            ->required()
                                            ->live()
                                            ->afterStateUpdated(function (?string $state, Set $set): void {
                                                if ($state === OfferLandingPage::TARGET_PRODUCT) {
                                                    $set('combo_id', null);
                                                } else {
                                                    $set('product_id', null);
                                                }
                                            }),

                                        Select::make('product_id')
                                            ->label(__('Featured Product'))
                                            ->options(fn () => Product::query()
                                                ->where('is_active', true)
                                                ->orderBy('name')
                                                ->get()
                                                ->mapWithKeys(fn (Product $p): array => [
                                                    $p->id => $p->name.' (৳'.number_format($p->price / 100, 2).')',
                                                ])
                                                ->all())
                                            ->searchable()
                                            ->preload()
                                            ->live()
                                            ->afterStateUpdated(function ($state, Set $set): void {
                                                if (! $state) {
                                                    return;
                                                }
                                                $product = Product::find((int) $state);
                                                if (! $product) {
                                                    return;
                                                }
                                                $summary = trim(strip_tags((string) ($product->short_description ?: $product->description)));
                                                $set('headline', $product->name);
                                                $set('description', \Illuminate\Support\Str::limit($summary, 400));
                                                $set('regular_price_bdt', $product->compare_at_price ? round($product->compare_at_price / 100, 2) : round($product->price / 100, 2));
                                                $set('offer_price_bdt', round($product->price / 100, 2));
                                                $set('meta_title', $product->meta_title ?: $product->name);
                                                $set('meta_description', $product->meta_description ?: \Illuminate\Support\Str::limit($summary, 160));
                                            })
                                            ->helperText(__('Selecting a product automatically fills its headline, description, pricing, SEO, and uses its gallery image if no custom Hero Image is uploaded.'))
                                            ->visible(fn (Get $get): bool => $get('target_type') === OfferLandingPage::TARGET_PRODUCT)
                                            ->required(fn (Get $get): bool => $get('target_type') === OfferLandingPage::TARGET_PRODUCT),

                                        Select::make('combo_id')
                                            ->label(__('Featured Combo'))
                                            ->options(fn () => Combo::query()
                                                ->where('is_active', true)
                                                ->orderBy('name')
                                                ->get()
                                                ->mapWithKeys(fn (Combo $c): array => [
                                                    $c->id => $c->name.' (৳'.number_format($c->combo_price / 100, 2).')',
                                                ])
                                                ->all())
                                            ->searchable()
                                            ->preload()
                                            ->live()
                                            ->afterStateUpdated(function ($state, Set $set): void {
                                                if (! $state) {
                                                    return;
                                                }
                                                $combo = Combo::find((int) $state);
                                                if (! $combo) {
                                                    return;
                                                }
                                                $summary = trim(strip_tags((string) ($combo->description ?? '')));
                                                $set('headline', $combo->name);
                                                $set('description', \Illuminate\Support\Str::limit($summary, 400));
                                                $set('regular_price_bdt', $combo->original_price ? round($combo->original_price / 100, 2) : round($combo->combo_price / 100, 2));
                                                $set('offer_price_bdt', round($combo->combo_price / 100, 2));
                                                $set('meta_title', $combo->meta_title ?: $combo->name);
                                                $set('meta_description', $combo->meta_description ?: \Illuminate\Support\Str::limit($summary, 160));
                                            })
                                            ->helperText(__('Selecting a combo automatically fills its headline, description, pricing, SEO, and uses its image if no custom Hero Image is uploaded.'))
                                            ->visible(fn (Get $get): bool => $get('target_type') === OfferLandingPage::TARGET_COMBO)
                                            ->required(fn (Get $get): bool => $get('target_type') === OfferLandingPage::TARGET_COMBO),

                                        Toggle::make('is_published')
                                            ->label(__('Publish /offers Landing Page'))
                                            ->helperText(__('When unpublished, /offers returns HTTP 404.'))
                                            ->default(false),
                                    ])->columns(1),

                                Section::make(__('Promotional Pricing (Optional Override)'))
                                    ->description(__('Leave blank to automatically use the selected Product or Combo price.'))
                                    ->schema([
                                        TextInput::make('regular_price_bdt')
                                            ->label(__('Regular Price (BDT)'))
                                            ->numeric()
                                            ->minValue(0)
                                            ->prefix('৳')
                                            ->helperText(__('Shown struck-through to highlight the discount.')),

                                        TextInput::make('offer_price_bdt')
                                            ->label(__('Offer Price (BDT)'))
                                            ->numeric()
                                            ->minValue(1)
                                            ->prefix('৳')
                                            ->helperText(__('Authoritative promotional unit/bundle price charged at checkout.')),
                                    ])->columns(2),
                            ]),

                        Tab::make(__('Hero & Content'))
                            ->icon('heroicon-o-photo')
                            ->schema([
                                Section::make(__('Headline & Copy'))
                                    ->schema([
                                        TextInput::make('headline')
                                            ->label(__('Landing Headline'))
                                            ->required()
                                            ->maxLength(255)
                                            ->columnSpanFull(),

                                        Textarea::make('description')
                                            ->label(__('Lead Description'))
                                            ->rows(3)
                                            ->maxLength(1000)
                                            ->columnSpanFull(),

                                        MarkdownEditor::make('promo_content')
                                            ->label(__('Promotional Content / Highlights'))
                                            ->toolbarButtons([
                                                'bold', 'italic', 'strike', 'link', 'heading', 'bulletList', 'orderedList', 'blockquote', 'undo', 'redo',
                                            ])
                                            ->columnSpanFull(),

                                        TextInput::make('cta_label')
                                            ->label(__('Buy Now Button Label'))
                                            ->maxLength(60)
                                            ->default('Buy Now')
                                            ->placeholder('Buy Now'),

                                        TextInput::make('youtube_url')
                                            ->label(__('Optional YouTube Video URL'))
                                            ->url()
                                            ->maxLength(500)
                                            ->placeholder('https://www.youtube.com/watch?v=...'),
                                    ])->columns(2),

                                Section::make(__('Hero Image (Local Storage)'))
                                    ->schema([
                                        FileUpload::make('hero_image')
                                            ->label(__('Hero Image'))
                                            ->image()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(5120)
                                            ->disk('public')
                                            ->directory('offers-landing/hero')
                                            ->visibility('public')
                                            ->imagePreviewHeight('180')
                                            ->helperText(__('Optional custom hero banner/photo. Falls back to the selected Product/Combo gallery if empty.'))
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make(__('SEO'))
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                Section::make(__('Search Engine & Social Metadata'))
                                    ->schema([
                                        TextInput::make('meta_title')
                                            ->label(__('Meta Title'))
                                            ->maxLength(255)
                                            ->helperText(__('Recommended: 50-60 characters')),

                                        TextInput::make('meta_keywords')
                                            ->label(__('Meta Keywords'))
                                            ->maxLength(255)
                                            ->helperText(__('Comma-separated keywords')),

                                        Textarea::make('meta_description')
                                            ->label(__('Meta Description'))
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->helperText(__('Recommended: 150-160 characters'))
                                            ->columnSpanFull(),

                                        FileUpload::make('og_image')
                                            ->label(__('Open Graph Image'))
                                            ->image()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(2048)
                                            ->disk('public')
                                            ->directory('offers-landing/og')
                                            ->visibility('public')
                                            ->imagePreviewHeight('120')
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),
                    ]),
            ]);
    }

    public function save(): void
    {
        abort_unless(static::canEdit(), 403);

        $state = $this->form->getState();
        $landing = OfferLandingPage::current() ?? new OfferLandingPage;

        $oldHero = $landing->hero_image;
        $oldOg = $landing->og_image;

        $targetType = $state['target_type'] ?? OfferLandingPage::TARGET_PRODUCT;
        $regularMinor = filled($state['regular_price_bdt'] ?? null)
            ? (int) round((float) $state['regular_price_bdt'] * 100)
            : null;
        $offerMinor = filled($state['offer_price_bdt'] ?? null)
            ? (int) round((float) $state['offer_price_bdt'] * 100)
            : null;

        $landing->fill([
            'target_type' => $targetType,
            'product_id' => $targetType === OfferLandingPage::TARGET_PRODUCT ? ($state['product_id'] ?? null) : null,
            'combo_id' => $targetType === OfferLandingPage::TARGET_COMBO ? ($state['combo_id'] ?? null) : null,
            'headline' => $state['headline'],
            'description' => $state['description'] ?? null,
            'promo_content' => $state['promo_content'] ?? null,
            'hero_image' => $state['hero_image'] ?? null,
            'youtube_url' => $state['youtube_url'] ?? null,
            'regular_price' => $regularMinor,
            'offer_price' => $offerMinor,
            'cta_label' => filled($state['cta_label'] ?? null) ? $state['cta_label'] : 'Buy Now',
            'is_published' => (bool) ($state['is_published'] ?? false),
            'meta_title' => $state['meta_title'] ?? null,
            'meta_description' => $state['meta_description'] ?? null,
            'meta_keywords' => $state['meta_keywords'] ?? null,
            'og_image' => $state['og_image'] ?? null,
        ]);

        $landing->save();

        if (filled($oldHero) && $oldHero !== $landing->hero_image) {
            Storage::disk('public')->delete($oldHero);
        }
        if (filled($oldOg) && $oldOg !== $landing->og_image) {
            Storage::disk('public')->delete($oldOg);
        }

        Notification::make()
            ->title(__('Offers landing page saved'))
            ->success()
            ->send();
    }
}
