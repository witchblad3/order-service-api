<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['engine', 'suspension', 'brakes', 'electronics', 'filters'];

        foreach ($categories as $category) {
            Product::factory()
                ->count(10)
                ->state([
                    'category' => $category,
                ])
                ->create();
        }
    }
}
