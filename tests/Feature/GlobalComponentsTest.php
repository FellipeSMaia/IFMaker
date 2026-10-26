<?php

namespace Tests\Feature;

use App\Livewire\LoanNotifications;
use App\Livewire\SearchItem;
use App\Models\Emprestimo;
use App\Models\Item;
use App\Models\Monitor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class GlobalComponentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_item_component_dispatches_event_on_search_updated(): void
    {
        Livewire::test(SearchItem::class)
            ->set('search', 'Impressora 3D')
            ->assertDispatched('search-updated', search: 'Impressora 3D')
            ->assertSee('Buscar...');
    }

    public function test_loan_notifications_component_toggles_and_closes(): void
    {
        Livewire::test(LoanNotifications::class)
            ->assertSet('open', false)
            ->call('toggle')
            ->assertSet('open', true)
            ->call('fechar')
            ->assertSet('open', false);
    }

    public function test_loan_notifications_displays_pending_loans_for_monitors(): void
    {
        $monitor = Monitor::create([
            'nome' => 'Monitor Teste',
            'matricula' => 'MON-TEST-99',
            'email' => 'mon99@ifmaker.com',
            'senha' => 'password123',
            'status' => true,
            'email_verified_at' => now(),
        ]);

        $item = Item::create([
            'nome' => 'Arduino Uno',
            'categoria' => 'componente',
            'quantidade' => 10,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
        ]);

        $emprestimo = Emprestimo::create([
            'aluno_nome' => 'Aluno Teste',
            'aluno_matricula' => '20239999',
            'item_id' => $item->id,
            'quantidade' => 2,
            'status' => 'pendente',
            'solicitante_id' => $monitor->id,
            'solicitante_type' => Monitor::class,
            'data_emissao' => now(),
            'data_devolucao' => now()->addDay(),
            'motivo' => 'Projeto integrador',
        ]);

        Livewire::test(LoanNotifications::class)
            ->call('toggle')
            ->assertSee('Arduino Uno')
            ->assertSee('Monitor Teste')
            ->assertSee('Qtd. 2');
    }

    public function test_topbar_components_render_inside_authenticated_pages(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create(['email_verified_at' => now()]);

        // No inventário, a busca rápida e notificações devem renderizar
        $this->actingAs($admin, 'web')
            ->get('/inventario')
            ->assertOk()
            ->assertSee('Buscar...')
            ->assertSee('Notificações de empréstimos pendentes');
    }
}
