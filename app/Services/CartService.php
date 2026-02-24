<?php

namespace App\Services;

use App\Contracts\CartServiceInterface;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Collection;

class CartService implements CartServiceInterface
{
    public function getItems(string $sessionId): Collection
    {
        return CartItem::with('product')
            ->where('session_id', $sessionId)
            ->get();
    }

    public function addItem(string $sessionId, Product $product, int $quantity): void
    {
        if ($product->stock_quantity < $quantity) {
            throw new \Exception("Not enough stock for {$product->name}");
        }

        $cartItem = CartItem::where('session_id', $sessionId)
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $quantity);
        } else {
            CartItem::create([
                'session_id' => $sessionId,
                'product_id' => $product->id,
                'quantity' => $quantity
            ]);
        }
    }

    public function clear(string $sessionId): void
    {
        CartItem::where('session_id', $sessionId)->delete();
    }

    public function getTotal(string $sessionId): float
    {
        return $this->getItems($sessionId)->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });
    }
}
