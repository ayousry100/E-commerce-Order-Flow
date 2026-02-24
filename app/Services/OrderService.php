<?php

namespace App\Services;

use App\Contracts\OrderServiceInterface;
use App\Contracts\CartServiceInterface;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderService implements OrderServiceInterface
{
    protected $cartService;

    public function __construct(CartServiceInterface $cartService)
    {
        $this->cartService = $cartService;
    }

    public function checkout(string $sessionId): Order
    {
        $cartItems = $this->cartService->getItems($sessionId);

        if ($cartItems->isEmpty()) {
            throw new \Exception("Cart is empty");
        }

        return DB::transaction(function () use ($cartItems, $sessionId) {
            $totalAmount = 0;

            // Initial validation and total calculation
            foreach ($cartItems as $item) {
                // Lock the product for update to prevent race conditions (simple concurrency handling)
                $product = Product::lockForUpdate()->find($item->product_id);

                if ($product->stock_quantity < $item->quantity) {
                    throw new \Exception("Product {$product->name} is out of stock");
                }

                $totalAmount += $product->price * $item->quantity;
            }

            $order = Order::create([
                'status' => 'pending',
                'total_amount' => $totalAmount
            ]);

            foreach ($cartItems as $item) {
                $product = Product::find($item->product_id);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'price' => $product->price,
                    'quantity' => $item->quantity
                ]);

                // Reduce stock
                $product->decrement('stock_quantity', $item->quantity);
            }

            $order->update(['status' => 'completed']);

            $this->cartService->clear($sessionId);

            return $order;
        });
    }
}
