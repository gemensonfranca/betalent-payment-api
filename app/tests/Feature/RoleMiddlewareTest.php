<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_access_user_management_routes()
    {
        $user = User::factory()->create([
            "role" => "USER"
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/users');

        $response->assertStatus(403);
    }

    public function test_admin_can_access_user_management_routes()
    {
        $admin = User::factory()->create([
            "role" => "ADMIN"
        ]);

        Sanctum::actingAs($admin);

        $response = $this->getJson('/api/users');

        $response->assertStatus(200);
    }
}
