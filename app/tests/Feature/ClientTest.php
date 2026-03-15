<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Client;
use App\Models\Transaction;
use App\Models\Gateway;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ClientTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_clients()
    {
        $admin = User::factory()->create([
            "role" => "ADMIN"
        ]);

        Sanctum::actingAs($admin);

        Client::factory()->count(3)->create();

        $response = $this->getJson('/api/clients');

        $response->assertStatus(200)
                ->assertJsonCount(3);
    }

    public function test_admin_can_view_client_details()
    {
        $admin = User::factory()->create([
            "role" => "ADMIN"
        ]);

        Sanctum::actingAs($admin);

        $client = Client::factory()->create();

        $response = $this->getJson("/api/clients/{$client->id}");

        $response->assertStatus(200)
                ->assertJson([
                    "id" => $client->id,
                    "email" => $client->email
                ]);
    }

    public function test_admin_can_view_client_transactions()
    {
        $admin = User::factory()->create([
            "role" => "ADMIN"
        ]);

        Sanctum::actingAs($admin);

        $client = Client::factory()->create();

        $gateway = Gateway::factory()->create();

        Transaction::factory()->count(2)->create([
            "client_id" => $client->id,
            "gateway_id" => $gateway->id
        ]);

        $response = $this->getJson("/api/clients/{$client->id}");

        $response->assertStatus(200);

        $this->assertCount(2, $response->json('transactions'));
    }

    public function test_user_cannot_list_clients()
    {
        $user = User::factory()->create([
            "role" => "USER"
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/clients');

        $response->assertStatus(403);
    }
}
