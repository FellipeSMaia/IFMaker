<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\LaboratorioItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LaboratorioVitrineTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_laboratorio_page_displays_published_item_data(): void
    {
        $item = Item::create([
            'nome' => 'Microscópio público',
            'patrimonio' => 'LAB-001',
            'categoria' => 'maquina',
            'quantidade' => 1,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
            'descricao' => 'Microscópio para aulas práticas.',
        ]);

        LaboratorioItem::create([
            'inventario_id' => $item->id,
            'especificacoes_tecnicas' => 'Aumento de 40x a 1000x.',
        ]);

        $this->get('/laboratorio')
            ->assertOk()
            ->assertSee('Microscópio público')
            ->assertSee('Microscópio para aulas práticas.')
            ->assertSee('Aumento de 40x a 1000x.');
    }

    public function test_admin_can_publish_an_inventory_item(): void
    {
        $admin = User::factory()->create();
        $item = Item::create([
            'nome' => 'Balança pública',
            'patrimonio' => 'LAB-002',
            'categoria' => 'maquina',
            'quantidade' => 2,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
        ]);

        Livewire::actingAs($admin, 'web')
            ->test('laboratorio.manage')
            ->set('inventario_id', $item->id)
            ->set('especificacoes_tecnicas', 'Capacidade de 10 kg.')
            ->call('save')
            ->assertHasNoErrors();

        $vitrine = LaboratorioItem::firstOrFail();

        $this->assertSame($item->id, $vitrine->inventario_id);
        $this->assertSame('Capacidade de 10 kg.', $vitrine->especificacoes_tecnicas);
    }

    public function test_removing_inventory_item_cascades_to_public_vitrine(): void
    {
        $item = Item::create([
            'nome' => 'Item removível',
            'patrimonio' => 'LAB-003',
            'categoria' => 'ferramenta',
            'quantidade' => 1,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
        ]);

        $vitrine = LaboratorioItem::create(['inventario_id' => $item->id]);

        $item->delete();

        $this->assertNull(LaboratorioItem::find($vitrine->id));
        $this->assertNotNull(LaboratorioItem::withTrashed()->find($vitrine->id)?->deleted_at);
    }

    public function test_public_laboratorio_page_paginates_published_items(): void
    {
        $items = collect(range(1, 10))->map(function (int $number): Item {
            return Item::create([
                'nome' => 'Equipamento vitrine '.$number,
                'patrimonio' => 'LAB-PAG-'.$number,
                'categoria' => 'ferramenta',
                'quantidade' => 1,
                'ativo' => 'ativo',
                'disponibilidade' => 'disponivel',
                'descricao' => 'Descrição do equipamento '.$number,
            ]);
        });

        $items->each(fn (Item $item) => LaboratorioItem::create([
            'inventario_id' => $item->id,
            'especificacoes_tecnicas' => 'Especificações '.$item->id,
        ]));

        Livewire::test('laboratorio.index')
            ->assertSee('Equipamento vitrine 10')
            ->assertDontSee('>Equipamento vitrine 1</h2>');
    }

    public function test_public_laboratorio_page_hides_published_item_when_inventory_status_is_not_active(): void
    {
        $item = Item::create([
            'nome' => 'Equipamento em manutenção publicado',
            'patrimonio' => 'LAB-MANUT-001',
            'categoria' => 'maquina',
            'quantidade' => 1,
            'ativo' => 'manutenção',
            'disponibilidade' => 'exclusivo para uso local',
        ]);

        LaboratorioItem::create([
            'inventario_id' => $item->id,
            'especificacoes_tecnicas' => 'Exibição institucional.',
        ]);

        $this->get('/laboratorio')
            ->assertOk()
            ->assertDontSee('Equipamento em manutenção publicado');
    }

    public function test_laboratorio_manager_only_offers_active_inventory_items(): void
    {
        foreach (['ativo' => 'Item ativo disponível', 'inativo' => 'Item inativo oculto', 'manutenção' => 'Item em manutenção oculto'] as $status => $nome) {
            Item::create([
                'nome' => $nome,
                'patrimonio' => 'LAB-STATUS-'.md5($status),
                'categoria' => 'ferramenta',
                'quantidade' => 1,
                'ativo' => $status,
                'disponibilidade' => 'disponivel',
            ]);
        }

        Livewire::actingAs(User::factory()->create(), 'web')
            ->test('laboratorio.manage')
            ->call('create')
            ->assertSee('Item ativo disponível')
            ->assertDontSee('Item inativo oculto')
            ->assertDontSee('Item em manutenção oculto');
    }

    public function test_authenticated_user_can_access_laboratorio_manage_page(): void
    {
        $admin = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin, 'web')
            ->get('/laboratorio/gerenciar')
            ->assertOk();
    }
}
