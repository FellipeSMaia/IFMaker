<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class InventarioIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_displays_items_saved_in_the_database(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        DB::table('itens')->insert([
            'nome' => 'Furadeira de Teste',
            'patrimonio' => 'PAT-TESTE-001',
            'categoria' => 'ferramenta',
            'quantidade' => 4,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
            'descricao' => 'Item inserido no teste para validar a listagem do inventário.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($user)
            ->get('/inventario')
            ->assertOk()
            ->assertSee('Furadeira de Teste')
            ->assertSee('PAT-TESTE-001')
            ->assertSee('Inventário');
    }

    public function test_it_can_delete_item_from_inventory(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $item = Item::create([
            'nome' => 'Martelo de teste',
            'patrimonio' => 'PAT-DEL-001',
            'categoria' => 'ferramenta',
            'quantidade' => 3,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
            'descricao' => 'Item para teste de exclusão.',
        ]);

        Livewire::actingAs($user)
            ->test('inventario.index')
            ->call('deleteItem', $item->id);

        $this->assertNull(Item::find($item->id));
        $this->assertNotNull(Item::withTrashed()->find($item->id)?->deleted_at);
    }

    public function test_it_can_edit_existing_item(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $item = Item::create([
            'nome' => 'Furadeira antiga',
            'patrimonio' => 'PAT-EDIT-001',
            'categoria' => 'ferramenta',
            'quantidade' => 1,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
            'descricao' => 'Descrição antiga.',
        ]);

        Livewire::actingAs($user)
            ->test('inventario.edit', ['item' => $item])
            ->set('nome', 'Furadeira atualizada')
            ->set('categoria', 'ferramenta')
            ->set('quantidade', '2')
            ->set('disponibilidade', 'disponivel')
            ->set('ativo', 'ativo')
            ->call('submit');

        $this->assertDatabaseHas('itens', [
            'id' => $item->id,
            'nome' => 'Furadeira atualizada',
            'quantidade' => 2,
        ]);
    }

    public function test_it_generates_sequential_patrimonio_when_input_is_empty(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        Livewire::actingAs($user)
            ->test('inventario.create')
            ->set('nome', 'Item sem patrimônio 1')
            ->set('patrimonio', '   ')
            ->set('categoria', 'ferramenta')
            ->set('quantidade', '1')
            ->set('disponibilidade', 'disponivel')
            ->set('ativo', 'ativo')
            ->call('submit');

        Livewire::actingAs($user)
            ->test('inventario.create')
            ->set('nome', 'Item sem patrimônio 2')
            ->set('patrimonio', '')
            ->set('categoria', 'ferramenta')
            ->set('quantidade', '1')
            ->set('disponibilidade', 'disponivel')
            ->set('ativo', 'ativo')
            ->call('submit');

        $this->assertDatabaseHas('itens', [
            'nome' => 'Item sem patrimônio 1',
            'patrimonio' => 'IF-00001',
        ]);

        $this->assertDatabaseHas('itens', [
            'nome' => 'Item sem patrimônio 2',
            'patrimonio' => 'IF-00002',
        ]);
    }

    public function test_it_loads_inventario_create_and_edit_pages(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $item = Item::create([
            'nome' => 'Item Página Teste',
            'categoria' => 'ferramenta',
            'quantidade' => 1,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
        ]);

        $this->actingAs($user)
            ->get('/inventario/create')
            ->assertOk()
            ->assertSee('Novo item');

        $this->actingAs($user)
            ->get('/inventario/' . $item->id . '/edit')
            ->assertOk()
            ->assertSee('Editar item');
    }
}