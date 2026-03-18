<?php

namespace App\Jobs;

use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;

class ExportOrderJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly int $orderId,
    ) {
    }

    public function handle(OrderRepositoryInterface $orderRepository): void
    {
        $order = $orderRepository->findWithRelationsById($this->orderId);

        Http::post(config('order_export.url'), [
            'id' => $order->id,
            'status' => is_string($order->status) ? $order->status : $order->status->value,
            'total_amount' => $order->total_amount,
            'confirmed_at' => $order->confirmed_at?->toAtomString(),
            'customer' => [
                'id' => $order->customer->id,
                'name' => $order->customer->name,
                'email' => $order->customer->email,
                'phone' => $order->customer->phone,
            ],
            'items' => $order->items->map(static fn ($item): array => [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'total_price' => $item->total_price,
            ])->values()->all(),
        ])->throw();
    }
}
