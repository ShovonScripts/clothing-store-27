<?php

declare(strict_types=1);

namespace App\Livewire\Storefront;

use App\Models\Order;
use Livewire\Component;

class OrderSuccess extends Component
{
    public Order $order;

    public bool $showDetails = true;

    public function mount(Order $order): void
    {
        abort_unless((int) session('order_success_id') === (int) $order->getKey(), 404);

        $this->order = $order->load(['items', 'customer', 'shippingDistrict', 'shippingArea']);

        // Clear cart session
        session()->forget('cart');
    }

    public function render()
    {
        return view('livewire.storefront.order-success', [
            'order' => $this->order,
        ])->layout('layouts.app', [
            'title' => __('Order Confirmed').' - '.settings('store_name', config('store.name')),
        ]);
    }
}
