<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\OrderItem
 */
class OrderItemResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'product_id' => $this->resource->product_id,
            'quantity' => $this->resource->quantity,
            'unit_price' => $this->resource->unit_price,
            'total_price' => $this->resource->total_price,
            'product' => $this->whenLoaded('product', fn (): array => [
                'id' => $this->resource->product->id,
                'name' => $this->resource->product->name,
                'sku' => $this->resource->product->sku,
                'category' => $this->resource->product->category,
            ]),
        ];
    }
}
