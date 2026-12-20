<?php

namespace App\Providers\Filament;

use App\Enums\NavigationGroup as NavGroupEnum;
use App\Filament\Pages\Auth\Login;
use App\Filament\Widgets\BkashConfigBanner;
use App\Filament\Widgets\LowStockAlertsWidget;
use App\Filament\Widgets\PendingActionsWidget;
use App\Filament\Widgets\QuickMetricsWidget;
use App\Filament\Widgets\RecentOrders;
use App\Filament\Widgets\RevenueChartWidget;
use App\Filament\Widgets\StatsOverview;
use App\Http\Middleware\AdminIdleTimeout;
use Filament\FontProviders\GoogleFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Str;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->brandName(fn () => settings('store_name', config('store.name', 'R & M Fashion House')))
            ->brandLogo(fn () => $this->resolvePublicAsset(settings('store_logo'), '/storage/branding/store-logo.png'))
            ->brandLogoHeight('2.25rem')
            ->favicon(fn () => $this->resolvePublicAsset(settings('store_favicon'), '/storage/branding/store-favicon.png'))
            ->colors([
                'primary' => Color::Amber,
                'info' => Color::Blue,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'danger' => Color::Red,
            ])
            ->font('Plus Jakarta Sans', provider: GoogleFontProvider::class)
            ->sidebarCollapsibleOnDesktop()
            ->navigationGroups([
                NavigationGroup::make(NavGroupEnum::Orders->value),
                NavigationGroup::make(NavGroupEnum::Catalog->value),
                NavigationGroup::make(NavGroupEnum::Customers->value),
                NavigationGroup::make(NavGroupEnum::Marketing->value),
                NavigationGroup::make(NavGroupEnum::Banners->value),
                NavigationGroup::make(NavGroupEnum::Content->value),
                NavigationGroup::make(NavGroupEnum::Delivery->value),
                NavigationGroup::make(NavGroupEnum::SEO->value),
                NavigationGroup::make(NavGroupEnum::Settings->value),
            ])
            ->navigationItems([
                NavigationItem::make('View Storefront')
                    ->label(__('View Storefront'))
                    ->url(fn (): string => url('/'), shouldOpenInNewTab: true)
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->sort(99),
            ])
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                BkashConfigBanner::class,
                StatsOverview::class,
                PendingActionsWidget::class,
                RevenueChartWidget::class,
                RecentOrders::class,
                LowStockAlertsWidget::class,
                QuickMetricsWidget::class,
            ])
            ->databaseNotifications()
            ->databaseNotificationsPolling('15s')
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                AdminIdleTimeout::class,
            ]);
    }

    private function resolvePublicAsset(?string $value, string $fallback): ?string
    {
        $candidate = filled($value) ? $value : $fallback;

        if (Str::startsWith($candidate, ['http://', 'https://'])) {
            $path = parse_url($candidate, PHP_URL_PATH);
            $host = parse_url($candidate, PHP_URL_HOST);

            if ($path && $host && in_array($host, ['localhost', '127.0.0.1'], true) && str_starts_with($path, '/storage/')) {
                return file_exists(public_path(ltrim($path, '/'))) ? $path : null;
            }

            return $candidate;
        }

        $relative = Str::startsWith($candidate, '/')
            ? ltrim($candidate, '/')
            : 'storage/'.ltrim($candidate, '/');

        return file_exists(public_path($relative)) ? '/'.$relative : null;
    }
}
