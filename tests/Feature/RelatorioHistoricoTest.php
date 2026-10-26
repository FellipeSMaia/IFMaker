<?php

namespace Tests\Feature;

use App\Models\Emprestimo;
use App\Models\Item;
use App\Models\Monitor;
use App\Models\MovimentacaoItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RelatorioHistoricoTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_relatorios_historico(): void
    {
        $response = $this->get('/relatorios/historico');

        $response->assertRedirect('/login');
    }

    public function test_admin_can_access_relatorios_historico_page(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin, 'web')
            ->get('/relatorios/historico')
            ->assertOk()
            ->assertSee('Histórico de movimentações')
            ->assertSee('Filtros do relatório');
    }

    public function test_relatorio_historico_validates_dates(): void
    {
        $admin = User::factory()->create();

        Livewire::actingAs($admin, 'web')
            ->test('relatorios.historico')
            ->set('dataInicial', '2026-10-25')
            ->set('dataFinal', '2026-10-20')
            ->call('gerarPdf')
            ->assertHasErrors(['dataFinal' => 'after_or_equal']);
    }

    public function test_relatorio_historico_redirects_to_pdf_generation(): void
    {
        $admin = User::factory()->create();
        $item = Item::create([
            'nome' => 'Torno Mecânico',
            'categoria' => 'maquina',
            'quantidade' => 1,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
        ]);

        Livewire::actingAs($admin, 'web')
            ->test('relatorios.historico')
            ->set('dataInicial', '2026-10-01')
            ->set('dataFinal', '2026-10-25')
            ->set('tipo', 'emprestimo')
            ->set('itemId', $item->id)
            ->call('gerarPdf')
            ->assertHasNoErrors()
            ->assertRedirect(route('relatorios.historico.pdf', [
                'data_inicial' => '2026-10-01',
                'data_final' => '2026-10-25',
                'tipo' => 'emprestimo',
                'item_id' => $item->id,
            ]));
    }

    public function test_relatorio_historico_can_clear_filters(): void
    {
        $admin = User::factory()->create();

        Livewire::actingAs($admin, 'web')
            ->test('relatorios.historico')
            ->set('dataInicial', '2026-10-01')
            ->set('dataFinal', '2026-10-25')
            ->set('tipo', 'emprestimo')
            ->set('itemId', 10)
            ->call('limparFiltros')
            ->assertSet('dataInicial', null)
            ->assertSet('dataFinal', null)
            ->assertSet('tipo', 'todos')
            ->assertSet('itemId', null);
    }

    public function test_guest_cannot_download_relatorio_pdf(): void
    {
        $response = $this->get(route('relatorios.historico.pdf'));

        $response->assertRedirect('/login');
    }

    public function test_monitor_cannot_download_relatorio_pdf(): void
    {
        $monitor = Monitor::create([
            'nome' => 'Monitor Teste',
            'matricula' => 'MON-999',
            'email' => 'monitor999@ifmaker.com',
            'senha' => 'password123',
            'status' => true,
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($monitor, 'monitor')
            ->get(route('relatorios.historico.pdf'));

        $response->assertRedirect('/login');
    }

    public function test_admin_can_download_relatorio_pdf_without_filters(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin, 'web')
            ->get(route('relatorios.historico.pdf'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('relatorio-historico-inventario-', (string) $response->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_admin_can_download_relatorio_pdf_with_filters_and_records(): void
    {
        $admin = User::factory()->create();

        $item = Item::create([
            'nome' => 'Osciloscópio Digital',
            'categoria' => 'ferramenta',
            'patrimonio' => 'PAT-8888',
            'quantidade' => 3,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
        ]);

        Emprestimo::create([
            'aluno_nome' => 'Carlos Silva',
            'aluno_matricula' => '2026101',
            'item_id' => $item->id,
            'quantidade' => 1,
            'data_emissao' => now(),
            'data_devolucao' => now()->addDays(7),
            'motivo' => 'Projeto de Robótica',
            'status' => 'aprovado',
            'solicitante_id' => $admin->id,
            'solicitante_type' => User::class,
        ]);

        MovimentacaoItem::create([
            'item_id' => $item->id,
            'item_nome' => $item->nome,
            'patrimonio' => $item->patrimonio,
            'tipo' => 'cadastro_item',
            'descricao' => 'Item inserido no sistema',
            'dados_novos' => ['nome' => $item->nome, 'quantidade' => 3],
            'usuario_nome' => $admin->name,
        ]);

        $response = $this->actingAs($admin, 'web')
            ->get(route('relatorios.historico.pdf', [
                'data_inicial' => now()->subDay()->format('Y-m-d'),
                'data_final' => now()->addDay()->format('Y-m-d'),
                'tipo' => 'todos',
                'item_id' => $item->id,
            ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_admin_cannot_download_relatorio_pdf_with_invalid_date_range(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin, 'web')
            ->get(route('relatorios.historico.pdf', [
                'data_inicial' => '2026-10-25',
                'data_final' => '2026-10-20',
            ]));

        $response->assertSessionHasErrors(['data_final']);
    }
}
