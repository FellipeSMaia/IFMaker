<?php

namespace Tests\Feature;

use App\Models\Conquista;
use App\Models\Emprestimo;
use App\Models\Evento;
use App\Models\Item;
use App\Models\LaboratorioItem;
use App\Models\Monitor;
use App\Models\NotaFiscal;
use App\Models\Servico;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DadosTesteSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

class SistemaCompletoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Roda o seeder completo em memória no banco de teste
        $this->seed(DatabaseSeeder::class);
    }

    public function test_01_public_pages_are_functional_and_clean(): void
    {
        // 1. Home
        $this->get('/')
            ->assertOk()
            ->assertSee('IFMaker')
            ->assertDontSee('Área administrativa');

        // 2. Sobre Nós
        $this->get('/sobre')
            ->assertOk()
            ->assertSee('IFMaker')
            ->assertDontSee('Área administrativa');

        // 3. Contatos
        $this->get('/contatos')
            ->assertOk()
            ->assertSee('Contatos')
            ->assertDontSee('Área administrativa');

        // 4. Mural Público
        $this->get('/mural')
            ->assertOk()
            ->assertSee('Mural')
            ->assertSee('Workshop de Introdução à Modelagem')
            ->assertSee('1º Lugar na Feira Estadual');

        // 5. Laboratório Público
        $this->get('/laboratorio')
            ->assertOk()
            ->assertSee('Laboratório')
            ->assertSee('Impressora 3D Creality Ender 3')
            ->assertSee('Impressão 3D e Prototipagem Rápida');
    }

    public function test_02_registration_is_disabled_and_protected(): void
    {
        $this->get('/register')->assertNotFound();

        $this->post('/register', [
            'name' => 'Tentativa Indevida',
            'email' => 'hacker@exemplo.com',
            'password' => 'senha123456',
            'password_confirmation' => 'senha123456',
        ])->assertNotFound();

        $this->assertDatabaseMissing('users', ['email' => 'hacker@exemplo.com']);

        $this->get('/login')
            ->assertOk()
            ->assertDontSee('Cadastre-se');
    }

    public function test_03_dashboard_displays_real_kpis_and_activities(): void
    {
        $admin = User::where('email', 'admin@ifmaker.com')->firstOrFail();

        $this->actingAs($admin, 'web')
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Total de Equipamentos')
            ->assertSee('Empréstimos Ativos')
            ->assertSee('Status do Inventário')
            ->assertSee('Empréstimos Recentes')
            ->assertSee('Atividade Recente')
            ->assertSee('Próximos Eventos');

        // Monitor também possui acesso de consulta ao dashboard
        $monitor = Monitor::where('matricula', 'MON-001')->firstOrFail();
        $this->actingAs($monitor, 'monitor')
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Total de Equipamentos');
    }

    public function test_04_inventario_module_functionalities(): void
    {
        $admin = User::where('email', 'admin@ifmaker.com')->firstOrFail();

        // Listagem
        $this->actingAs($admin, 'web')
            ->get('/inventario')
            ->assertOk()
            ->assertSee('Impressora 3D Creality Ender 3')
            ->assertSee('PAT-MKR-001');

        // Criação de item
        $this->actingAs($admin, 'web')
            ->get('/inventario/create')
            ->assertOk()
            ->assertSee('Novo item');

        // Edição de item
        $item = Item::where('patrimonio', 'PAT-MKR-001')->firstOrFail();
        $this->actingAs($admin, 'web')
            ->get("/inventario/{$item->id}/edit")
            ->assertOk()
            ->assertSee('Editar item')
            ->assertSee($item->nome);
    }

    public function test_05_emprestimos_module_functionalities(): void
    {
        $admin = User::where('email', 'admin@ifmaker.com')->firstOrFail();

        // Página de empréstimos
        $this->actingAs($admin, 'web')
            ->get(route('emprestimos'))
            ->assertOk()
            ->assertSee('Novo Empréstimo');

        // Formulário de novo empréstimo
        $this->actingAs($admin, 'web')
            ->get(route('emprestimos.create'))
            ->assertOk();

        // Painel gerencial
        $this->actingAs($admin, 'web')
            ->get(route('emprestimos.manage'))
            ->assertOk()
            ->assertSee('Solicitações pendentes');

        // Notificações na Topbar exibem solicitações pendentes
        Livewire::actingAs($admin, 'web')
            ->test(\App\Livewire\LoanNotifications::class)
            ->call('toggle')
            ->assertSee('Monitor João Silva')
            ->assertSee('Impressora 3D Creality');
    }

    public function test_06_laboratorio_and_eventos_management(): void
    {
        $admin = User::where('email', 'admin@ifmaker.com')->firstOrFail();

        // Gerenciamento de Vitrine e Serviços do Laboratório
        $this->actingAs($admin, 'web')
            ->get('/laboratorio/gerenciar')
            ->assertOk()
            ->assertSee('Gerenciamento do laboratório')
            ->assertSee('Serviços ofertados')
            ->assertSee('Impressora 3D Creality Ender 3');

        // Gerenciamento de Eventos e Conquistas
        $this->actingAs($admin, 'web')
            ->get('/eventos/gerenciar')
            ->assertOk()
            ->assertSee('Laboratório em Ação')
            ->assertSee('Gerenciamento de Conquistas')
            ->assertSee('Workshop de Introdução');
    }

    public function test_07_notas_fiscais_and_relatorios(): void
    {
        $admin = User::where('email', 'admin@ifmaker.com')->firstOrFail();

        // Listagem de notas fiscais
        $this->actingAs($admin, 'web')
            ->get('/notasFiscais')
            ->assertOk()
            ->assertSee('Notas Fiscais')
            ->assertSee('NF-2026-00451')
            ->assertSee('Creality do Brasil');

        // Detalhes da nota fiscal
        $nota = NotaFiscal::firstOrFail();
        $this->actingAs($admin, 'web')
            ->get("/notas/{$nota->id}")
            ->assertOk()
            ->assertSee($nota->numero)
            ->assertSee($nota->fornecedor);

        // Tela de relatórios
        $this->actingAs($admin, 'web')
            ->get('/relatorios/historico')
            ->assertOk()
            ->assertSee('Histórico de movimentações')
            ->assertSee('Filtros do relatório');
    }

    public function test_08_monitores_strictly_restricted_to_admin(): void
    {
        $admin = User::where('email', 'admin@ifmaker.com')->firstOrFail();
        $monitor = Monitor::where('matricula', 'MON-001')->firstOrFail();

        // 1. Monitor logado é barrado
        $this->actingAs($monitor, 'monitor')
            ->get('/monitores')
            ->assertRedirect('/login');

        $this->actingAs($monitor, 'monitor')
            ->get('/monitor/create')
            ->assertRedirect('/login');

        // 2. Administrador acessa com sucesso
        $this->actingAs($admin, 'web')
            ->get('/monitores')
            ->assertOk()
            ->assertSee('Novo Monitor')
            ->assertSee('Monitor João Silva');

        $this->actingAs($admin, 'web')
            ->get('/monitor/create')
            ->assertOk()
            ->assertSee('Dados do monitor');

        $this->actingAs($admin, 'web')
            ->get("/monitores/{$monitor->id}")
            ->assertOk()
            ->assertSee('Perfil do monitor')
            ->assertSee('Monitor João Silva');
    }

    public function test_09_soft_delete_preserves_data_and_deactivates(): void
    {
        $admin = User::where('email', 'admin@ifmaker.com')->firstOrFail();

        // Item soft delete desativa o atributo
        $item = Item::where('patrimonio', 'PAT-MKR-001')->firstOrFail();
        Livewire::actingAs($admin, 'web')
            ->test(\App\Livewire\Inventario\Index::class)
            ->call('deleteItem', $item->id);

        $this->assertDatabaseHas('itens', [
            'id' => $item->id,
            'ativo' => 'inativo',
        ]);
        $this->assertNotNull(Item::withTrashed()->find($item->id)?->deleted_at);
        $this->assertNull(Item::find($item->id));

        // Monitor soft delete desativa o status
        $monitor = Monitor::where('matricula', 'MON-002')->firstOrFail();
        Livewire::actingAs($admin, 'web')
            ->test(\App\Livewire\Monitores\Index::class)
            ->call('delete', $monitor->id);

        $this->assertDatabaseHas('monitores', [
            'id' => $monitor->id,
            'status' => false,
        ]);
        $this->assertNotNull(Monitor::withTrashed()->find($monitor->id)?->deleted_at);
        $this->assertNull(Monitor::find($monitor->id));
    }
}
