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

class RecentOrders extends BaseWidget
{
    protected static ?int $sort = 4;

    protected static ?string $heading = 'Recent Orders';

    protected static ?string $subheading = 'Latest 5 customer orders';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(Order::query()->latest()->limit(5))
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
                    ->label(__('Date'))
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated(false)
            ->emptyStateHeading(__('No orders yet'))
            ->emptyStateDescription(__('New customer orders will appear here.'))
            ->emptyStateIcon('heroicon-o-shopping-bag')
            ->recordActions([
                Action::make('view')
                    ->label(__('View'))
                    ->icon('heroicon-o-eye')
                    ->url(fn (Order $record): string => route('filament.admin.resources.orders.view', $record)),
            ])
            ->headerActions([
                Action::make('view_all')
                    ->label(__('View All Orders'))
                    ->url(route('filament.admin.resources.orders.index'))
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('primary'),
            ]);
    }
}
