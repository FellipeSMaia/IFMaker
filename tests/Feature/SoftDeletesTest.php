<?php

namespace Tests\Feature;

use App\Livewire\Eventos\Conquista;
use App\Livewire\Eventos\Manage as EventosManage;
use App\Livewire\Inventario\Index as InventarioIndex;
use App\Livewire\Monitores\Index as MonitoresIndex;
use App\Livewire\Notas\Show as NotasShow;
use App\Livewire\Emprestimos\Historico as EmprestimosHistorico;
use App\Models\Conquista as ConquistaModel;
use App\Models\Emprestimo;
use App\Models\Evento;
use App\Models\Item;
use App\Models\Monitor;
use App\Models\NotaFiscal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SoftDeletesTest extends TestCase
{
    use RefreshDatabase;

    public function test_item_is_soft_deleted_and_deactivated(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create(['email_verified_at' => now()]);

        $item = Item::create([
            'nome' => 'Serra Circular',
            'categoria' => 'ferramenta',
            'quantidade' => 3,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
        ]);

        Livewire::actingAs($admin, 'web')
            ->test(InventarioIndex::class)
            ->call('deleteItem', $item->id);

        // Registro ainda existe fisicamente no banco
        $this->assertDatabaseHas('itens', [
            'id' => $item->id,
            'ativo' => 'inativo',
        ]);

        // Não aparece em buscas comuns
        $this->assertNull(Item::find($item->id));

        // Aparece em buscas com withTrashed
        $softDeleted = Item::withTrashed()->find($item->id);
        $this->assertNotNull($softDeleted);
        $this->assertNotNull($softDeleted->deleted_at);
    }

    public function test_monitor_is_soft_deleted_and_deactivated(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create(['email_verified_at' => now()]);

        $monitor = Monitor::create([
            'nome' => 'Monitor Soft Delete',
            'matricula' => 'MON-SOFT-01',
            'email' => 'soft@ifmaker.com',
            'senha' => 'password123',
            'status' => true,
            'email_verified_at' => now(),
        ]);

        Livewire::actingAs($admin, 'web')
            ->test(MonitoresIndex::class)
            ->call('delete', $monitor->id);

        // Registro ainda existe fisicamente no banco com status false
        $this->assertDatabaseHas('monitores', [
            'id' => $monitor->id,
            'status' => false,
        ]);

        // Não aparece na contagem regular
        $this->assertEquals(0, Monitor::count());

        // Aparece em withTrashed
        $softDeleted = Monitor::withTrashed()->find($monitor->id);
        $this->assertNotNull($softDeleted);
        $this->assertNotNull($softDeleted->deleted_at);
    }

    public function test_evento_is_soft_deleted(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create(['email_verified_at' => now()]);

        $evento = Evento::create([
            'titulo' => 'Semana da Ciência',
            'tipo' => 'inventario',
            'data_inicio' => now()->addDays(3),
            'status' => 'em_breve',
        ]);

        Livewire::actingAs($admin, 'web')
            ->test('eventos.manage')
            ->set('deleteId', $evento->id)
            ->call('delete');

        $this->assertDatabaseHas('eventos', ['id' => $evento->id]);
        $this->assertNull(Evento::find($evento->id));
        $this->assertNotNull(Evento::withTrashed()->find($evento->id)?->deleted_at);
    }

    public function test_conquista_is_soft_deleted(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create(['email_verified_at' => now()]);

        $conquista = ConquistaModel::create([
            'titulo' => 'Prêmio Maker 2026',
            'descricao' => 'Primeiro lugar na feira de robótica.',
        ]);

        Livewire::actingAs($admin, 'web')
            ->test(Conquista::class)
            ->set('deleteId', $conquista->id)
            ->call('delete');

        $this->assertDatabaseHas('conquistas', ['id' => $conquista->id]);
        $this->assertNull(ConquistaModel::find($conquista->id));
        $this->assertNotNull(ConquistaModel::withTrashed()->find($conquista->id)?->deleted_at);
    }

    public function test_emprestimos_historico_clears_via_soft_delete(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create(['email_verified_at' => now()]);

        $item = Item::create([
            'nome' => 'Chave Philips',
            'categoria' => 'ferramenta',
            'quantidade' => 5,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
        ]);

        $emprestimo = Emprestimo::create([
            'aluno_nome' => 'Lucas Santos',
            'aluno_matricula' => '20261111',
            'item_id' => $item->id,
            'quantidade' => 1,
            'status' => 'devolvido',
            'data_emissao' => now()->subDays(5),
            'data_devolucao' => now()->subDay(),
            'motivo' => 'Uso rápido',
        ]);

        Livewire::actingAs($admin, 'web')
            ->test(EmprestimosHistorico::class)
            ->call('limparHistorico');

        $this->assertDatabaseHas('emprestimos', ['id' => $emprestimo->id]);
        $this->assertNull(Emprestimo::find($emprestimo->id));
        $this->assertNotNull(Emprestimo::withTrashed()->find($emprestimo->id)?->deleted_at);
    }

    public function test_nota_fiscal_is_soft_deleted(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create(['email_verified_at' => now()]);

        $nota = NotaFiscal::create([
            'numero' => 'NF-999888',
            'chave_acesso' => '12345678901234567890123456789012345678901234',
            'fornecedor' => 'Fornecedor Soft Delete',
            'valor' => 1500.00,
            'data_emissao' => now()->subDays(10),
            'data_expiracao' => now()->addYear(),
            'status' => 'ativa',
        ]);

        Livewire::actingAs($admin, 'web')
            ->test(NotasShow::class, ['nota' => $nota])
            ->call('excluir');

        $this->assertDatabaseHas('notas_fiscais', ['id' => $nota->id]);
        $this->assertNull(NotaFiscal::find($nota->id));
        $this->assertNotNull(NotaFiscal::withTrashed()->find($nota->id)?->deleted_at);
    }
}
