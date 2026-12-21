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
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Contoh No. 1, Bandung',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertDatabaseHas('users', [
            'username' => 'testuser',
            'role' => User::ROLE_BUYER,
        ]);
    }

    public function test_registration_always_assigns_the_buyer_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Calon Admin',
            'username' => 'calonadmin',
            'email' => 'calonadmin@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Contoh No. 1, Bandung',
            'role' => User::ROLE_SUPERADMIN,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'username' => 'calonadmin',
            'role' => User::ROLE_BUYER,
        ]);
    }

    public function test_username_must_be_unique_when_registering(): void
    {
        User::factory()->create(['username' => 'testuser']);

        $response = $this->from('/register')->post('/register', [
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Contoh No. 1, Bandung',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_registration_accepts_email_with_191_characters(): void
    {
        $email = str_repeat('a', 57)
            .'@'
            .str_repeat('b', 60)
            .'.'
            .str_repeat('c', 60)
            .'.example.com';

        $this->assertSame(191, strlen($email));

        $response = $this->post('/register', [
            'name' => 'Test User',
            'username' => 'emailboundary',
            'email' => $email,
            'phone' => '081234567890',
            'address' => 'Bandung',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));

        $this->assertDatabaseHas('users', [
            'email' => $email,
        ]);
    }

    public function test_registration_rejects_email_longer_than_191_characters(): void
    {
        $email = str_repeat('a', 58)
            .'@'
            .str_repeat('b', 60)
            .'.'
            .str_repeat('c', 60)
            .'.example.com';

        $this->assertSame(192, strlen($email));

        $response = $this->from('/register')
            ->post('/register', [
                'name' => 'Test User',
                'username' => 'emailtoolong',
                'email' => $email,
                'phone' => '081234567890',
                'address' => 'Bandung',
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('users', [
            'email' => $email,
        ]);
    }
}
