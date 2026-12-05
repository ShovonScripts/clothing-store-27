<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Services\SettingsService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $lowStockThreshold = app(SettingsService::class)->lowStockThreshold();
        $totalOrders = Order::count();
        $todayOrders = Order::whereDate('created_at', today())->count();
        $pendingOrders = Order::where('status', OrderStatus::Pending)->count();
        $confirmedOrders = Order::whereIn('status', [OrderStatus::Confirmed, OrderStatus::Processing])->count();
        $collectedRevenue = (int) Order::where('payment_status', PaymentStatus::Paid)->sum('total');
        $lowStockProducts = Product::where('is_active', true)
            ->whereHas('variants', fn ($query) => $query
                ->where('is_active', true)
                ->where('stock', '<=', $lowStockThreshold))
            ->count();
        $totalCustomers = Customer::count();

        return [
            Stat::make(__('Total Orders'), number_format($totalOrders))
                ->description($todayOrders > 0 ? __(':count placed today', ['count' => $todayOrders]) : __('All time orders'))
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('primary')
                ->url(route('filament.admin.resources.orders.index')),

            Stat::make(__('Pending Orders'), number_format($pendingOrders))
                ->description(__('Awaiting confirmation'))
                ->descriptionIcon('heroicon-m-clock')
                ->color($pendingOrders > 0 ? 'warning' : 'success')
                ->url(route('filament.admin.resources.orders.index', [
                    'tableFilters' => ['status' => ['values' => [OrderStatus::Pending->value]]],
                ])),

            Stat::make(__('Confirmed & Processing'), number_format($confirmedOrders))
                ->description(__('Ready for fulfillment'))
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('info')
                ->url(route('filament.admin.resources.orders.index', [
                    'tableFilters' => ['status' => ['values' => [OrderStatus::Confirmed->value, OrderStatus::Processing->value]]],
                ])),

            Stat::make(__('Collected Revenue'), "\u{09F3}".number_format($collectedRevenue / 100, 2))
                ->description(__('Payments marked as paid'))
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success')
                ->url(route('filament.admin.resources.orders.index', [
                    'tableFilters' => ['payment_status' => ['value' => PaymentStatus::Paid->value]],
                ])),

            Stat::make(__('Low Stock Products'), number_format($lowStockProducts))
                ->description(__('At or below :count units', ['count' => $lowStockThreshold]))
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($lowStockProducts > 0 ? 'danger' : 'success')
                ->url(route('filament.admin.resources.products.index')),

            Stat::make(__('Total Customers'), number_format($totalCustomers))
                ->description(__('Registered buyers'))
                ->descriptionIcon('heroicon-m-users')
                ->color('primary')
                ->url(route('filament.admin.resources.customers.index')),
        ];
    }
}
