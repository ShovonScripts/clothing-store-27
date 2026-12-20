<?php

declare(strict_types=1);

namespace App\Filament\Resources\Banners\Widgets;

use App\Models\Banner;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BannerStatsWidget extends BaseWidget
{
    protected ?string $pollingInterval = null;

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $total = Banner::query()->count();
        $live = Banner::query()->active()->count();
        $homeSlots = Banner::query()
            ->active()
            ->whereIn('placement', ['home_primary', 'home_support_1', 'home_support_2'])
            ->count();
        $activePopups = Banner::query()
            ->active()
            ->where('placement', 'popup')
            ->count();
        $scheduled = Banner::query()
            ->where('is_active', true)
            ->whereNotNull('starts_at')
            ->where('starts_at', '>', now())
            ->count();

        return [
            Stat::make(__('Total Banners'), (string) $total)
                ->description($scheduled > 0 ? __(':count scheduled ahead', ['count' => $scheduled]) : __('All banner types'))
                ->descriptionIcon('heroicon-m-photo')
                ->color('info'),

            Stat::make(__('Live Now'), (string) $live)
                ->description(__('Visible on storefront'))
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make(__('Homepage Slots'), "{$homeSlots} / 3")
                ->description(__('Main + 2 support cards'))
                ->descriptionIcon('heroicon-m-home')
                ->color($homeSlots === 3 ? 'success' : 'warning'),

            Stat::make(__('Active Pop-ups'), (string) $activePopups)
                ->description($activePopups > 0 ? __('Showing once per session') : __('Currently turned off'))
                ->descriptionIcon('heroicon-m-window')
                ->color($activePopups > 0 ? 'danger' : 'gray'),
        ];
    }
}
