<?php

namespace App\Services\Dto\Order;

use App\Enums\OrderStatus;
use App\Http\Requests\Order\IndexOrdersRequest;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Data;

class GetOrderListDto extends Data
{
    public function __construct(
        public ?OrderStatus $status,
        public ?int $customerId,
        public ?CarbonImmutable $dateFrom,
        public ?CarbonImmutable $dateTo,
        public int $perPage,
    ) {
    }

    public static function fromRequest(IndexOrdersRequest $request): self
    {
        return self::from([
            'status' => $request->getStatus() !== null ? OrderStatus::from($request->getStatus()) : null,
            'customerId' => $request->getCustomerId(),
            'dateFrom' => $request->getDateFrom() !== null ? CarbonImmutable::parse($request->getDateFrom()) : null,
            'dateTo' => $request->getDateTo() !== null ? CarbonImmutable::parse($request->getDateTo()) : null,
            'perPage' => $request->getPerPage(),
        ]);
    }
}
