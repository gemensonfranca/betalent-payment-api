<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_with_valid_credentials()
    {
        $user = User::factory()->create([
            "email"    => "test@example.com",
            "password" => Hash::make("password")
        ]);

        $response = $this->postJson('/api/login', [
            "email"    => "test@example.com",
            "password" => "password"
        ]);

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                "token"
            ]);
    }

    public function test_login_fails_with_invalid_credentials()
    {
        $user = User::factory()->create([
            "email"    => "test@example.com",
            "password" => Hash::make("password")
        ]);

        $response = $this->postJson('/api/login', [
            "email"    => "test@example.com",
            "password" => "wrongpassword"
        ]);

        $response->assertStatus(401);
    }
}
