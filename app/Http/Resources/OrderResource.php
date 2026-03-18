<?php

namespace App\Http\Resources;

use App\Enums\OrderStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Order
 */
class OrderResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $status = $this->resource->status instanceof OrderStatus
            ? $this->resource->status->value
            : (string) $this->resource->status;

        return [
            'id' => $this->resource->id,
            'customer_id' => $this->resource->customer_id,
            'status' => $status,
            'total_amount' => $this->resource->total_amount,
            'confirmed_at' => $this->resource->confirmed_at?->toAtomString(),
            'shipped_at' => $this->resource->shipped_at?->toAtomString(),
            'created_at' => $this->resource->created_at?->toAtomString(),
            'updated_at' => $this->resource->updated_at?->toAtomString(),
            'customer' => new CustomerResource($this->whenLoaded('customer')),
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
