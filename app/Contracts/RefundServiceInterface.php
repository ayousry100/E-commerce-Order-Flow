<?php

namespace App\Contracts;

use App\Models\Order;

interface RefundServiceInterface
{
    public function refund(int $orderId): Order;
}
