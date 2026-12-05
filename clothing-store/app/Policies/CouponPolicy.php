<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Coupon;
use App\Models\User;

class CouponPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view_coupons') || $user->can('manage_coupons');
    }

    public function view(User $user, Coupon $coupon): bool
    {
        return $user->can('view_coupons') || $user->can('manage_coupons');
    }

    public function create(User $user): bool
    {
        return $user->can('manage_coupons');
    }

    public function update(User $user, Coupon $coupon): bool
    {
        return $user->can('manage_coupons');
    }

    public function delete(User $user, Coupon $coupon): bool
    {
        return $user->can('manage_coupons');
    }
}
