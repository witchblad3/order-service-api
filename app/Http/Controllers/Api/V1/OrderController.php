<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\IndexOrdersRequest;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Requests\Order\UpdateOrderStatusRequest;
use App\Http\Resources\OrderResource;
use App\Services\Actions\Order\CreateOrderAction;
use App\Services\Actions\Order\GetOrderDetailsAction;
use App\Services\Actions\Order\GetOrderListAction;
use App\Services\Actions\Order\UpdateOrderStatusAction;
use App\Services\Dto\Order\CreateOrderDto;
use App\Services\Dto\Order\GetOrderDetailsDto;
use App\Services\Dto\Order\GetOrderListDto;
use App\Services\Dto\Order\UpdateOrderStatusDto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrderController extends Controller
{
    public function index(
        IndexOrdersRequest $request,
        GetOrderListAction $action,
    ): AnonymousResourceCollection {
        $dto = GetOrderListDto::fromRequest($request);
        $orders = $action->handle($dto);

        return OrderResource::collection($orders);
    }

    public function store(
        StoreOrderRequest $request,
        CreateOrderAction $action,
    ): JsonResponse {
        $dto = CreateOrderDto::fromRequest($request);
        $order = $action->handle($dto);

        return (new OrderResource($order))
            ->response()
            ->setStatusCode(201);
    }

    public function show(
        int $id,
        GetOrderDetailsAction $action,
    ): OrderResource {
        $dto = GetOrderDetailsDto::fromId($id);

        return new OrderResource($action->handle($dto));
    }

    public function updateStatus(
        UpdateOrderStatusRequest $request,
        int $id,
        UpdateOrderStatusAction $action,
    ): OrderResource {
        $dto = UpdateOrderStatusDto::fromRequest($request, $id);

        return new OrderResource($action->handle($dto));
    }
}
