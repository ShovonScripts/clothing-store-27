<?php

declare(strict_types=1);

namespace App\Data;

readonly class CartLineData
{
    public function __construct(
        public int $variantId,
        public int $qty,
        public ?int $comboId = null,
    ) {}

    public static function forVariant(int $variantId, int $qty): self
    {
        return new self(variantId: $variantId, qty: $qty);
    }

    public static function forCombo(int $comboId, int $qty): self
    {
        return new self(variantId: 0, qty: $qty, comboId: $comboId);
    }

    public function isCombo(): bool
    {
        return $this->comboId !== null && $this->comboId > 0;
    }
}
