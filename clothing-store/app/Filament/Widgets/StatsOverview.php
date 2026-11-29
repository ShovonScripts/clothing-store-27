<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\PaymentStatus;
use App\Enums\OrderStatus;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Services\SettingsService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 0;

    protected function getStats(): array
    {
        $lowStockThreshold = app(SettingsService::class)->lowStockThreshold();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $confirmedOrders = Order::where('status', 'confirmed')->count();
        $collectedRevenue = Order::where('payment_status', PaymentStatus::Paid->value)->sum('total');
        $activeProducts = Product::where('is_active', true)->count();
        $lowStockProducts = Product::where('is_active', true)
            ->whereHas('variants', fn ($query) => $query
                ->where('is_active', true)
                ->where('stock', '<=', $lowStockThreshold))
            ->count();

        return [
            Stat::make('Total Orders', $totalOrders)
                ->description('All time orders')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('primary')
                ->url(route('filament.admin.resources.orders.index')),

            Stat::make('Pending Orders', $pendingOrders)
                ->description('Awaiting confirmation')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->url(route('filament.admin.resources.orders.index', [
                    'tableFilters' => ['status' => ['values' => [OrderStatus::Pending->value]]],
                ])),

            Stat::make('Confirmed Orders', $confirmedOrders)
                ->description('Ready to ship')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->url(route('filament.admin.resources.orders.index', [
                    'tableFilters' => ['status' => ['values' => [OrderStatus::Confirmed->value]]],
                ])),

            Stat::make('Collected Revenue', "\u{09F3} " . number_format($collectedRevenue / 100, 2))
                ->description('Payments marked as collected')
                ->descriptionIcon('heroicon-m-currency-bangladeshi')
                ->color('success'),

            Stat::make('Active Products', $activeProducts)
                ->description('Currently selling')
                ->descriptionIcon('heroicon-m-cube')
                ->color('info')
                ->url(route('filament.admin.resources.products.index')),

            Stat::make('Low Stock Products', $lowStockProducts)
                ->description("Active products at or below {$lowStockThreshold} units")
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($lowStockProducts > 0 ? 'danger' : 'success')
                ->url(route('filament.admin.resources.products.index')),

            Stat::make('Total Customers', Customer::count())
                ->description('Registered customers')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary')
                ->url(route('filament.admin.resources.customers.index')),
        ];
    }
}
