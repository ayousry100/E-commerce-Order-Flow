<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_checkout_successfully(): void
    {
        $product = Product::factory()->create(['price' => 100, 'stock_quantity' => 5]);

        // Add to cart
        $this->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2
        ], ['X-Session-ID' => 'checkout-session']);

        $response = $this->postJson('/api/checkout', [], ['X-Session-ID' => 'checkout-session']);

        if ($response->status() !== 201) {
            // dd($response->json());
        }

        $response->assertStatus(201)
            ->assertJson(['status' => 'success']);

        $this->assertDatabaseHas('orders', [
            'status' => 'completed',
            'total_amount' => 200
        ]);

        $this->assertEquals(3, $product->fresh()->stock_quantity);
        $this->assertDatabaseMissing('cart_items', ['product_id' => $product->id]);
    }

    public function test_checkout_fails_if_cart_empty(): void
    {
        $response = $this->postJson('/api/checkout', [], ['X-Session-ID' => 'empty-session']);

        $response->assertStatus(400)
            ->assertJson(['status' => 'error', 'message' => 'Cart is empty']);
    }

    public function test_checkout_fails_if_stock_becomes_insufficient(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 2]);

        // Add to cart
        $this->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2
        ], ['X-Session-ID' => 'fail-session']);

        // Manually reduce stock behind the scenes (simulating race condition or admin change)
        $product->update(['stock_quantity' => 1]);

        $response = $this->postJson('/api/checkout', [], ['X-Session-ID' => 'fail-session']);

        $response->assertStatus(400)
            ->assertJson(['status' => 'error']);
    }
}
