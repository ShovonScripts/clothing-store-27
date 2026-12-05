<?php

declare(strict_types=1);

namespace App\Data;

use Illuminate\Support\Collection;

readonly class ComboLineData
{
    public function __construct(
        public int $comboId,
        public int $quantity,
        public Collection $items = new Collection,
    ) {}

    public static function fromComboId(int $comboId, int $quantity): self
    {
        return new self(
            comboId: $comboId,
            quantity: $quantity,
        );
    }
}
