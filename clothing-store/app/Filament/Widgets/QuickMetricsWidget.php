<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class QuickMetricsWidget extends BaseWidget
{
    protected static ?int $sort = 6;

    protected ?string $heading = 'Quick Metrics';

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $totalOrders = Order::count();
        $deliveredOrders = Order::where('status', OrderStatus::Delivered)->count();
        $totalRevenue = Order::where('payment_status', PaymentStatus::Paid)->sum('total');
        $avgOrderValue = $deliveredOrders > 0 ? $totalRevenue / $deliveredOrders : 0;
        $conversionRate = $totalOrders > 0 ? ($deliveredOrders / $totalOrders) * 100 : 0;
        $repeatCustomers = Customer::where('total_orders', '>', 1)->count();
        $repeatRate = Customer::count() > 0 ? ($repeatCustomers / Customer::count()) * 100 : 0;

        return [
            Stat::make('Conversion Rate', number_format($conversionRate, 1).'%')
                ->description('Delivered / Total Orders')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color($conversionRate >= 50 ? 'success' : ($conversionRate >= 25 ? 'warning' : 'danger'))
                ->url(route('filament.admin.resources.orders.index')),

            Stat::make('Avg Order Value', "\u{09F3} ".number_format($avgOrderValue / 100, 2))
                ->description('Revenue / Delivered Orders')
                ->descriptionIcon('heroicon-m-currency-bangladeshi')
                ->color('info')
                ->url(route('filament.admin.resources.orders.index')),

            Stat::make('Repeat Customers', "{$repeatRate}%")
                ->description("{$repeatCustomers} of ".Customer::count().' customers')
                ->descriptionIcon('heroicon-m-users')
                ->color($repeatRate >= 20 ? 'success' : 'warning')
                ->url(route('filament.admin.resources.customers.index')),

            Stat::make('Total Revenue', "\u{09F3} ".number_format($totalRevenue / 100, 2))
                ->description('All time collected payments')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success')
                ->url(route('filament.admin.resources.orders.index')),

            Stat::make('Active Products', Product::where('is_active', true)->count())
                ->description('Currently selling')
                ->descriptionIcon('heroicon-m-cube')
                ->color('info')
                ->url(route('filament.admin.resources.products.index')),

            Stat::make('Total Customers', Customer::count())
                ->description('Registered customers')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary')
                ->url(route('filament.admin.resources.customers.index')),
        ];
    }
}
