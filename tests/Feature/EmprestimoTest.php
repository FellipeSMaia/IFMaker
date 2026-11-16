<?php

namespace Tests\Feature;

use App\Models\Emprestimo;
use App\Models\Item;
use App\Models\Monitor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EmprestimoTest extends TestCase
{
    use RefreshDatabase;

    public function test_monitor_creates_pending_loan_without_decreasing_stock(): void
    {
        $monitor = $this->createMonitor();
        $item = $this->createItem(5);

        Livewire::actingAs($monitor, 'monitor')
            ->test('emprestimos.create')
            ->set('aluno_nome', 'Aluno Monitor')
            ->set('aluno_matricula', 'ALU-001')
            ->set('item_id', $item->id)
            ->set('quantidade', 2)
            ->set('motivo', 'Aula prática')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('emprestimos', [
            'status' => 'pendente',
            'quantidade' => 2,
            'solicitante_id' => $monitor->id,
            'solicitante_type' => Monitor::class,
        ]);
        $this->assertSame(5, $item->fresh()->quantidade);
    }

    public function test_admin_approves_pending_loan_and_decreases_stock(): void
    {
        $admin = User::factory()->create();
        $item = $this->createItem(5);
        $emprestimo = Emprestimo::create([
            'aluno_nome' => 'Aluno Monitor',
            'aluno_matricula' => 'ALU-002',
            'item_id' => $item->id,
            'quantidade' => 2,
            'data_emissao' => now(),
            'data_devolucao' => now()->addDay(),
            'motivo' => 'Aula prática',
            'status' => 'pendente',
        ]);

        Livewire::actingAs($admin, 'web')
            ->test('emprestimos.manage')
            ->call('approve', $emprestimo->id)
            ->assertHasNoErrors();

        $this->assertDatabaseHas('emprestimos', ['id' => $emprestimo->id, 'status' => 'aprovado']);
        $this->assertSame(3, $item->fresh()->quantidade);
    }

    public function test_loan_can_take_exact_inventory_quantity_leaving_item_zeroed_and_not_deleted(): void
    {
        $admin = User::factory()->create();
        $item = $this->createItem(2);

        Livewire::actingAs($admin, 'web')
            ->test('emprestimos.create')
            ->set('aluno_nome', 'Aluno Admin')
            ->set('aluno_matricula', 'ALU-003')
            ->set('item_id', $item->id)
            ->set('quantidade', 2)
            ->set('motivo', 'Aula prática')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('emprestimos', 1);
        $this->assertNotNull(Item::find($item->id));
        $this->assertSame(0, $item->fresh()->quantidade);

        // Quando zerado, não permite novos empréstimos
        Livewire::actingAs($admin, 'web')
            ->test('emprestimos.create')
            ->set('aluno_nome', 'Outro Aluno')
            ->set('aluno_matricula', 'ALU-004')
            ->set('item_id', $item->id)
            ->set('quantidade', 1)
            ->set('motivo', 'Nova tentativa')
            ->call('save')
            ->assertHasErrors(['quantidade']);

        // Permanece visível no inventário (com estilo transparente/cinza) e permite editar e excluir
        $this->actingAs($admin, 'web')
            ->get('/inventario')
            ->assertOk()
            ->assertSee($item->nome)
            ->assertSee('Sem estoque')
            ->assertSee('opacity-50');

        Livewire::actingAs($admin, 'web')
            ->test('inventario.edit', ['item' => $item->fresh()])
            ->set('nome', 'Item Teste Editado Zerado')
            ->call('submit')
            ->assertHasNoErrors();

        $this->assertSame('Item Teste Editado Zerado', $item->fresh()->nome);
    }

    public function test_loan_cannot_exceed_inventory_quantity(): void
    {
        $admin = User::factory()->create();
        $item = $this->createItem(2);

        Livewire::actingAs($admin, 'web')
            ->test('emprestimos.create')
            ->set('aluno_nome', 'Aluno Excesso')
            ->set('aluno_matricula', 'ALU-005')
            ->set('item_id', $item->id)
            ->set('quantidade', 3)
            ->set('motivo', 'Aula prática')
            ->call('save')
            ->assertHasErrors(['quantidade']);

        $this->assertDatabaseCount('emprestimos', 0);
        $this->assertSame(2, $item->fresh()->quantidade);
    }

    public function test_admin_finishes_loan_with_partial_loss_and_records_return_details(): void
    {
        $admin = User::factory()->create();
        $item = $this->createItem(3);
        $emprestimo = Emprestimo::create([
            'aluno_nome' => 'Aluno com devolução parcial',
            'aluno_matricula' => 'ALU-004',
            'item_id' => $item->id,
            'quantidade' => 2,
            'data_emissao' => now(),
            'data_devolucao' => now()->addDay(),
            'motivo' => 'Teste de perda',
            'status' => 'aprovado',
        ]);

        Livewire::actingAs($admin, 'web')
            ->test('emprestimos.detalhes')
            ->call('abrir', $emprestimo->id)
            ->call('abrirFinalizacao')
            ->set('cenarioFinalizacao', 'perda')
            ->set('quantidadeDevolvida', 1)
            ->set('observacoesDevolucao', 'Uma unidade danificada')
            ->call('finalizar')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('emprestimos', [
            'id' => $emprestimo->id,
            'status' => 'devolvido',
            'quantidade_devolvida' => 1,
            'quantidade_perdida' => 1,
            'tipo_devolucao' => 'perda',
            'observacoes_devolucao' => 'Uma unidade danificada',
        ]);
        $this->assertSame(4, $item->fresh()->quantidade);
    }

    public function test_it_loads_emprestimos_wrapper_pages(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin, 'web')
            ->get('/emprestimos')
            ->assertOk();

        $this->actingAs($admin, 'web')
            ->get('/emprestimos/create')
            ->assertOk();

        $this->actingAs($admin, 'web')
            ->get('/emprestimos/manage')
            ->assertOk();
    }

    public function test_loan_alert_displays_on_emprestimos_and_can_be_dismissed_without_deleting_notification(): void
    {
        $admin = User::factory()->create();
        $notificacao = \App\Models\NotificacaoSistema::create([
            'user_id' => $admin->id,
            'tipo' => 'info',
            'titulo' => 'Novo empréstimo pendente',
            'mensagem' => 'Lucas Gabriel Ribeiro solicitou 1 Impressora 3D Creality Ender 3 V3.',
        ]);

        // Alerta NÃO aparece na tela de notas fiscais
        $this->actingAs($admin, 'web')
            ->get('/notasFiscais')
            ->assertOk()
            ->assertDontSee('Lucas Gabriel Ribeiro solicitou 1 Impressora 3D');

        // Alerta APARECE na tela de empréstimos
        $this->actingAs($admin, 'web')
            ->get('/emprestimos')
            ->assertOk()
            ->assertSee('Lucas Gabriel Ribeiro solicitou 1 Impressora 3D');

        // Botão de dispensar alerta fecha da tela principal mantendo o registro no banco/notificações
        Livewire::actingAs($admin, 'web')
            ->test(\App\Livewire\Emprestimos\Index::class)
            ->assertSee('Lucas Gabriel Ribeiro solicitou 1 Impressora 3D')
            ->call('dispensarAlerta')
            ->assertDontSee('Lucas Gabriel Ribeiro solicitou 1 Impressora 3D');

        $this->assertDatabaseHas('notificacoes_sistema', [
            'id' => $notificacao->id,
        ]);
    }

    private function createMonitor(): Monitor
    {
        return Monitor::create([
            'nome' => 'Monitor Teste',
            'matricula' => 'MON-TESTE',
            'email' => 'monitor-teste@example.com',
            'senha' => 'password123',
            'status' => true,
        ]);
    }

    private function createItem(int $quantidade): Item
    {
        return Item::create([
            'nome' => 'Item Teste',
            'patrimonio' => 'PAT-'.$quantidade.'-'.uniqid(),
            'categoria' => 'ferramenta',
            'quantidade' => $quantidade,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
        ]);
    }
}