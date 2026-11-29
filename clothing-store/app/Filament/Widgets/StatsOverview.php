<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $confirmedOrders = Order::where('status', 'confirmed')->count();
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total');
        $totalProducts = Product::where('is_active', true)->count();
        $lowStockProducts = Product::where('is_active', true)->whereHas('variants', fn ($q) => $q->where('stock', '<=', 5))->count();
        $totalCustomers = User::whereHas('roles', fn ($q) => $q->where('name', 'customer'))->count();

        return [
            Stat::make('Total Orders', $totalOrders)
                ->description('All time orders')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('primary')
                ->chart([7, 3, 5, 8, 4, 6, 9])
                ->url(route('filament.admin.resources.orders.index')),

            Stat::make('Pending Orders', $pendingOrders)
                ->description('Awaiting confirmation')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->chart([2, 4, 3, 5, 1, 2, 3])
                ->url(route('filament.admin.resources.orders.index', ['tableFilters[status][value]' => 'pending'])),

            Stat::make('Confirmed Orders', $confirmedOrders)
                ->description('Ready to ship')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->chart([3, 5, 4, 6, 2, 4, 5])
                ->url(route('filament.admin.resources.orders.index', ['tableFilters[status][value]' => 'confirmed'])),

            Stat::make('Total Revenue', '৳' . number_format($totalRevenue, 0))
                ->description('All confirmed orders')
                ->descriptionIcon('heroicon-m-currency-bangladeshi')
                ->color('success')
                ->chart([15000, 23000, 18000, 32000, 25000, 28000, 35000]),

            Stat::make('Active Products', $totalProducts)
                ->description('Currently selling')
                ->descriptionIcon('heroicon-m-cube')
                ->color('info')
                ->chart([12, 15, 14, 18, 16, 17, 20])
                ->url(route('filament.admin.resources.products.index')),

            Stat::make('Low Stock Alert', $lowStockProducts)
                ->description('Products need restocking')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($lowStockProducts > 0 ? 'danger' : 'success')
                ->chart([2, 1, 3, 0, 1, 2, 1])
                ->url(route('filament.admin.resources.products.index', ['tableFilters[stock_status][value]' => 'low_stock'])),

            Stat::make('Total Customers', $totalCustomers)
                ->description('Registered users')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary')
                ->chart([5, 8, 7, 10, 9, 11, 12])
                ->url(route('filament.admin.resources.customers.index')),
        ];
    }
}