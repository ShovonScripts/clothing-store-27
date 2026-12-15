<?php

declare(strict_types=1);

namespace App\Filament\Resources\Orders\Tables;

use App\Actions\ApproveOrderAction;
use App\Actions\CancelOrderAction;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Services\OrderInvoiceMailer;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\URL;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label(__('Order #'))
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->copyable()
                    ->copyMessage(__('Order number copied'))
                    ->limit(20),

                TextColumn::make('invoice_number')
                    ->label(__('Invoice #'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('—'),

                TextColumn::make('customer.name')
                    ->label(__('Customer'))
                    ->searchable(['customers.name', 'customers.phone'])
                    ->sortable()
                    ->limit(30)
                    ->placeholder('—'),

                TextColumn::make('shipping_phone')
                    ->label(__('Phone'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('—'),

                TextColumn::make('shipping_name')
                    ->label(__('Shipping To'))
                    ->limit(30)
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->colors([
                        'warning' => OrderStatus::Pending,
                        'info' => OrderStatus::Confirmed,
                        'primary' => OrderStatus::Processing,
                        'purple' => OrderStatus::Shipped,
                        'success' => OrderStatus::Delivered,
                        'danger' => OrderStatus::Cancelled,
                        'orange' => OrderStatus::Returned,
                        'gray' => OrderStatus::FailedDelivery,
                    ])
                    ->formatStateUsing(fn (OrderStatus $state) => $state->label())
                    ->sortable(),

                TextColumn::make('payment_method')
                    ->label(__('Payment'))
                    ->badge()
                    ->colors([
                        'gray' => PaymentMethod::Cod,
                        'purple' => PaymentMethod::BkashSendMoney,
                    ])
                    ->formatStateUsing(fn (PaymentMethod $state) => $state->label())
                    ->sortable(),

                TextColumn::make('payment_status')
                    ->label(__('Payment Status'))
                    ->badge()
                    ->colors([
                        'gray' => PaymentStatus::Unpaid,
                        'warning' => PaymentStatus::AwaitingVerification,
                        'success' => PaymentStatus::Paid,
                        'danger' => PaymentStatus::Rejected,
                        'gray' => PaymentStatus::Refunded,
                    ])
                    ->formatStateUsing(fn (PaymentStatus $state) => $state->label())
                    ->sortable(),

                TextColumn::make('total')
                    ->label(__('Total'))
                    ->formatStateUsing(fn (?int $state): string => '৳'.number_format(($state ?? 0) / 100, 2))
                    ->sortable()
                    ->alignEnd()
                    ->weight('medium'),

                TextColumn::make('created_at')
                    ->label(__('Ordered'))
                    ->dateTime('M d, Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('invoice_emailed_at')
                    ->label(__('Emailed'))
                    ->boolean()
                    ->state(fn (Order $record): bool => $record->invoice_emailed_at !== null)
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-minus-circle')
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label(__('Order Status'))
                    ->options(OrderStatus::class)
                    ->multiple()
                    ->preload(),

                SelectFilter::make('payment_method')
                    ->label(__('Payment Method'))
                    ->options(PaymentMethod::class)
                    ->multiple()
                    ->preload(),

                SelectFilter::make('payment_status')
                    ->label(__('Payment Status'))
                    ->options(PaymentStatus::class)
                    ->multiple()
                    ->preload(),

                Filter::make('created_at')
                    ->label(__('Date Range'))
                    ->form([
                        DatePicker::make('created_from')
                            ->label(__('From')),
                        DatePicker::make('created_until')
                            ->label(__('Until')),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['created_from'], fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
                            ->when($data['created_until'], fn ($q, $d) => $q->whereDate('created_at', '<=', $d));
                    }),
            ])
            ->recordActions([
                Action::make('view')
                    ->label(__('View'))
                    ->icon('heroicon-o-eye')
                    ->url(fn (Order $record): string => OrderResource::getUrl('view', ['record' => $record]))
                    ->color('primary'),

                Action::make('delete_cancelled')
                    ->label(__('Delete'))
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading(__('Delete Cancelled Order'))
                    ->modalDescription(__('This will permanently delete the cancelled order and cannot be undone.'))
                    ->visible(fn (Order $record): bool => $record->status === OrderStatus::Cancelled && (Filament::auth()->user()?->can('cancel_orders') ?? false))
                    ->action(function (Order $record): void {
                        $record->forceDelete();

                        Notification::make()
                            ->title(__('Cancelled order deleted'))
                            ->success()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('approve')
                        ->label(__('Approve Selected'))
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            foreach ($records as $record) {
                                if ($record->status === OrderStatus::Pending && $record->payment_method !== PaymentMethod::BkashSendMoney) {
                                    app(ApproveOrderAction::class)->execute($record, Filament::auth()->user());
                                }
                            }
                        })
                        ->deselectRecordsAfterCompletion(),

                    BulkAction::make('cancel')
                        ->label(__('Cancel Selected'))
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->form([
                            Textarea::make('reason')
                                ->label(__('Cancellation Reason'))
                                ->required()
                                ->rows(3),
                        ])
                        ->action(function (Collection $records, array $data) {
                            foreach ($records as $record) {
                                if ($record->status->canTransitionTo(OrderStatus::Cancelled)) {
                                    app(CancelOrderAction::class)->execute($record, Filament::auth()->user(), $data['reason']);
                                }
                            }
                        })
                        ->deselectRecordsAfterCompletion(),

                    BulkAction::make('delete_cancelled')
                        ->label(__('Delete Cancelled Selected'))
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading(__('Delete Cancelled Orders'))
                        ->modalDescription(__('Only cancelled orders will be permanently deleted. Active or completed orders will be skipped.'))
                        ->visible(fn (): bool => Filament::auth()->user()?->can('cancel_orders') ?? false)
                        ->action(function (Collection $records): void {
                            $deleted = 0;
                            $skipped = 0;

                            foreach ($records as $record) {
                                if ($record->status === OrderStatus::Cancelled) {
                                    $record->forceDelete();
                                    $deleted++;
                                } else {
                                    $skipped++;
                                }
                            }

                            Notification::make()
                                ->title(__('Cancelled Orders Deleted'))
                                ->body(__('Deleted: :deleted, Skipped (not cancelled): :skipped', [
                                    'deleted' => $deleted,
                                    'skipped' => $skipped,
                                ]))
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    BulkAction::make('download_invoices')
                        ->label(__('Download Invoices (PDF)'))
                        ->icon('heroicon-o-document-arrow-down')
                        ->action(function (Collection $records) {
                            $ids = $records->pluck('id')->implode(',');
                            $url = URL::signedRoute('orders.invoice.bulk-pdf', ['ids' => $ids]);

                            return redirect($url);
                        })
                        ->deselectRecordsAfterCompletion(),

                    BulkAction::make('email_invoices')
                        ->label(__('Email PDF Invoices'))
                        ->icon('heroicon-o-envelope')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $sent = 0;
                            $skipped = 0;
                            $failed = 0;
                            $mailer = app(OrderInvoiceMailer::class);
                            $user = Filament::auth()->user();

                            foreach ($records as $record) {
                                if (! $record->getInvoiceRecipientEmail()) {
                                    $skipped++;

                                    continue;
                                }

                                try {
                                    $mailer->send($record, trigger: 'manual', sentBy: $user);
                                    $sent++;
                                } catch (\Throwable) {
                                    $failed++;
                                }
                            }

                            Notification::make()
                                ->title(__('Bulk Invoice Email Complete'))
                                ->body(__('Sent: :sent, Skipped (no email): :skipped, Failed: :failed', [
                                    'sent' => $sent,
                                    'skipped' => $skipped,
                                    'failed' => $failed,
                                ]))
                                ->status($failed > 0 ? 'warning' : 'success')
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    BulkAction::make('export')
                        ->label(__('Export CSV'))
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(function (Collection $records) {
                            $ids = $records->pluck('id')->implode(',');
                            $url = URL::signedRoute('orders.export.csv', ['ids' => $ids]);

                            return redirect($url);
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }
}
