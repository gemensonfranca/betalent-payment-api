<?php

namespace Database\Factories;

use App\Models\Gateway;
use Illuminate\Database\Eloquent\Factories\Factory;

class GatewayFactory extends Factory
{
    protected $model = Gateway::class;

    public function definition()
    {
        return [
            "name"      => $this->faker->company(),
            "priority"  => 1,
            "is_active" => true
        ];
    }
}
