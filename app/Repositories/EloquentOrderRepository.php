<?php

namespace App\Repositories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Services\Dto\Order\GetOrderListDto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentOrderRepository implements OrderRepositoryInterface
{
    public function paginate(GetOrderListDto $dto): LengthAwarePaginator
    {
        return Order::query()
            ->with(['customer', 'items.product'])
            ->when(
                $dto->status !== null,
                fn ($query) => $query->byStatus($dto->status),
            )
            ->when(
                $dto->customerId !== null,
                fn ($query) => $query->byCustomer($dto->customerId),
            )
            ->betweenCreatedDates($dto->dateFrom, $dto->dateTo)
            ->latest('id')
            ->paginate($dto->perPage)
            ->withQueryString();
    }

    public function findWithRelationsById(int $orderId): Order
    {
        return Order::query()
            ->with(['customer', 'items.product'])
            ->findOrFail($orderId);
    }

    /**
     * @param array<string, mixed> $orderAttributes
     * @param array<int, array<string, mixed>> $itemsAttributes
     */
    public function create(array $orderAttributes, array $itemsAttributes): Order
    {
        $order = Order::query()->create($orderAttributes);

        $order->items()->createMany($itemsAttributes);

        return $order->load(['customer', 'items.product']);
    }

    public function updateStatus(Order $order, OrderStatus $status): Order
    {
        $attributes = [
            'status' => $status,
        ];

        if ($status === OrderStatus::CONFIRMED && $order->confirmed_at === null) {
            $attributes['confirmed_at'] = now();
        }

        if ($status === OrderStatus::SHIPPED && $order->shipped_at === null) {
            $attributes['shipped_at'] = now();
        }

        $order->fill($attributes);
        $order->save();

        return $order->fresh(['customer', 'items.product']);
    }
}
