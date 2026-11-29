<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Enums\NavigationGroup;
use App\Models\Setting;
use App\Services\SeoService;
use App\Services\SettingsService;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section as SchemaSection;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Components\Attributes\Unexposed;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class SeoManager extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.seo-manager';

    protected static ?string $navigationLabel = 'SEO Manager';

    protected static string|\UnitEnum|null $navigationGroup = NavigationGroup::SEO;

    protected static ?string $title = 'SEO Manager';

    protected static ?int $navigationSort = 1;

    public ?array $data = [];

    #[Unexposed]
    public static function getNavigationIcon(): string|BackedEnum|null
    {
        return Heroicon::OutlinedGlobeAlt;
    }

    public function mount(SettingsService $settingsService): void
    {
        $settings = $settingsService->getAll();

        if (blank($settings['robots_txt'] ?? null)) {
            $settings['robots_txt'] = app(SeoService::class)->defaultRobotsTemplate();
        }

        $this->form->fill($settings);
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('view_seo') ?? false;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->disabled(fn (): bool => ! auth()->user()?->can('manage_seo'))
            ->schema([
                Tabs::make('seo_tabs')
                    ->tabs([
                        Tab::make(__('General'))
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                SchemaSection::make(__('Website SEO Settings'))
                                    ->description(__('These values are used as fallbacks across all public pages.'))
                                    ->schema([
                                        TextInput::make('seo_title')
                                            ->label(__('Website SEO Title'))
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->helperText(__('Default title for pages without a specific SEO title. 60 characters recommended.'))
                                            ->columnSpanFull(),
                                        Textarea::make('seo_description')
                                            ->label(__('Website Meta Description'))
                                            ->rows(3)
                                            ->maxLength(160)
                                            ->live(onBlur: true)
                                            ->helperText(__('Default meta description. 160 characters recommended.'))
                                            ->columnSpanFull(),
                                        TextInput::make('seo_keywords')
                                            ->label(__('Website Keywords'))
                                            ->maxLength(500)
                                            ->helperText(__('Comma-separated keywords for the website.'))
                                            ->columnSpanFull(),
                                        TextInput::make('seo_author')
                                            ->label(__('Website Author'))
                                            ->maxLength(255),
                                        TextInput::make('seo_website_name')
                                            ->label(__('Website Name'))
                                            ->maxLength(255)
                                            ->helperText(__('Used for Open Graph site name. Defaults to the store name.'))
                                            ->placeholder(fn (): string => (string) app(SettingsService::class)->storeName()),
                                        TextInput::make('canonical_base_url')
                                            ->label(__('Canonical Base URL'))
                                            ->url()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->dehydrateStateUsing(fn (?string $state): ?string => filled($state) ? rtrim($state, '/') : $state)
                                            ->helperText(__('Base URL for canonical tags. Leave empty to use APP_URL.')),
                                        Select::make('default_meta_robots')
                                            ->label(__('Default Meta Robots'))
                                            ->options([
                                                'index, follow' => 'Index, Follow',
                                                'noindex, follow' => 'No Index, Follow',
                                                'index, nofollow' => 'Index, No Follow',
                                                'noindex, nofollow' => 'No Index, No Follow',
                                            ])
                                            ->default('index, follow'),
                                        FileUpload::make('default_seo_image')
                                            ->label(__('Default SEO Image'))
                                            ->image()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(2048)
                                            ->disk('public')
                                            ->directory('seo')
                                            ->visibility('public')
                                            ->imagePreviewHeight('100')
                                            ->helperText(__('Default Open Graph / Twitter image used when a page has no specific image.')),
                                        FileUpload::make('favicon_url')
                                            ->label(__('Favicon'))
                                            ->image()
                                            ->acceptedFileTypes(['image/png'])
                                            ->maxSize(512)
                                            ->disk('public')
                                            ->directory('branding')
                                            ->visibility('public')
                                            ->imagePreviewHeight('64')
                                            ->helperText(__('Square PNG, ideally 32x32 or 48x48 pixels. Maximum 512 KB.')),
                                    ])->columns(2),
                            ]),

                        Tab::make(__('Homepage'))
                            ->icon('heroicon-o-home')
                            ->schema([
                                SchemaSection::make(__('Homepage SEO Override'))
                                    ->description(__('These settings override the general defaults on the homepage only. Leave empty to inherit the general value.'))
                                    ->schema([
                                        TextInput::make('homepage_seo_title')
                                            ->label(__('Homepage SEO Title'))
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->helperText(__('60 characters recommended.')),
                                        Textarea::make('homepage_seo_description')
                                            ->label(__('Homepage Meta Description'))
                                            ->rows(3)
                                            ->maxLength(160)
                                            ->live(onBlur: true)
                                            ->helperText(__('160 characters recommended.')),
                                        TextInput::make('homepage_seo_keywords')
                                            ->label(__('Homepage Keywords'))
                                            ->maxLength(500)
                                            ->helperText(__('Comma-separated keywords for the homepage.')),
                                        TextInput::make('homepage_canonical_url')
                                            ->label(__('Homepage Canonical URL'))
                                            ->url()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->dehydrateStateUsing(fn (?string $state): ?string => filled($state) ? rtrim($state, '/') : $state),
                                        FileUpload::make('homepage_og_image')
                                            ->label(__('Homepage Open Graph Image'))
                                            ->image()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(2048)
                                            ->disk('public')
                                            ->directory('seo')
                                            ->visibility('public')
                                            ->imagePreviewHeight('100'),
                                        Select::make('homepage_robots')
                                            ->label(__('Homepage Robots'))
                                            ->options([
                                                'index, follow' => 'Index, Follow',
                                                'noindex, follow' => 'No Index, Follow',
                                                'index, nofollow' => 'Index, No Follow',
                                                'noindex, nofollow' => 'No Index, No Follow',
                                            ])
                                            ->default('index, follow'),
                                    ])->columns(2),

                                SchemaSection::make(__('Google Search Preview'))
                                    ->description(__('Preview of how the homepage may appear in Google search results.'))
                                    ->schema([
                                        View::make('filament.pages.partials.seo-preview')
                                            ->viewData(fn (Get $get): array => [
                                                'title' => (string) ($get('homepage_seo_title') ?: $get('seo_title') ?: $get('seo_website_name') ?: app(SettingsService::class)->storeName()),
                                                'description' => (string) ($get('homepage_seo_description') ?: $get('seo_description') ?: ''),
                                                'url' => (string) ($get('homepage_canonical_url') ?: $get('canonical_base_url') ?: config('app.url')),
                                                'siteName' => (string) ($get('seo_website_name') ?: app(SettingsService::class)->storeName()),
                                                'favicon' => app(SeoService::class)->resolveImageUrl((string) ($get('favicon_url') ?: settings('store_favicon'))),
                                            ])
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make(__('Social Media'))
                            ->icon('heroicon-o-share')
                            ->schema([
                                SchemaSection::make(__('Social Media Links'))
                                    ->description(__('Used in the storefront and social metadata.'))
                                    ->schema([
                                        TextInput::make('facebook_url')->label(__('Facebook URL'))->url()->maxLength(255)->placeholder('https://facebook.com/yourpage'),
                                        TextInput::make('instagram_url')->label(__('Instagram URL'))->url()->maxLength(255)->placeholder('https://instagram.com/yourpage'),
                                        TextInput::make('youtube_url')->label(__('YouTube URL'))->url()->maxLength(255)->placeholder('https://youtube.com/yourchannel'),
                                        TextInput::make('tiktok_url')->label(__('TikTok URL'))->url()->maxLength(255)->placeholder('https://tiktok.com/@yourpage'),
                                        TextInput::make('twitter_url')->label(__('X (Twitter) URL'))->url()->maxLength(255)->placeholder('https://x.com/yourpage'),
                                    ])->columns(2),

                                SchemaSection::make(__('Open Graph Defaults'))
                                    ->description(__('Default Open Graph tags used when a page has no specific values.'))
                                    ->schema([
                                        TextInput::make('default_og_title')->label(__('Default OG Title'))->maxLength(255)->columnSpanFull(),
                                        Textarea::make('default_og_description')->label(__('Default OG Description'))->rows(3)->maxLength(300)->columnSpanFull(),
                                        FileUpload::make('default_og_image')
                                            ->label(__('Default OG Image'))
                                            ->image()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(2048)
                                            ->disk('public')
                                            ->directory('seo')
                                            ->visibility('public')
                                            ->imagePreviewHeight('100')
                                            ->columnSpanFull(),
                                    ])->columns(2),

                                SchemaSection::make(__('Twitter Card'))
                                    ->schema([
                                        Select::make('twitter_card_type')
                                            ->label(__('Twitter Card Type'))
                                            ->options([
                                                'summary' => 'Summary (small image)',
                                                'summary_large_image' => 'Summary Large Image (recommended)',
                                            ])
                                            ->default('summary_large_image')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make(__('Robots.txt'))
                            ->icon('heroicon-o-cog-6-tooth')
                            ->schema([
                                SchemaSection::make(__('Robots.txt Content'))
                                    ->description(__('Plain-text robots.txt content. A sitemap line is added automatically when missing.'))
                                    ->schema([
                                        Textarea::make('robots_txt')
                                            ->label(__('Robots.txt'))
                                            ->rows(14)
                                            ->maxLength(20000)
                                            ->extraInputAttributes(['class' => 'font-mono text-sm'])
                                            ->helperText(__('Use one directive per line. Example: User-agent: * / Allow: / / Disallow: /admin'))
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make(__('Sitemap'))
                            ->icon('heroicon-o-map')
                            ->schema([
                                SchemaSection::make(__('XML Sitemap'))
                                    ->description(__('The sitemap is generated dynamically and includes the homepage, published pages, categories, and products.'))
                                    ->schema([
                                        Toggle::make('sitemap_enabled')
                                            ->label(__('Enable Sitemap'))
                                            ->default(true)
                                            ->helperText(__('When disabled, /sitemap.xml returns 404.')),
                                        View::make('filament.pages.partials.sitemap-info')
                                            ->viewData(fn (Get $get): array => [
                                                'sitemapUrl' => app(SeoService::class)->canonicalUrl(
                                                    'sitemap.xml',
                                                    ['canonical_base_url' => $get('canonical_base_url')]
                                                ),
                                            ])
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    public function save(SettingsService $settingsService, SeoService $seoService): void
    {
        Gate::authorize('manage_seo');

        $data = $this->form->getState();

        if (! $this->validateRobotsTxt($data, $seoService)) {
            return;
        }

        foreach ($data as $key => $value) {
            if ($key === 'seo_tabs') {
                continue;
            }

            if (str_starts_with($key, 'preview_') || str_starts_with($key, 'sitemap_info_')) {
                continue;
            }

            if (is_array($value)) {
                $value = reset($value) ?: null;
            }

            $setting = Setting::where('key', $key)->first();
            $type = $setting?->type ?? 'string';
            $group = $setting?->group ?? $this->groupFor($key);

            $oldFilePath = in_array($key, ['default_seo_image', 'favicon_url', 'homepage_og_image', 'default_og_image'], true)
                ? $settingsService->get($key)
                : null;

            $settingsService->set($key, $value, $type, $group);

            if (filled($oldFilePath) && is_string($oldFilePath) && $oldFilePath !== $value) {
                Storage::disk('public')->delete($oldFilePath);
            }
        }

        $settingsService->clearCache();

        Notification::make()
            ->title(__('SEO settings saved successfully'))
            ->success()
            ->send();
    }

    public function resetRobotsTxt(): void
    {
        Gate::authorize('manage_seo');

        $this->data['robots_txt'] = app(SeoService::class)->defaultRobotsTemplate();

        Notification::make()
            ->title(__('Default robots.txt template loaded'))
            ->body(__('Review the content and save to apply it.'))
            ->success()
            ->send();
    }

    private function validateRobotsTxt(array &$data, SeoService $seoService): bool
    {
        $robots = trim((string) ($data['robots_txt'] ?? ''));

        if ($robots === '') {
            return true;
        }

        if (preg_match('/<[^>]+>/', $robots) === 1) {
            return $this->robotsError(__('Robots.txt must be plain text and cannot contain HTML tags.'));
        }

        if (preg_match('/^\s*User-agent\s*:/mi', $robots) !== 1) {
            return $this->robotsError(__('Robots.txt must include at least one User-agent directive.'));
        }

        if (preg_match('/^\s*(Allow|Disallow)\s*:/mi', $robots) !== 1) {
            return $this->robotsError(__('Robots.txt must include at least one Allow or Disallow directive.'));
        }

        $baseUrl = rtrim((string) ($data['canonical_base_url'] ?? ''), '/') ?: (string) config('app.url');
        $robots = str_replace('https://example.com', $baseUrl, $robots);

        $data['robots_txt'] = $seoService->normaliseRobotsTxt($robots, $baseUrl);

        return true;
    }

    private function robotsError(string $message): bool
    {
        $this->addError('data.robots_txt', $message);

        Notification::make()
            ->title(__('Robots.txt could not be saved'))
            ->body($message)
            ->danger()
            ->send();

        return false;
    }

    private function groupFor(string $key): string
    {
        return match (true) {
            str_starts_with($key, 'homepage_') => 'seo_homepage',
            in_array($key, ['facebook_url', 'instagram_url', 'youtube_url', 'tiktok_url', 'twitter_url', 'default_og_title', 'default_og_description', 'default_og_image', 'twitter_card_type'], true) => 'seo_social',
            $key === 'robots_txt' => 'seo_robots',
            $key === 'sitemap_enabled' => 'seo_sitemap',
            default => 'seo_general',
        };
    }
}
