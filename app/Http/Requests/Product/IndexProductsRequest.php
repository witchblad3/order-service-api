<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class IndexProductsRequest extends FormRequest
{
    private const CATEGORY = 'category';
    private const SEARCH = 'search';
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
            self::CATEGORY => ['nullable', 'string', 'max:255'],
            self::SEARCH => ['nullable', 'string', 'max:255'],
            self::PER_PAGE => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function getCategory(): ?string
    {
        return $this->query(self::CATEGORY);
    }

    public function getSearch(): ?string
    {
        return $this->query(self::SEARCH);
    }

    public function getPerPage(): int
    {
        return (int) $this->query(self::PER_PAGE, 15);
    }
}
