<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentOrders extends BaseWidget
{
    protected static ?int $sort = 2;

    protected static ?string $heading = 'Recent Orders';

    protected static ?string $subheading = 'Latest 5 orders';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(Order::query()->latest()->limit(5))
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
                    ->color(fn (PaymentMethod $state): string => $state === PaymentMethod::Cod ? 'gray' : 'success')
                    ->formatStateUsing(fn (PaymentMethod $state): string => $state->label()),

                TextColumn::make('total')
                    ->label('Total')
                    ->formatStateUsing(fn (int $state): string => "\u{09F3} " . number_format($state / 100, 2))
                    ->weight('bold'),

                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated(false)
            ->emptyStateHeading('No orders yet')
            ->emptyStateDescription('New customer orders will appear here.')
            ->emptyStateIcon('heroicon-o-shopping-bag')
            ->headerActions([
                Action::make('view_all')
                    ->label('View All Orders')
                    ->url(route('filament.admin.resources.orders.index'))
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('primary'),
            ]);
    }
}
