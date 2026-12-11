<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('assetsAdmin/css/style.css');
        $response->assertSee('name="name"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('name="password_confirmation"', false);
        $response->assertSee(route('login'));
        $response->assertSee(route('home'));
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('home'));
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'role' => 'user',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Test User');
    }

    public function test_registration_validation_preserves_name_and_email_when_email_is_taken(): void
    {
        User::factory()->create([
            'email' => 'taken@example.com',
        ]);

        $response = $this->post('/register', [
            'name' => 'New Member',
            'email' => 'taken@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors('email');

        $this->get('/register')
            ->assertSee('value="New Member"', false)
            ->assertSee('value="taken@example.com"', false);
    }

    public function test_registration_rejects_a_short_password(): void
    {
        $response = $this->post('/register', [
            'name' => 'New Member',
            'email' => 'new@example.com',
            'password' => 'short',
            'password_confirmation' => 'short',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_registration_rejects_a_password_confirmation_mismatch(): void
    {
        $response = $this->post('/register', [
            'name' => 'New Member',
            'email' => 'new@example.com',
            'password' => 'password',
            'password_confirmation' => 'different',
        ]);

        $response->assertSessionHasErrors('password');
    }
}
