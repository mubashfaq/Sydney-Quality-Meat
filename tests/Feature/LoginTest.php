<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LoginTest extends TestCase
{
    
    /** @test */
    public function user_can_login_with_valid_credentials()
    {
        // Create a test user
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        // Try logging in
        $response = $this->post(route('loginUser'), [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        // Assert user is authenticated
        $this->assertAuthenticatedAs($user);

        // Optional: check redirect or success status
        $response->assertStatus(302); // or use ->assertRedirect('/home') if applicable
    }

    /** @test */
    public function user_cannot_login_with_invalid_credentials()
    {
        // Create a test user
        User::factory()->create([
            'email' => 'test1@example.com',
            'password' => bcrypt('password123'),
        ]);

        // Try logging in with wrong password
        $response = $this->post(route('loginUser'), [
            'email' => 'test1@example.com',
            'password' => 'wrongpassword',
        ]);

        // Assert user is not authenticated
        $this->assertGuest();

        // Optional: check for error message or redirection
        $response->assertStatus(302); // or ->assertSessionHasErrors()
    }
}
