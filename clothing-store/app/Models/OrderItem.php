<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'variant_id',
        'combo_id',
        'offer_landing_page_id',
        'product_name',
        'product_slug',
        'variant_size',
        'variant_color',
        'variant_color_hex',
        'image',
        'price',
        'qty',
        'line_total',
        'bundle_price',
    ];

    protected $casts = [
        'combo_id' => 'integer',
        'offer_landing_page_id' => 'integer',
        'price' => 'integer',
        'qty' => 'integer',
        'line_total' => 'integer',
        'bundle_price' => 'integer',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    public function combo(): BelongsTo
    {
        return $this->belongsTo(Combo::class);
    }

    public function offerLandingPage(): BelongsTo
    {
        return $this->belongsTo(OfferLandingPage::class);
    }
}
