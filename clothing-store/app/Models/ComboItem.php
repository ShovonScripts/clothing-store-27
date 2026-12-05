<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComboItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'combo_id',
        'product_id',
        'product_variant_id',
        'quantity',
        'sort_order',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'sort_order' => 'integer',
    ];

    public function combo(): BelongsTo
    {
        return $this->belongsTo(Combo::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function getEffectivePrice(): int
    {
        if ($this->product_variant_id && $this->variant) {
            return $this->variant->getEffectivePrice();
        }

        return $this->product?->price ?? 0;
    }

    public function getLineTotal(): int
    {
        return $this->getEffectivePrice() * $this->quantity;
    }

    public function getDisplayNameAttribute(): string
    {
        $productName = $this->product?->getDisplayNameAttribute() ?? 'Unknown Product';
        $variantLabel = $this->variant?->getVariantLabel() ?? '';

        return trim($productName.' '.$variantLabel);
    }

    public function getTotalStock(): int
    {
        if ($this->product_variant_id && $this->variant) {
            return $this->variant->stock;
        }

        // For products without variants, return the minimum stock across all active variants
        if ($this->product) {
            return $this->product->activeVariants()->sum('stock');
        }

        return 0;
    }

    public function isAvailable(int $requestedQuantity): bool
    {
        return $this->getTotalStock() >= $requestedQuantity;
    }
}
