<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Gateway;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;

class GatewayTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_gateways()
    {
        $admin = User::factory()->create([
            "role" => "ADMIN"
        ]);

        Sanctum::actingAs($admin);

        Gateway::create([
            "name" => "Gateway1",
            "base_url" => "http://gateway1",
            "priority" => 1,
            "is_active" => true
        ]);

        Gateway::create([
            "name" => "Gateway2",
            "base_url" => "http://gateway2",
            "priority" => 2,
            "is_active" => true
        ]);

        $response = $this->getJson('/api/gateways');

        $response->assertStatus(200)
                ->assertJsonCount(2);
    }

    public function test_admin_can_activate_gateway()
    {
        $admin = User::factory()->create([
            "role" => "ADMIN"
        ]);

        Sanctum::actingAs($admin);

        $gateway = Gateway::create([
            "name" => "Gateway1",
            "base_url" => "http://gateway",
            "priority" => 1,
            "is_active" => false
        ]);

        $response = $this->patchJson("/api/gateways/{$gateway->id}/toggle");

        $response->assertStatus(200);

        $this->assertDatabaseHas('gateways', [
            "id" => $gateway->id,
            "is_active" => true
        ]);
    }

    public function test_admin_can_update_gateway_priority()
    {
        $admin = User::factory()->create([
            "role" => "ADMIN"
        ]);

        Sanctum::actingAs($admin);

        $gateway = Gateway::create([
            "name" => "Gateway1",
            "base_url" => "http://gateway",
            "priority" => 1,
            "is_active" => true
        ]);

        $response = $this->patchJson("/api/gateways/{$gateway->id}/priority", [
            "priority" => 5
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('gateways', [
            "id" => $gateway->id,
            "priority" => 5
        ]);
    }

    public function test_user_cannot_update_gateway()
    {
        $user = User::factory()->create([
            "role" => "USER"
        ]);

        Sanctum::actingAs($user);

        $gateway = Gateway::create([
            "name" => "Gateway1",
            "base_url" => "http://gateway",
            "priority" => 1,
            "is_active" => true
        ]);

        $response = $this->patchJson("/api/gateways/{$gateway->id}/priority", [
            "priority" => 5
        ]);

        $response->assertStatus(403);
    }
}
