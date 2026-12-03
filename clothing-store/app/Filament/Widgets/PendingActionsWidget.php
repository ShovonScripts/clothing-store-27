<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PendingActionsWidget extends BaseWidget
{
    protected static ?int $sort = 3;

    protected static ?string $heading = 'Pending Actions';

    protected static ?string $subheading = 'Orders requiring your attention';

    protected int|string|array $columnSpan = ['lg' => 2];

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Order::query()
                    ->where(function ($q) {
                        $q->where('status', OrderStatus::Pending)
                            ->where('payment_method', 'cod');
                    })
                    ->orWhere(function ($q) {
                        $q->where('status', OrderStatus::Pending)
                            ->where('payment_method', 'bkash_send_money')
                            ->where('payment_status', PaymentStatus::AwaitingVerification);
                    })
                    ->orWhere(function ($q) {
                        $q->where('status', OrderStatus::Delivered)
                            ->where('payment_method', 'cod')
                            ->where('payment_status', PaymentStatus::Unpaid);
                    })
                    ->orWhere(function ($q) {
                        $q->where('status', OrderStatus::Shipped)
                            ->where('payment_method', 'cod')
                            ->where('payment_status', PaymentStatus::Unpaid);
                    })
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('order_number')
                    ->label('Order #')
                    ->searchable()
                    ->weight('medium')
                    ->url(fn (Order $record): string => route('filament.admin.resources.orders.view', $record)),

                TextColumn::make('shipping_name')
                    ->label('Customer')
                    ->searchable(['shipping_name', 'shipping_phone'])
                    ->placeholder('Guest'),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (OrderStatus $state): string => $state->color())
                    ->formatStateUsing(fn (OrderStatus $state): string => $state->label()),

                TextColumn::make('payment_method')
                    ->label('Payment')
                    ->badge()
                    ->color(fn ($state): string => $state === 'cod' ? 'gray' : 'success')
                    ->formatStateUsing(fn ($state): string => ucfirst(str_replace('_', ' ', $state))),

                TextColumn::make('payment_status')
                    ->label('Pay Status')
                    ->badge()
                    ->color(fn ($state): string => match ($state) {
                        'awaiting_verification' => 'warning',
                        'unpaid' => 'gray',
                        'paid' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state): string => ucfirst(str_replace('_', ' ', $state))),

                TextColumn::make('total')
                    ->label('Total')
                    ->formatStateUsing(fn (int $state): string => "\u{09F3} ".number_format($state / 100, 2))
                    ->weight('bold'),

                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'asc')
            ->paginated(false)
            ->emptyStateHeading('All caught up!')
            ->emptyStateDescription('No orders requiring action at the moment.')
            ->emptyStateIcon('heroicon-o-check-circle')
            ->headerActions([
                Action::make('view_all_pending')
                    ->label('View All Pending')
                    ->url(route('filament.admin.resources.orders.index', [
                        'tableFilters' => ['status' => ['values' => [OrderStatus::Pending->value]]],
                    ]))
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('primary'),
            ]);
    }
}
