<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_add_item_to_cart(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 10]);

        $response = $this->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2
        ], ['X-Session-ID' => 'test-session']);

        $response->assertStatus(200)
            ->assertJson(['status' => 'success']);

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 2
        ]);
    }

    public function test_cannot_add_item_with_insufficient_stock(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 1]);

        $response = $this->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2
        ], ['X-Session-ID' => 'test-session']);

        $response->assertStatus(400)
            ->assertJson(['status' => 'error']);
    }

    public function test_can_view_cart(): void
    {
        $product = Product::factory()->create(['price' => 50, 'stock_quantity' => 10]);

        // Add to cart first
        $this->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2
        ], ['X-Session-ID' => 'test-session']);

        $response = $this->getJson('/api/cart', ['X-Session-ID' => 'test-session']);
        // $response->dump();

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'total' => 100
                ]
            ]);
    }
}
