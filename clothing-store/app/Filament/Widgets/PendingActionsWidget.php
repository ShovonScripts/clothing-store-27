<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PendingActionsWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected static ?string $heading = 'Pending Actions';

    protected static ?string $subheading = 'Orders awaiting confirmation, verification, or COD settlement';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Order::query()
                    ->where(function ($outer): void {
                        $outer->where(function ($q): void {
                            $q->where('status', OrderStatus::Pending)
                                ->where('payment_method', PaymentMethod::Cod);
                        })->orWhere(function ($q): void {
                            $q->where('status', OrderStatus::Pending)
                                ->where('payment_method', PaymentMethod::BkashSendMoney)
                                ->where('payment_status', PaymentStatus::AwaitingVerification);
                        })->orWhere(function ($q): void {
                            $q->whereIn('status', [OrderStatus::Shipped, OrderStatus::Delivered])
                                ->where('payment_method', PaymentMethod::Cod)
                                ->where('payment_status', PaymentStatus::Unpaid);
                        });
                    })
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('order_number')
                    ->label(__('Order #'))
                    ->searchable()
                    ->weight('semibold')
                    ->color('primary')
                    ->url(fn (Order $record): string => route('filament.admin.resources.orders.view', $record)),

                TextColumn::make('shipping_name')
                    ->label(__('Customer'))
                    ->searchable(['shipping_name', 'shipping_phone'])
                    ->placeholder(__('Guest')),

                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->color(fn (OrderStatus $state): string => $state->color())
                    ->formatStateUsing(fn (OrderStatus $state): string => $state->label()),

                TextColumn::make('payment_method')
                    ->label(__('Payment'))
                    ->badge()
                    ->color(fn (PaymentMethod $state): string => $state === PaymentMethod::Cod ? 'gray' : 'purple')
                    ->formatStateUsing(fn (PaymentMethod $state): string => $state->label()),

                TextColumn::make('payment_status')
                    ->label(__('Pay Status'))
                    ->badge()
                    ->color(fn (PaymentStatus $state): string => match ($state) {
                        PaymentStatus::AwaitingVerification => 'warning',
                        PaymentStatus::Paid => 'success',
                        PaymentStatus::Rejected => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (PaymentStatus $state): string => $state->label()),

                TextColumn::make('total')
                    ->label(__('Total'))
                    ->formatStateUsing(fn (int $state): string => "\u{09F3}".number_format($state / 100, 2))
                    ->alignEnd()
                    ->weight('bold'),

                TextColumn::make('created_at')
                    ->label(__('Ordered'))
                    ->since()
                    ->tooltip(fn (Order $record): string => $record->created_at?->format('M d, Y H:i') ?? '')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'asc')
            ->paginated(false)
            ->emptyStateHeading(__('All caught up'))
            ->emptyStateDescription(__('No pending orders or payment verifications require attention right now.'))
            ->emptyStateIcon('heroicon-o-check-circle')
            ->recordActions([
                Action::make('review')
                    ->label(__('Review'))
                    ->icon('heroicon-o-eye')
                    ->url(fn (Order $record): string => route('filament.admin.resources.orders.view', $record)),
            ])
            ->headerActions([
                Action::make('view_pending')
                    ->label(__('Open Orders Queue'))
                    ->url(route('filament.admin.resources.orders.index'))
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('primary'),
            ]);
    }
}
