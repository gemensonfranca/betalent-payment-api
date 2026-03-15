<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\Client;
use App\Models\Gateway;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition()
    {
        return [
            "client_id"         => Client::factory(),
            "gateway_id"        => Gateway::factory(),
            "amount"            => $this->faker->numberBetween(50, 500),
            "status"            => "approved",
            "card_last_numbers" => "6063"
        ];
    }
}
