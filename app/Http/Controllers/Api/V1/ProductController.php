<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\IndexProductsRequest;
use App\Http\Resources\ProductResource;
use App\Services\Actions\Product\GetProductListAction;
use App\Services\Dto\Product\GetProductListDto;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function index(
        IndexProductsRequest $request,
        GetProductListAction $action,
    ): AnonymousResourceCollection {
        $dto = GetProductListDto::fromRequest($request);
        $products = $action->handle($dto);

        return ProductResource::collection($products);
    }
}
