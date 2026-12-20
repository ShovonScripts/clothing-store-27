<?php

declare(strict_types=1);

namespace App\Filament\Resources\Banners\Pages;

use App\Filament\Resources\Banners\BannerResource;
use App\Filament\Resources\Banners\Widgets\BannerStatsWidget;
use App\Models\Banner;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListBanners extends ListRecords
{
    protected static string $resource = BannerResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            BannerStatsWidget::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label(__('New Banner')),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make(__('All'))
                ->badge(Banner::query()->count()),

            'homepage' => Tab::make(__('Homepage'))
                ->badge(Banner::query()->whereIn('placement', Banner::HOMEPAGE_PLACEMENTS)->count())
                ->badgeColor('info')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->whereIn('placement', Banner::HOMEPAGE_PLACEMENTS)),

            'popup' => Tab::make(__('Pop-up'))
                ->badge(Banner::query()->where('placement', 'popup')->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('placement', 'popup')),

            'promo' => Tab::make(__('Shop & Promo'))
                ->badge(Banner::query()->whereIn('placement', Banner::PROMO_PLACEMENTS)->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->whereIn('placement', Banner::PROMO_PLACEMENTS)),

            'other' => Tab::make(__('Other'))
                ->badge(Banner::query()->where('placement', 'other')->count())
                ->badgeColor('gray')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('placement', 'other')),

            'live' => Tab::make(__('Live Now'))
                ->badge(Banner::query()->active()->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->active()),
        ];
    }
}
