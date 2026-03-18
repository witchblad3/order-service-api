<?php

namespace App\Services\Actions\Order;

use App\Enums\OrderStatus;
use App\Exceptions\InvalidOrderStatusTransitionException;
use App\Jobs\ExportOrderJob;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Services\Dto\Order\UpdateOrderStatusDto;

class UpdateOrderStatusAction
{
    public function __construct(
        private readonly OrderRepositoryInterface $orderRepository,
    ) {
    }

    public function handle(UpdateOrderStatusDto $dto): Order
    {
        $order = $this->orderRepository->findWithRelationsById($dto->orderId);
        $currentStatus = $order->status instanceof OrderStatus
            ? $order->status
            : OrderStatus::from((string) $order->status);

        if (! $currentStatus->canTransitionTo($dto->status)) {
            throw new InvalidOrderStatusTransitionException($currentStatus, $dto->status);
        }

        $updatedOrder = $this->orderRepository->updateStatus($order, $dto->status);

        if ($dto->status === OrderStatus::CONFIRMED) {
            ExportOrderJob::dispatch($updatedOrder->id);
        }

        return $updatedOrder;
    }
}
