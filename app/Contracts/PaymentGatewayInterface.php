<?php

namespace App\Contracts;

use App\Models\Order;

interface PaymentGatewayInterface
{
    public function initialize(Order $order): string;

    public function verify(string $reference): array;
}