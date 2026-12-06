<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use App\Filament\Widgets\BkashConfigBanner;
use App\Filament\Widgets\LowStockAlertsWidget;
use App\Filament\Widgets\PendingActionsWidget;
use App\Filament\Widgets\QuickMetricsWidget;
use App\Filament\Widgets\RecentOrders;
use App\Filament\Widgets\RevenueChartWidget;
use App\Filament\Widgets\StatsOverview;
use App\Http\Middleware\AdminIdleTimeout;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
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
            ->brandName(fn () => settings('store_name', config('app.name')))
            ->brandLogo(fn () => $this->resolvePublicAsset(settings('store_logo'), '/storage/branding/store-logo.png'))
            ->brandLogoHeight('2.25rem')
            ->favicon(fn () => $this->resolvePublicAsset(settings('store_favicon'), '/storage/branding/store-favicon.png'))
            ->colors([
                'primary' => Color::Amber,
            ])
            ->sidebarCollapsibleOnDesktop()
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

    private function resolvePublicAsset(?string $value, string $fallback): string
    {
        if (! filled($value)) {
            return $fallback;
        }

        if (Str::startsWith($value, ['http://', 'https://', '/'])) {
            $path = parse_url($value, PHP_URL_PATH);
            $host = parse_url($value, PHP_URL_HOST);

            if ($path && $host && in_array($host, ['localhost', '127.0.0.1'], true) && str_starts_with($path, '/storage/')) {
                return $path;
            }

            return $value;
        }

        return '/storage/'.ltrim($value, '/');
    }
}
