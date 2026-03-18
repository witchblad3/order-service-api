<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Services\Dto\Product\GetProductListDto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function paginate(GetProductListDto $dto): LengthAwarePaginator
    {
        return Product::query()
            ->when(
                $dto->category !== null,
                fn ($query) => $query->forCategory($dto->category),
            )
            ->when(
                $dto->search !== null,
                fn ($query) => $query->search($dto->search),
            )
            ->orderBy('id')
            ->paginate($dto->perPage)
            ->withQueryString();
    }

    /**
     * @param array<int, int> $productIds
     * @return Collection<int, Product>
     */
    public function getForUpdateByIds(array $productIds): Collection
    {
        return Product::query()
            ->whereIn('id', $productIds)
            ->lockForUpdate()
            ->get()
            ->keyBy('id');
    }

    public function decrementStock(Product $product, int $quantity): void
    {
        $product->decrement('stock_quantity', $quantity);
    }
}
