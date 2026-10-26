<?php

namespace Tests\Feature;

use App\Livewire\Dashboard\Index;
use App\Models\Emprestimo;
use App\Models\Evento;
use App\Models\Item;
use App\Models\Monitor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_admin_can_access_dashboard(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($user, 'web')->get('/dashboard');

        $response->assertOk()
            ->assertSee('Total de Equipamentos');
    }

    public function test_authenticated_monitor_can_access_dashboard(): void
    {
        $monitor = Monitor::create([
            'nome' => 'Monitor Dashboard',
            'matricula' => 'MON-DASH-1',
            'email' => 'dash.monitor@example.com',
            'senha' => 'password123',
            'status' => true,
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($monitor, 'monitor')->get('/dashboard');

        $response->assertOk()
            ->assertSee('Total de Equipamentos');
    }

    public function test_dashboard_livewire_component_renders(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        Livewire::actingAs($user, 'web')
            ->test(Index::class)
            ->assertOk()
            ->assertSee('Total de Equipamentos');
    }

    public function test_dashboard_functions_and_data_loading(): void
    {
        $item = Item::create([
            'nome' => 'Osciloscópio Digital',
            'patrimonio' => 'OSC-100',
            'categoria' => 'maquina',
            'quantidade' => 5,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
        ]);

        $itemEmUso = Item::create([
            'nome' => 'Furadeira de Bancada',
            'patrimonio' => 'FUR-200',
            'categoria' => 'ferramenta',
            'quantidade' => 2,
            'ativo' => 'ativo',
            'disponibilidade' => 'exclusivo para uso local',
        ]);

        $itemManutencao = Item::create([
            'nome' => 'Multímetro Quebrado',
            'patrimonio' => 'MUL-300',
            'categoria' => 'ferramenta',
            'quantidade' => 1,
            'ativo' => 'manutenção',
            'disponibilidade' => 'disponivel',
        ]);

        $emprestimoAtrasado = Emprestimo::create([
            'aluno_nome' => 'Carlos Silva',
            'aluno_matricula' => '20230101',
            'item_id' => $item->id,
            'quantidade' => 1,
            'status' => 'aprovado',
            'data_emissao' => Carbon::now()->subDays(5),
            'data_devolucao' => Carbon::now()->subDay(),
            'motivo' => 'Projeto de Eletrônica',
        ]);

        $emprestimoNoPrazo = Emprestimo::create([
            'aluno_nome' => 'Mariana Souza',
            'aluno_matricula' => '20230102',
            'item_id' => $itemEmUso->id,
            'quantidade' => 1,
            'status' => 'aprovado',
            'data_emissao' => Carbon::now(),
            'data_devolucao' => Carbon::now()->addDays(2),
            'motivo' => 'Trabalho de Robótica',
        ]);

        $emprestimoDevolvido = Emprestimo::create([
            'aluno_nome' => 'Pedro Lima',
            'aluno_matricula' => '20230103',
            'item_id' => $item->id,
            'quantidade' => 1,
            'status' => 'devolvido',
            'data_emissao' => Carbon::now()->subDays(10),
            'data_devolucao' => Carbon::now()->subDays(3),
            'motivo' => 'Estudo',
        ]);

        $emprestimoNegado = Emprestimo::create([
            'aluno_nome' => 'Joana Dark',
            'aluno_matricula' => '20230104',
            'item_id' => $item->id,
            'quantidade' => 1,
            'status' => 'negado',
            'data_emissao' => Carbon::now()->subDays(10),
            'data_devolucao' => Carbon::now()->subDays(3),
            'motivo' => 'Estudo',
        ]);

        $evento = Evento::create([
            'titulo' => 'Workshop de Robótica',
            'tipo' => 'treinamento',
            'data_inicio' => Carbon::now()->addDays(5),
            'status' => 'em_breve',
            'local' => 'Laboratório Maker',
        ]);

        $component = new Index();
        $component->mount();

        // 1. Testa isOverdue()
        $this->assertTrue($component->isOverdue($emprestimoAtrasado));
        $this->assertFalse($component->isOverdue($emprestimoNoPrazo));
        $this->assertFalse($component->isOverdue($emprestimoDevolvido));
        $this->assertFalse($component->isOverdue($emprestimoNegado));
        $this->assertFalse($component->isOverdue(null));

        // 2. Testa loanStatusLabel()
        $this->assertEquals('Pendente', $component->loanStatusLabel('pendente'));
        $this->assertEquals('Ativo', $component->loanStatusLabel('aprovado'));
        $this->assertEquals('Devolvido', $component->loanStatusLabel('devolvido'));
        $this->assertEquals('Negado', $component->loanStatusLabel('negado'));
        $this->assertEquals('Indefinido', $component->loanStatusLabel(null));

        // 3. Testa eventTypeLabel()
        $this->assertEquals('Inventário', $component->eventTypeLabel('inventario'));
        $this->assertEquals('Manutenção', $component->eventTypeLabel('manutencao'));
        $this->assertEquals('Reserva', $component->eventTypeLabel('reserva'));
        $this->assertEquals('Treinamento', $component->eventTypeLabel('treinamento'));
        $this->assertEquals('Evento', $component->eventTypeLabel('outro'));
        $this->assertEquals('Evento', $component->eventTypeLabel(null));

        // 4. Testa eventTypeClasses()
        $this->assertStringContainsString('amber', $component->eventTypeClasses('manutencao'));
        $this->assertStringContainsString('blue', $component->eventTypeClasses('reserva'));
        $this->assertStringContainsString('purple', $component->eventTypeClasses('treinamento'));
        $this->assertStringContainsString('emerald', $component->eventTypeClasses('inventario'));

        // 5. Testa dados carregados em mount()
        $this->assertCount(4, $component->stats);
        $this->assertCount(3, $component->inventoryStatus);
        $this->assertNotEmpty($component->categories);
        $this->assertNotEmpty($component->recentLoans);
        $this->assertNotEmpty($component->upcomingEvents);
        $this->assertNotEmpty($component->recentActivity);

        // 6. Testa renderização do Livewire com esses dados
        /** @var User $user */
        $user = User::factory()->create(['email_verified_at' => now()]);
        Livewire::actingAs($user, 'web')
            ->test(Index::class)
            ->assertOk()
            ->assertSee('Osciloscópio Digital')
            ->assertSee('Carlos Silva')
            ->assertSee('Workshop de Robótica');
    }
}
