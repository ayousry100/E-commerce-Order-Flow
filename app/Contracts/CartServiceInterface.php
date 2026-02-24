<?php

namespace App\Contracts;

use App\Models\Product;
use Illuminate\Support\Collection;

interface CartServiceInterface
{
    public function getItems(string $sessionId): Collection;
    public function addItem(string $sessionId, Product $product, int $quantity): void;
    public function clear(string $sessionId): void;
    public function getTotal(string $sessionId): float;
}
