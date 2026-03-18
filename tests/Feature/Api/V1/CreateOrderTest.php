<?php

namespace Tests\Feature\Api\V1;

use App\Enums\OrderStatus;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_order_reduces_stock_and_returns_correct_response(): void
    {
        $customer = Customer::factory()->create();

        $productA = Product::factory()->create([
            'price' => 100.00,
            'stock_quantity' => 10,
        ]);

        $productB = Product::factory()->create([
            'price' => 250.00,
            'stock_quantity' => 5,
        ]);

        $response = $this->postJson('/api/v1/orders', [
            'customer_id' => $customer->id,
            'items' => [
                [
                    'product_id' => $productA->id,
                    'quantity' => 2,
                ],
                [
                    'product_id' => $productB->id,
                    'quantity' => 1,
                ],
            ],
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.customer_id', $customer->id)
            ->assertJsonPath('data.status', OrderStatus::NEW->value)
            ->assertJsonPath('data.total_amount', '450.00')
            ->assertJsonCount(2, 'data.items');

        $this->assertDatabaseHas('orders', [
            'customer_id' => $customer->id,
            'status' => OrderStatus::NEW->value,
            'total_amount' => 450.00,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $productA->id,
            'stock_quantity' => 8,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $productB->id,
            'stock_quantity' => 4,
        ]);

        $this->assertDatabaseCount('order_items', 2);
    }
}
