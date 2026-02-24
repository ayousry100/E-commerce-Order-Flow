<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RefundTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_refund_order_successfully(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 10]);
        $order = Order::create(['status' => 'completed', 'total_amount' => 100]);
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'price' => 50,
            'quantity' => 2
        ]);

        $response = $this->postJson("/api/admin/orders/{$order->id}/refund");

        $response->assertStatus(200)
            ->assertJson(['status' => 'success']);

        $this->assertEquals('refunded', $order->fresh()->status);
        $this->assertEquals(12, $product->fresh()->stock_quantity); // 10 original + 2 restored
    }

    public function test_cannot_refund_already_refunded_order(): void
    {
        $order = Order::create(['status' => 'refunded', 'total_amount' => 100]);

        $response = $this->postJson("/api/admin/orders/{$order->id}/refund");

        $response->assertStatus(400)
            ->assertJson(['status' => 'error', 'message' => 'Order is already refunded']);
    }
}
