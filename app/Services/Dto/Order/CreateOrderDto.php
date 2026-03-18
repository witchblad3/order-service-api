<?php

namespace App\Services\Dto\Order;

use App\Http\Requests\Order\StoreOrderRequest;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

class CreateOrderDto extends Data
{
    public function __construct(
        public int $customerId,
        #[DataCollectionOf(CreateOrderItemDto::class)]
        public DataCollection $items,
    ) {
    }

    public static function fromRequest(StoreOrderRequest $request): self
    {
        return self::from([
            'customerId' => $request->getCustomerId(),
            'items' => array_map(
                static fn (array $item): array => [
                    'productId' => (int) $item['product_id'],
                    'quantity' => (int) $item['quantity'],
                ],
                $request->getItems(),
            ),
        ]);
    }
}
