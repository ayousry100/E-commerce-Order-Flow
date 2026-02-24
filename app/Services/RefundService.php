<?php

namespace App\Services;

use App\Contracts\RefundServiceInterface;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class RefundService implements RefundServiceInterface
{
    public function refund(int $orderId): Order
    {
        return DB::transaction(function () use ($orderId) {
            $order = Order::with('items.product')->lockForUpdate()->findOrFail($orderId);

            if ($order->status === 'refunded') {
                throw new \Exception("Order is already refunded");
            }

            if ($order->status !== 'completed') {
                throw new \Exception("Only completed orders can be refunded");
            }

            foreach ($order->items as $item) {
                $product = $item->product;
                $product->increment('stock_quantity', $item->quantity);
            }

            $order->update(['status' => 'refunded']);

            return $order;
        });
    }
}
