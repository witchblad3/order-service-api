<?php

namespace App\Services\Actions\Order;

use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Services\Dto\Order\GetOrderDetailsDto;

class GetOrderDetailsAction
{
    public function __construct(
        private readonly OrderRepositoryInterface $orderRepository,
    ) {
    }

    public function handle(GetOrderDetailsDto $dto): Order
    {
        return $this->orderRepository->findWithRelationsById($dto->orderId);
    }
}
