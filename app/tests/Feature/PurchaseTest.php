<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Gateway;
use Laravel\Sanctum\Sanctum;
use Illuminate\Support\Facades\Http;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PurchaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_purchase_is_successful()
    {
        Http::fake([
            'http://gateways:3001/login' => Http::response([
                "email" => "dev@betalent.tech",
                "token" => "FAKE_GATEWAY_TOKEN"
            ], 200),
            'http://gateways:3001/transactions' => Http::response([
                "id"     => "123456",
                "status" => "approved"
            ], 200),
        ]);

        $user = User::factory()->create(["role" => "USER"]);
        Sanctum::actingAs($user);

        $product = Product::create([
            "name"   => "Produto Teste",
            "amount" => 100
        ]);

        Gateway::create([
            "name"      => "Gateway1",
            "base_url"  => "http://gateways:3001",
            "priority"  => 1,
            "is_active" => true
        ]);

        $response = $this->postJson('/api/purchase', [
            "client" => [
                "name"  => "Gemenson",
                "email" => "gemenson@email.com"
            ],
            "card" => [
                "number"      => "5569000000006063",
                "cvv"         => "100",
                "expiry_date" => "12/2030",
                "holder_name" => "Gemenson"
            ],
            "products" => [
                [
                    "product_id" => $product->id,
                    "quantity"   => 1
                ]
            ]
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('transactions', ["status" => "paid"]);
    }


    public function test_purchase_fails_when_product_does_not_exist()
    {
        Http::fake([
            '*' => Http::response([
                "status" => "approved"
            ], 200)
        ]);

        $user = User::factory()->create([
            "role" => "USER"
        ]);

        Sanctum::actingAs($user);

        Gateway::create([
            "name"      => "Gateway1",
            "base_url"  => "http://gateway1",
            "priority"  => 1,
            "is_active" => true
        ]);

        $response = $this->postJson('/api/purchase', [
            "client" => [
                "name"  => "Gemenson",
                "email" => "gemenson@email.com"
            ],
            "card" => [
                "number" => "5569000000006063",
                "cvv"    => "100"
            ],
            "products" => [
                [
                    "product_id" => 999,
                    "quantity" => 1
                ]
            ]
        ]);

        $response->assertStatus(422);
    }

    public function test_purchase_fails_when_no_gateway_is_active()
    {
        Http::fake([
            '*' => Http::response([
                "status" => "approved"
            ], 200)
        ]);

        $user = User::factory()->create([
            "role" => "USER"
        ]);

        Sanctum::actingAs($user);

        $product = Product::create([
            "name"   => "Produto Teste",
            "amount" => 100
        ]);

        Gateway::create([
            "name"      => "Gateway1",
            "base_url"  => "http://gateway1",
            "priority"  => 1,
            "is_active" => false
        ]);

        $response = $this->postJson('/api/purchase', [
            "client" => [
                "name"  => "Gemenson",
                "email" => "gemenson@email.com"
            ],
            "card" => [
                "number" => "5569000000006063",
                "cvv"    => "100"
            ],
            "products" => [
                [
                    "product_id" => $product->id,
                    "quantity" => 1
                ]
            ]
        ]);

        $response->assertStatus(400);
    }
}
