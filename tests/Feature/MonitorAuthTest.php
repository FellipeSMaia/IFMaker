<?php

namespace Tests\Feature;

use App\Models\Monitor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class MonitorAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_monitor_can_authenticate_with_the_monitor_guard(): void
    {
        $monitor = Monitor::create([
            'nome' => 'Maria Monitor',
            'matricula' => 'MON-001',
            'email' => 'monitor@example.com',
            'senha' => 'password123',
            'status' => true,
        ]);

        $this->assertTrue(
            Auth::guard('monitor')->attempt([
                'email' => $monitor->email,
                'password' => 'password123',
            ])
        );
    }

    public function test_a_monitor_can_login_and_access_the_monitor_dashboard(): void
    {
        Monitor::create([
            'nome' => 'Maria Monitor',
            'matricula' => 'MON-002',
            'email' => 'monitor2@example.com',
            'email_verified_at' => now(),
            'senha' => 'password123',
            'status' => true,
        ]);

        $this->post('/login', [
            'email' => 'monitor2@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->get('/dashboard')->assertOk();
    }

    public function test_a_monitor_login_with_remember_me_persists_a_remember_token(): void
    {
        $monitor = Monitor::create([
            'nome' => 'Maria Monitor Remember',
            'matricula' => 'MON-REMEMBER',
            'email' => 'monitor-remember@example.com',
            'email_verified_at' => now(),
            'senha' => 'password123',
            'status' => true,
        ]);

        $this->post('/login', [
            'email' => $monitor->email,
            'password' => 'password123',
            'remember' => '1',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->assertDatabaseHas('monitores', [
            'id' => $monitor->id,
        ]);

        $this->assertNotNull(
            Monitor::query()->findOrFail($monitor->id)->getRememberToken()
        );
    }

    public function test_a_monitor_can_access_shared_dashboard_and_inventory_routes(): void
    {
        $monitor = Monitor::create([
            'nome' => 'Maria Monitor',
            'matricula' => 'MON-003',
            'email' => 'monitor3@example.com',
            'email_verified_at' => now(),
            'senha' => 'password123',
            'status' => true,
        ]);

        $this->actingAs($monitor, 'monitor')
            ->get('/dashboard')
            ->assertOk();

        $this->actingAs($monitor, 'monitor')
            ->get('/inventario')
            ->assertOk();
    }

    public function test_admin_login_does_not_keep_a_previous_monitor_session(): void
    {
        $admin = User::factory()->create([
            'email' => 'shared@example.com',
            'email_verified_at' => now(),
        ]);

        Monitor::create([
            'nome' => 'Monitor com e-mail compartilhado',
            'matricula' => 'MON-004',
            'email' => $admin->email,
            'email_verified_at' => now(),
            'senha' => 'monitor-password',
            'status' => true,
        ]);

        $this->actingAs(Monitor::where('email', $admin->email)->firstOrFail(), 'monitor');

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->get('/dashboard')->assertOk();
    }

    public function test_admin_user_can_access_monitor_manager_route(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin, 'web')
            ->get('/monitores')
            ->assertOk();
    }
}
