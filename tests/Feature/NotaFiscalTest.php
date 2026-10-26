<?php

namespace Tests\Feature;

use App\Models\NotaFiscal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class NotaFiscalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_notas(): void
    {
        $response = $this->get('/notasFiscais');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_notas_index(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($user, 'web')->get('/notasFiscais');

        $response->assertOk()
            ->assertSee('Todas:');
    }

    public function test_admin_can_access_nota_show(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $nota = NotaFiscal::create([
            'numero' => 'NF-12345',
            'fornecedor' => 'Fornecedor Teste',
            'valor' => 1500.50,
            'data_emissao' => now()->format('Y-m-d'),
            'data_expiracao' => now()->addYears(5)->format('Y-m-d'),
            'status' => 'ativa',
        ]);

        $response = $this->actingAs($admin, 'web')->get('/notas/' . $nota->id);

        $response->assertOk()
            ->assertSee('NF-12345')
            ->assertSee('Fornecedor Teste');
    }

    public function test_notas_index_livewire_component_renders(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        Livewire::actingAs($user, 'web')
            ->test('notas.index')
            ->assertOk()
            ->assertSee('Todas:');
    }

    public function test_notas_show_livewire_component_renders(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $nota = NotaFiscal::create([
            'numero' => 'NF-99999',
            'fornecedor' => 'Robótica Brasil',
            'valor' => 3200.00,
            'data_emissao' => now()->format('Y-m-d'),
            'data_expiracao' => now()->addYears(5)->format('Y-m-d'),
            'status' => 'ativa',
        ]);

        Livewire::actingAs($admin, 'web')
            ->test('notas.show', ['nota' => $nota])
            ->assertOk()
            ->assertSee('NF-99999');
    }
}
