<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    private const CUSTOMER_ID = 'customer_id';
    private const ITEMS = 'items';

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            self::CUSTOMER_ID => ['required', 'integer', 'exists:customers,id'],
            self::ITEMS => ['required', 'array', 'min:1'],
            self::ITEMS . '.*.product_id' => ['required', 'integer', 'exists:products,id', 'distinct'],
            self::ITEMS . '.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function getCustomerId(): int
    {
        return (int) $this->input(self::CUSTOMER_ID);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getItems(): array
    {
        return $this->input(self::ITEMS, []);
    }
}
