<?php

declare(strict_types=1);

namespace App\Data;

readonly class CartLineData
{
    public function __construct(
        public int $variantId,
        public int $qty,
        public ?int $comboId = null,
        public ?int $offerLandingPageId = null,
        public int $comboQty = 1,
    ) {}

    public static function forVariant(int $variantId, int $qty, ?int $offerLandingPageId = null): self
    {
        return new self(
            variantId: $variantId,
            qty: $qty,
            offerLandingPageId: $offerLandingPageId,
        );
    }

    public static function forCombo(int $comboId, int $qty, ?int $offerLandingPageId = null, int $variantId = 0, int $comboQty = 1): self
    {
        return new self(
            variantId: $variantId,
            qty: $qty,
            comboId: $comboId,
            offerLandingPageId: $offerLandingPageId,
            comboQty: $comboQty,
        );
    }

    public function isCombo(): bool
    {
        return $this->comboId !== null && $this->comboId > 0;
    }
}
