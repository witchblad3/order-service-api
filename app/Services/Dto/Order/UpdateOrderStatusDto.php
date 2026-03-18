<?php

namespace App\Services\Dto\Order;

use App\Enums\OrderStatus;
use App\Http\Requests\Order\UpdateOrderStatusRequest;
use Spatie\LaravelData\Data;

class UpdateOrderStatusDto extends Data
{
    public function __construct(
        public int $orderId,
        public OrderStatus $status,
    ) {
    }

    public static function fromRequest(UpdateOrderStatusRequest $request, int $orderId): self
    {
        return self::from([
            'orderId' => $orderId,
            'status' => OrderStatus::from($request->getStatus()),
        ]);
    }
}
