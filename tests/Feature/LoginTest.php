<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::create([
            'nama' => 'Admin Test',
            'email' => 'admin@test.com',
            'role' => '0',
            'status' => 1,
            'password' => Hash::make('Password123!'),
            'hp' => '081234567890',
        ]);

        $response = $this->post(route('backend.login'), [
            'email' => 'admin@test.com',
            'password' => 'Password123!',
        ]);

        $response->assertRedirect(route('backend.beranda'));
        $this->assertAuthenticatedAs($user);
    }
}
