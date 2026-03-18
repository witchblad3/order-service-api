<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            'engine',
            'suspension',
            'brakes',
            'electronics',
            'filters',
        ];

        return [
            'name' => ucfirst($this->faker->words(3, true)),
            'sku' => strtoupper($this->faker->unique()->bothify('SKU-#####')),
            'price' => $this->faker->randomFloat(2, 100, 10000),
            'stock_quantity' => $this->faker->numberBetween(1, 100),
            'category' => $this->faker->randomElement($categories),
        ];
    }
}
