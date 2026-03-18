<?php

namespace App\Repositories\Contracts;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\Dto\Order\GetOrderListDto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrderRepositoryInterface
{
    public function paginate(GetOrderListDto $dto): LengthAwarePaginator;

    public function findWithRelationsById(int $orderId): Order;

    /**
     * @param array<string, mixed> $orderAttributes
     * @param array<int, array<string, mixed>> $itemsAttributes
     */
    public function create(array $orderAttributes, array $itemsAttributes): Order;

    public function updateStatus(Order $order, OrderStatus $status): Order;
}
