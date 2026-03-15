<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Gateway;
use App\Models\Transaction;
use Laravel\Sanctum\Sanctum;
use Illuminate\Support\Facades\Http;

class RefundTest extends TestCase
{
    use RefreshDatabase;

    public function test_refund_is_successful()
    {
        Http::fake([
            'http://gateways:3001/login' => Http::response([
                "email" => "dev@betalent.tech",
                "token" => "FAKE_GATEWAY_TOKEN"
            ], 200),
            'http://gateways:3001/transactions/123456/charge_back' => Http::response([
                "success" => true
            ], 200),
        ]);

        $user = User::factory()->create(["role" => "FINANCE"]);
        Sanctum::actingAs($user);

        $gateway = Gateway::create([
            "name"      => "Gateway1",
            "base_url"  => "http://gateways:3001",
            "priority"  => 1,
            "is_active" => true
        ]);

        $client = \App\Models\Client::create([
            "name"  => "Gemenson",
            "email" => "gemenson@email.com"
        ]);

        $transaction = Transaction::create([
            "client_id"         => $client->id,
            "gateway_id"        => $gateway->id,
            "external_id"       => "123456",
            "amount"            => 100,
            "status"            => "approved",
            "card_last_numbers" => "6063"
        ]);

        $response = $this->postJson("/api/transactions/{$transaction->id}/refund");
        $response->assertStatus(200);

        $this->assertDatabaseHas('transactions', [
            "id"     => $transaction->id,
            "status" => "refunded"
        ]);
    }

    public function test_refund_fails_if_already_refunded()
    {
        $user = User::factory()->create(["role" => "FINANCE"]);
        Sanctum::actingAs($user);

        $gateway = Gateway::create([
            "name"      => "Gateway1",
            "base_url"  => "http://gateways:3001",
            "priority"  => 1,
            "is_active" => true
        ]);

        $client = \App\Models\Client::create([
            "name"  => "Gemenson",
            "email" => "gemenson@email.com"
        ]);

        $transaction = Transaction::create([
            "client_id"         => $client->id,
            "gateway_id"        => $gateway->id,
            "external_id"       => "123456",
            "amount"            => 100,
            "status"            => "refunded",
            "card_last_numbers" => "6063"
        ]);

        $response = $this->postJson("/api/transactions/{$transaction->id}/refund");
        $response->assertStatus(400);
    }
}
