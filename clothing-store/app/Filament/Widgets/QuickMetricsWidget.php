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

    protected ?string $heading = 'Store Performance';

    protected int|string|array $columnSpan = 'full';

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $totalOrders = Order::count();
        $deliveredOrders = Order::where('status', OrderStatus::Delivered)->count();
        $paidOrdersQuery = Order::where('payment_status', PaymentStatus::Paid);
        $paidCount = (clone $paidOrdersQuery)->count();
        $avgOrderValue = $paidCount > 0 ? (int) round((float) $paidOrdersQuery->avg('total')) : 0;
        $conversionRate = $totalOrders > 0 ? ($deliveredOrders / $totalOrders) * 100 : 0;

        $totalCustomers = Customer::count();
        $repeatCustomers = Customer::where('total_orders', '>', 1)->count();
        $repeatRate = $totalCustomers > 0 ? ($repeatCustomers / $totalCustomers) * 100 : 0;

        $awaitingBkashCount = Order::where('payment_status', PaymentStatus::AwaitingVerification)->count();
        $awaitingBkashAmount = (int) Order::where('payment_status', PaymentStatus::AwaitingVerification)->sum('total');
        $activeCatalogCount = Product::where('is_active', true)->count();

        return [
            Stat::make(__('Delivery Completion'), number_format($conversionRate, 1).'%')
                ->description(__(':delivered of :total orders delivered', ['delivered' => $deliveredOrders, 'total' => $totalOrders]))
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color($conversionRate >= 50 ? 'success' : ($conversionRate >= 25 ? 'warning' : 'gray'))
                ->url(route('filament.admin.resources.orders.index')),

            Stat::make(__('Avg Order Value'), "\u{09F3}".number_format($avgOrderValue / 100, 2))
                ->description(__('Across :count paid orders', ['count' => $paidCount]))
                ->descriptionIcon('heroicon-m-currency-bangladeshi')
                ->color('info')
                ->url(route('filament.admin.resources.orders.index')),

            Stat::make(__('Repeat Customer Rate'), number_format($repeatRate, 1).'%')
                ->description(__(':repeat of :total buyers | :products products', [
                    'repeat' => $repeatCustomers,
                    'total' => $totalCustomers,
                    'products' => $activeCatalogCount,
                ]))
                ->descriptionIcon('heroicon-m-arrow-path')
                ->color($repeatRate >= 20 ? 'success' : 'gray')
                ->url(route('filament.admin.resources.customers.index')),

            Stat::make(__('Awaiting bKash Verify'), number_format($awaitingBkashCount))
                ->description("\u{09F3}".number_format($awaitingBkashAmount / 100, 2).' '.__('pending review'))
                ->descriptionIcon('heroicon-m-device-phone-mobile')
                ->color($awaitingBkashCount > 0 ? 'warning' : 'success')
                ->url(route('filament.admin.resources.orders.index', [
                    'tableFilters' => ['payment_status' => ['value' => PaymentStatus::AwaitingVerification->value]],
                ])),
        ];
    }
}
