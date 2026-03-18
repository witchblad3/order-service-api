<?php

namespace App\Services\Dto\Order;

use Spatie\LaravelData\Data;

class GetOrderDetailsDto extends Data
{
    public function __construct(
        public int $orderId,
    ) {
    }

    public static function fromId(int $orderId): self
    {
        return self::from([
            'orderId' => $orderId,
        ]);
    }
}
