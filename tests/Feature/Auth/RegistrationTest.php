<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_is_disabled(): void
    {
        $response = $this->get('/register');

        $response->assertNotFound();
    }

    public function test_new_users_cannot_register_via_web(): void
    {
        $response = $this->post('/register', [
            'name' => 'Tentativa de Usuário',
            'email' => 'tentativa@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertNotFound();
        $this->assertGuest();
        $this->assertDatabaseMissing('users', [
            'email' => 'tentativa@example.com',
        ]);
    }

    public function test_public_navbar_does_not_contain_area_administrativa_button(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertDontSee('Área administrativa')
            ->assertDontSee('route(\'dashboard\')');
    }

    public function test_login_screen_does_not_contain_registration_link(): void
    {
        $response = $this->get('/login');

        $response->assertOk()
            ->assertDontSee('Cadastre-se');
    }
}
