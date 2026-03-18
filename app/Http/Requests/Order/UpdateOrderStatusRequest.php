<?php

namespace App\Http\Requests\Order;

use App\Enums\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateOrderStatusRequest extends FormRequest
{
    private const STATUS = 'status';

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
            self::STATUS => ['required', new Enum(OrderStatus::class)],
        ];
    }

    public function getStatus(): string
    {
        return (string) $this->input(self::STATUS);
    }
}
