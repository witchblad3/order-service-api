<?php

namespace App\Services\Actions\Order;

use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Services\Dto\Order\GetOrderListDto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetOrderListAction
{
    public function __construct(
        private readonly OrderRepositoryInterface $orderRepository,
    ) {
    }

    public function handle(GetOrderListDto $dto): LengthAwarePaginator
    {
        return $this->orderRepository->paginate($dto);
    }
}
