<?php

namespace App\Services\Dto\Product;

use App\Http\Requests\Product\IndexProductsRequest;
use Spatie\LaravelData\Data;

class GetProductListDto extends Data
{
    public function __construct(
        public ?string $category,
        public ?string $search,
        public int $perPage,
    ) {
    }

    public static function fromRequest(IndexProductsRequest $request): self
    {
        return self::from([
            'category' => $request->getCategory(),
            'search' => $request->getSearch(),
            'perPage' => $request->getPerPage(),
        ]);
    }
}
