<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\PaymentStatus;
use App\Models\Order;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class RevenueChartWidget extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Revenue Trend (Last 30 Days)';

    protected ?string $description = 'Daily collected payments in BDT';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $days = 30;
        $startDate = now()->subDays($days - 1)->startOfDay();

        $revenueData = Order::query()
            ->where('created_at', '>=', $startDate)
            ->where('payment_status', PaymentStatus::Paid)
            ->selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $labels = [];
        $data = [];

        for ($i = 0; $i < $days; $i++) {
            $date = now()->subDays($days - 1 - $i)->format('Y-m-d');
            $labels[] = now()->subDays($days - 1 - $i)->format('M d');
            $data[] = round(((int) ($revenueData[$date]->total ?? 0)) / 100, 2);
        }

        return [
            'datasets' => [
                [
                    'label' => __('Revenue (BDT)'),
                    'data' => $data,
                    'borderColor' => '#d97706',
                    'backgroundColor' => 'rgba(217, 119, 6, 0.12)',
                    'borderWidth' => 2,
                    'pointRadius' => 2,
                    'pointHoverRadius' => 5,
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): RawJs
    {
        return RawJs::make(<<<'JS'
            {
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (value) => '৳' + Number(value).toLocaleString(),
                        },
                    },
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
            }
        JS);
    }
}
