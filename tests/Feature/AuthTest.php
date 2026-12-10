<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_requires_login(): void
    {
        $this->get('/home')->assertRedirect('/login');
    }

    public function test_register_login_and_logout(): void
    {
        $this->get('/register')->assertOk();

        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect('/home');

        $this->assertAuthenticated();
        $this->get('/home')->assertOk()->assertSee('Test User');
        $this->get('/login')->assertRedirect('/home');

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        $this->get('/login')->assertOk();
        $this->post('/login', ['email' => 'test@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => 'test@example.com', 'password' => 'secret123'])->assertRedirect('/home');

        $user = User::firstWhere('email', 'test@example.com');
        $this->assertNotSame('secret123', $user->password);
    }

    public function test_password_reset_pages(): void
    {
        $this->get('/password/reset')->assertOk();
        $this->get('/password/reset/some-token?email=a@b.c')->assertOk()->assertSee('a@b.c');
    }
}
