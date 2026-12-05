<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Coupon;

class CouponService
{
    public function validate(string $code, int $subtotal, int|string $paymentMethod, ?string $phone = null): array
    {
        $coupon = Coupon::where('code', strtoupper(trim($code)))
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->first();

        if (! $coupon) {
            return ['valid' => false, 'message' => 'Invalid or expired coupon code'];
        }

        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
            return ['valid' => false, 'message' => 'Coupon usage limit reached'];
        }

        if ($coupon->per_user_limit && $phone && $coupon->usages()->where('phone', $phone)->count() >= $coupon->per_user_limit) {
            return ['valid' => false, 'message' => 'Per-customer usage limit reached'];
        }

        if ($subtotal < $coupon->min_order_amount) {
            return ['valid' => false, 'message' => 'Minimum order amount not met'];
        }

        $method = match ($paymentMethod) {
            1, '1', 'cod' => \App\Enums\PaymentMethod::Cod->value,
            2, '2', 'bkash_send_money', 'bkash' => \App\Enums\PaymentMethod::BkashSendMoney->value,
            default => (string) $paymentMethod,
        };

        if ($coupon->allowed_payment_methods) {
            $allowed = array_map('strval', $coupon->allowed_payment_methods);
            if (! in_array($method, $allowed, true)) {
                return ['valid' => false, 'message' => 'Coupon not valid for selected payment method'];
            }
        }

        return [
            'valid' => true,
            'coupon' => $coupon,
            'discount' => $coupon->calculateDiscount($subtotal),
        ];
    }

    public function apply(Coupon $coupon): void
    {
        $coupon->increment('used_count');
    }
}
