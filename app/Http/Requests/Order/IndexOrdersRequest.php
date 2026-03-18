<?php

namespace App\Http\Requests\Order;

use App\Enums\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class IndexOrdersRequest extends FormRequest
{
    private const STATUS = 'status';
    private const CUSTOMER_ID = 'customer_id';
    private const DATE_FROM = 'date_from';
    private const DATE_TO = 'date_to';
    private const PER_PAGE = 'per_page';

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
            self::STATUS => ['nullable', new Enum(OrderStatus::class)],
            self::CUSTOMER_ID => ['nullable', 'integer', 'exists:customers,id'],
            self::DATE_FROM => ['nullable', 'date'],
            self::DATE_TO => ['nullable', 'date', 'after_or_equal:' . self::DATE_FROM],
            self::PER_PAGE => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function getStatus(): ?string
    {
        return $this->query(self::STATUS);
    }

    public function getCustomerId(): ?int
    {
        $value = $this->query(self::CUSTOMER_ID);

        return $value !== null ? (int) $value : null;
    }

    public function getDateFrom(): ?string
    {
        return $this->query(self::DATE_FROM);
    }

    public function getDateTo(): ?string
    {
        return $this->query(self::DATE_TO);
    }

    public function getPerPage(): int
    {
        return (int) $this->query(self::PER_PAGE, 15);
    }
}
