<?php

namespace App\Services\Dto\Order;

use Spatie\LaravelData\Data;

class CreateOrderItemDto extends Data
{
    public function __construct(
        public int $productId,
        public int $quantity,
    ) {
    }
}
