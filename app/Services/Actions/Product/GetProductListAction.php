<?php

namespace App\Services\Actions\Product;

use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Services\Dto\Product\GetProductListDto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetProductListAction
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
    ) {
    }

    public function handle(GetProductListDto $dto): LengthAwarePaginator
    {
        return $this->productRepository->paginate($dto);
    }
}
