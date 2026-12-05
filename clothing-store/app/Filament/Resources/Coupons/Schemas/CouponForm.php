<?php

declare(strict_types=1);

namespace App\Filament\Resources\Coupons\Schemas;

use App\Enums\PaymentMethod;
use App\Models\Coupon;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class CouponForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Coupon Details'))
                    ->schema([
                        TextInput::make('code')
                            ->label(__('Coupon Code'))
                            ->required()
                            ->maxLength(50)
                            ->placeholder('SAVE10')
                            ->unique(Coupon::class, 'code', ignoreRecord: true)
                            ->dehydrateStateUsing(fn (?string $state): string => strtoupper(trim((string) $state)))
                            ->helperText(__('Customers enter this code at checkout (automatically uppercased).')),

                        TextInput::make('name')
                            ->label(__('Display Name'))
                            ->required()
                            ->maxLength(120)
                            ->placeholder(__('10% Welcome Discount')),

                        Textarea::make('description')
                            ->label(__('Description'))
                            ->rows(2)
                            ->maxLength(500)
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make(__('Discount Rules'))
                    ->schema([
                        Select::make('type')
                            ->label(__('Discount Type'))
                            ->options([
                                'percentage' => __('Percentage (%)'),
                                'fixed' => __('Fixed Amount (BDT)'),
                            ])
                            ->default('percentage')
                            ->required()
                            ->live(),

                        TextInput::make('value')
                            ->label(fn (Get $get): string => $get('type') === 'fixed' ? __('Discount Amount (৳)') : __('Discount Percentage (%)'))
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(fn (Get $get): int => $get('type') === 'percentage' ? 100 : 1000000)
                            ->prefix(fn (Get $get): ?string => $get('type') === 'fixed' ? '৳' : null)
                            ->suffix(fn (Get $get): ?string => $get('type') === 'percentage' ? '%' : null),

                        TextInput::make('min_order_amount')
                            ->label(__('Minimum Order Subtotal (৳)'))
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->prefix('৳')
                            ->helperText(__('0 for no minimum order requirement.')),

                        TextInput::make('max_discount')
                            ->label(__('Maximum Discount Cap (৳)'))
                            ->numeric()
                            ->minValue(1)
                            ->prefix('৳')
                            ->visible(fn (Get $get): bool => $get('type') === 'percentage')
                            ->helperText(__('Optional cap on percentage discounts.')),
                    ])->columns(2),

                Section::make(__('Usage Limits & Schedule'))
                    ->schema([
                        TextInput::make('usage_limit')
                            ->label(__('Total Usage Limit'))
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->helperText(__('Leave empty for unlimited total redemptions.')),

                        TextInput::make('per_user_limit')
                            ->label(__('Per-Customer Limit (by Phone)'))
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->helperText(__('Leave empty for unlimited uses per phone.')),

                        CheckboxList::make('allowed_payment_methods')
                            ->label(__('Allowed Payment Methods'))
                            ->options([
                                PaymentMethod::Cod->value => __('Cash on Delivery'),
                                PaymentMethod::BkashSendMoney->value => __('bKash Send Money'),
                            ])
                            ->columns(2)
                            ->helperText(__('Leave all unchecked to allow every payment method.'))
                            ->columnSpanFull(),

                        DateTimePicker::make('starts_at')
                            ->label(__('Starts At'))
                            ->native(false),

                        DateTimePicker::make('ends_at')
                            ->label(__('Expires At'))
                            ->native(false)
                            ->afterOrEqual('starts_at'),

                        Toggle::make('is_active')
                            ->label(__('Active'))
                            ->default(true)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    /**
     * Convert admin BDT inputs to internal minor units (paisa) before persisting.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function normalizeFormDataForStorage(array $data): array
    {
        $type = $data['type'] ?? 'percentage';
        $data['code'] = strtoupper(trim((string) ($data['code'] ?? '')));

        if ($type === 'fixed') {
            $data['value'] = (int) round((float) ($data['value'] ?? 0) * 100);
            $data['max_discount'] = null;
        } else {
            $data['value'] = max(1, min(100, (int) round((float) ($data['value'] ?? 0))));
            $data['max_discount'] = filled($data['max_discount'] ?? null)
                ? (int) round((float) $data['max_discount'] * 100)
                : null;
        }

        $data['min_order_amount'] = filled($data['min_order_amount'] ?? null)
            ? (int) round((float) $data['min_order_amount'] * 100)
            : 0;

        $data['allowed_payment_methods'] = ! empty($data['allowed_payment_methods'])
            ? array_values($data['allowed_payment_methods'])
            : null;

        return $data;
    }

    /**
     * Convert stored minor units (paisa) back to display BDT values for editing.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function formatRecordDataForForm(array $data): array
    {
        if (($data['type'] ?? 'percentage') === 'fixed' && isset($data['value'])) {
            $data['value'] = round((float) $data['value'] / 100, 2);
        }

        if (isset($data['min_order_amount'])) {
            $data['min_order_amount'] = round((float) $data['min_order_amount'] / 100, 2);
        }

        if (filled($data['max_discount'] ?? null)) {
            $data['max_discount'] = round((float) $data['max_discount'] / 100, 2);
        }

        return $data;
    }
}
