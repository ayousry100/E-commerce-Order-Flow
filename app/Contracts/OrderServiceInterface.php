<?php

namespace App\Contracts;

use App\Models\Order;

interface OrderServiceInterface
{
    public function checkout(string $sessionId): Order;
}
