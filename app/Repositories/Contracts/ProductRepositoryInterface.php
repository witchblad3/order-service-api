<?php

namespace App\Repositories\Contracts;

use App\Models\Product;
use App\Services\Dto\Product\GetProductListDto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ProductRepositoryInterface
{
    public function paginate(GetProductListDto $dto): LengthAwarePaginator;

    /**
     * @param array<int, int> $productIds
     * @return Collection<int, Product>
     */
    public function getForUpdateByIds(array $productIds): Collection;

    public function decrementStock(Product $product, int $quantity): void;
}
