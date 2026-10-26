<?php

namespace Tests\Feature;

use App\Livewire\Monitores\Create;
use App\Livewire\Monitores\Edit;
use App\Livewire\Monitores\Index;
use App\Models\Monitor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class MonitorManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_monitores_pages(): void
    {
        $this->get('/monitores')->assertRedirect('/login');
        $this->get('/monitor/create')->assertRedirect('/login');
    }

    public function test_logged_in_monitor_cannot_access_monitores_management_routes(): void
    {
        $monitor = Monitor::create([
            'nome' => 'Monitor Existente',
            'matricula' => 'MON-001',
            'email' => 'mon1@ifmaker.com',
            'senha' => 'password123',
            'status' => true,
            'email_verified_at' => now(),
        ]);

        // Monitor logado no guard monitor não possui sessão web, logo é bloqueado para /login
        $this->actingAs($monitor, 'monitor')
            ->get('/monitores')
            ->assertRedirect('/login');

        $this->actingAs($monitor, 'monitor')
            ->get('/monitor/create')
            ->assertRedirect('/login');

        $this->actingAs($monitor, 'monitor')
            ->get("/monitores/{$monitor->id}")
            ->assertRedirect('/login');
    }

    public function test_logged_in_monitor_cannot_create_monitor_via_livewire(): void
    {
        $monitor = Monitor::create([
            'nome' => 'Monitor Existente',
            'matricula' => 'MON-002',
            'email' => 'mon2@ifmaker.com',
            'senha' => 'password123',
            'status' => true,
            'email_verified_at' => now(),
        ]);

        // Tentar via Livewire Create Component diretamente
        $this->actingAs($monitor, 'monitor');
        Livewire::test(Create::class)
            ->assertForbidden();

        $this->assertDatabaseMissing('monitores', [
            'matricula' => 'MON-HACK',
        ]);
    }

    public function test_admin_can_access_monitores_pages(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create(['email_verified_at' => now()]);

        $monitor = Monitor::create([
            'nome' => 'Monitor Ativo',
            'matricula' => 'MON-003',
            'email' => 'mon3@ifmaker.com',
            'senha' => 'password123',
            'status' => true,
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin, 'web')
            ->get('/monitores')
            ->assertOk()
            ->assertSee('Novo Monitor')
            ->assertSee('Monitor Ativo');

        $this->actingAs($admin, 'web')
            ->get('/monitor/create')
            ->assertOk()
            ->assertSee('Novo monitor')
            ->assertSee('Dados do monitor');

        $this->actingAs($admin, 'web')
            ->get("/monitores/{$monitor->id}")
            ->assertOk()
            ->assertSee('Perfil do monitor')
            ->assertSee('Monitor Ativo');
    }

    public function test_admin_can_create_monitor_via_livewire(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create(['email_verified_at' => now()]);

        Livewire::actingAs($admin, 'web')
            ->test(Create::class)
            ->set('nome', 'Novo Monitor Criado')
            ->set('matricula', 'MON-999')
            ->set('email', 'novo.monitor@ifmaker.com')
            ->set('senha', 'senhaSegura123')
            ->set('status', true)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('monitores', [
            'nome' => 'Novo Monitor Criado',
            'matricula' => 'MON-999',
            'email' => 'novo.monitor@ifmaker.com',
        ]);

        $monitor = Monitor::where('matricula', 'MON-999')->firstOrFail();
        $this->assertTrue(Hash::check('senhaSegura123', $monitor->senha));
    }

    public function test_admin_can_edit_and_delete_monitor_via_livewire(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create(['email_verified_at' => now()]);

        $monitor = Monitor::create([
            'nome' => 'Monitor Para Editar',
            'matricula' => 'MON-004',
            'email' => 'mon4@ifmaker.com',
            'senha' => Hash::make('senhaAntiga123'),
            'status' => true,
            'email_verified_at' => now(),
        ]);

        // Edição
        Livewire::actingAs($admin, 'web')
            ->test(Edit::class, ['monitor' => $monitor])
            ->set('nome', 'Monitor Editado')
            ->set('status', false)
            ->call('save')
            ->assertHasNoErrors();

        $monitor->refresh();
        $this->assertEquals('Monitor Editado', $monitor->nome);
        $this->assertFalse((bool) $monitor->status);

        // Exclusão
        Livewire::actingAs($admin, 'web')
            ->test(Edit::class, ['monitor' => $monitor])
            ->call('delete')
            ->assertRedirect(route('monitor'));

        $this->assertNull(Monitor::find($monitor->id));
        $this->assertNotNull(Monitor::withTrashed()->find($monitor->id)?->deleted_at);
    }
}
