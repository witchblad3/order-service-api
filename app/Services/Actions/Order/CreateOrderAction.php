<?php

namespace App\Services\Actions\Order;

use App\Enums\OrderStatus;
use App\Exceptions\BusinessLogicException;
use App\Exceptions\InsufficientStockException;
use App\Models\Order;
use App\Repositories\Contracts\CustomerRepositoryInterface;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Services\Dto\Order\CreateOrderDto;
use App\Services\Dto\Order\CreateOrderItemDto;
use Illuminate\Support\Facades\DB;

class CreateOrderAction
{
    public function __construct(
        private readonly CustomerRepositoryInterface $customerRepository,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly OrderRepositoryInterface $orderRepository,
    ) {
    }

    public function handle(CreateOrderDto $dto): Order
    {
        return DB::transaction(function () use ($dto): Order {
            $this->customerRepository->findOrFail($dto->customerId);

            $productIds = [];

            foreach ($dto->items as $item) {
                /** @var CreateOrderItemDto $item */
                $productIds[] = $item->productId;
            }

            $products = $this->productRepository
                ->getForUpdateByIds($productIds)
                ->keyBy('id');

            $itemsAttributes = [];
            $totalInCents = 0;

            foreach ($dto->items as $item) {
                /** @var CreateOrderItemDto $item */
                $product = $products->get($item->productId);

                if ($product === null) {
                    throw new BusinessLogicException(
                        message: sprintf('Product #%d not found.', $item->productId),
                        statusCode: 422,
                        errors: ['items' => [sprintf('Product #%d not found.', $item->productId)]],
                    );
                }

                if ($product->stock_quantity < $item->quantity) {
                    throw new InsufficientStockException(
                        productId: $product->id,
                        productName: $product->name,
                        availableQuantity: $product->stock_quantity,
                        requestedQuantity: $item->quantity,
                    );
                }

                $unitPriceInCents = (int) round((float) $product->price * 100);
                $lineTotalInCents = $unitPriceInCents * $item->quantity;
                $totalInCents += $lineTotalInCents;

                $itemsAttributes[] = [
                    'product_id' => $product->id,
                    'quantity' => $item->quantity,
                    'unit_price' => number_format($unitPriceInCents / 100, 2, '.', ''),
                    'total_price' => number_format($lineTotalInCents / 100, 2, '.', ''),
                ];
            }

            $order = $this->orderRepository->create(
                orderAttributes: [
                    'customer_id' => $dto->customerId,
                    'status' => OrderStatus::NEW->value,
                    'total_amount' => number_format($totalInCents / 100, 2, '.', ''),
                ],
                itemsAttributes: $itemsAttributes,
            );

            foreach ($dto->items as $item) {
                /** @var CreateOrderItemDto $item */
                $product = $products->get($item->productId);

                $this->productRepository->decrementStock(
                    product: $product,
                    quantity: $item->quantity,
                );
            }

            return $order->fresh(['customer', 'items.product']);
        });
    }
}