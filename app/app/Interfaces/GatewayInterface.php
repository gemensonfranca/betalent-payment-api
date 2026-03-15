<?php

namespace App\Interfaces;

interface GatewayInterface
{
    public function charge(array $data): array;

    public function refund(string $transactionId): array;
}