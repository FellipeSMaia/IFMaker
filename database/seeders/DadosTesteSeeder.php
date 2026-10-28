<?php

namespace Database\Seeders;

use App\Models\Conquista;
use App\Models\Emprestimo;
use App\Models\Evento;
use App\Models\Item;
use App\Models\LaboratorioItem;
use App\Models\Monitor;
use App\Models\MovimentacaoItem;
use App\Models\NotaFiscal;
use App\Models\NotificacaoSistema;
use App\Models\Servico;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DadosTesteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Contém apenas um registro de exemplo para cada entidade essencial,
     * evitando sobrecarga no deploy e prevenindo duplicação de dados.
     * Os perfis de Usuários e Monitores são mantidos exclusivamente em
     * suas respectivas seeders (UserSeeder e MonitorSeeder).
     */
    public function run(): void
    {
        // 1. Garante a existência dos perfis caso ainda não tenham sido semeados
        if (!User::exists()) {
            $this->call(UserSeeder::class);
        }

        if (!Monitor::exists()) {
            $this->call(MonitorSeeder::class);
        }

        $admin = User::first();
        $monitor = Monitor::first();

        // 2. Item do Inventário (1 registro)
        $item = Item::withTrashed()->firstOrNew(['patrimonio' => 'PAT-MKR-001']);
        if ($item->trashed()) {
            $item->restore();
        }
        $item->fill([
            'nome' => 'Impressora 3D Creality Ender 3 V3',
            'categoria' => 'maquina',
            'quantidade' => 4,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
            'descricao' => 'Impressora FDM com volume de impressão 220x220x250mm, nivelamento automático.',
        ])->save();

        // 3. Vitrine do Laboratório (1 registro)
        $vitrine = LaboratorioItem::withTrashed()->firstOrNew(['inventario_id' => $item->id]);
        if ($vitrine->trashed()) {
            $vitrine->restore();
        }
        $vitrine->fill([
            'especificacoes_tecnicas' => "• Tecnologia: FDM (Fused Deposition Modeling)\n• Volume útil: 220 x 220 x 250 mm\n• Materiais suportados: PLA, PETG, TPU\n• Velocidade máxima: 500 mm/s",
            'imagem_path' => null,
        ])->save();

        // 4. Serviço do Laboratório (1 registro)
        $servico = Servico::withTrashed()->firstOrNew(['nome' => 'Impressão 3D e Prototipagem Rápida']);
        if ($servico->trashed()) {
            $servico->restore();
        }
        $servico->fill([
            'tipo' => 'Prototipagem',
            'descricao' => 'Impressão de peças tridimensionais a partir de modelos STL para projetos de pesquisa, TCCs e extensão.',
            'imagem_path' => null,
        ])->save();

        // 5. Evento (1 registro)
        $evento = Evento::withTrashed()->firstOrNew(['titulo' => 'Workshop de Introdução à Modelagem e Impressão 3D']);
        if ($evento->trashed()) {
            $evento->restore();
        }
        $evento->fill([
            'subtitulo' => 'Aprenda Fusion 360 e opere as impressoras do IFMaker',
            'tipo' => 'treinamento',
            'descricao' => 'Treinamento prático voltado para alunos e servidores da comunidade acadêmica interessados em manufatura aditiva.',
            'data_inicio' => Carbon::now()->addDays(5)->setHour(14)->setMinute(0),
            'data_fim' => Carbon::now()->addDays(5)->setHour(18)->setMinute(0),
            'local' => 'Espaço Maker — Bloco Central',
            'responsavel' => 'Coordenadoria IFMaker',
            'status' => 'inscricoes_abertas',
            'link_externo' => 'https://suap.ifg.edu.br',
        ])->save();

        // 6. Conquista (1 registro)
        $conquista = Conquista::withTrashed()->firstOrNew(['titulo' => '1º Lugar na Feira Estadual de Inovação e Robótica']);
        if ($conquista->trashed()) {
            $conquista->restore();
        }
        $conquista->fill([
            'descricao' => 'Alunos do projeto de robótica do IFMaker conquistaram o primeiro lugar com o projeto de esteira seletora automatizada.',
            'link' => 'https://ifg.edu.br/noticias',
            'imagem' => null,
        ])->save();

        // 7. Empréstimo (1 registro)
        $emprestimo = Emprestimo::withTrashed()->firstOrNew([
            'aluno_matricula' => '202401001',
            'item_id' => $item->id,
        ]);
        if ($emprestimo->trashed()) {
            $emprestimo->restore();
        }
        $emprestimo->fill([
            'aluno_nome' => 'Lucas Gabriel Ribeiro',
            'quantidade' => 1,
            'status' => 'pendente',
            'solicitante_id' => $monitor?->id,
            'solicitante_type' => Monitor::class,
            'data_emissao' => Carbon::now()->subHours(3),
            'data_devolucao' => Carbon::now()->addDays(2),
            'motivo' => 'Desenvolvimento de protótipo para projeto acadêmico.',
        ])->save();

        // 8. Nota Fiscal (1 registro)
        $nota = NotaFiscal::firstOrNew(['numero' => 'NF-2026-00451']);
        $nota->fill([
            'chave_acesso' => '52260100000000000000550010000004511000000451',
            'fornecedor' => 'Creality do Brasil Comércio de Eletrônicos Ltda',
            'valor' => 4500.00,
            'data_emissao' => Carbon::now()->subMonths(3),
            'data_expiracao' => Carbon::now()->addMonths(9),
            'status' => 'ativa',
            'observacoes' => 'Aquisição de impressoras 3D via pregão eletrônico IFG.',
        ])->save();
        $nota->itens()->syncWithoutDetaching([$item->id]);

        // 9. Histórico de Movimentação (1 registro)
        MovimentacaoItem::firstOrCreate(
            ['patrimonio' => $item->patrimonio, 'tipo' => 'cadastro_item'],
            [
                'item_id' => $item->id,
                'item_nome' => $item->nome,
                'descricao' => 'Item cadastrado no inventário do laboratório.',
                'dados_novos' => [
                    'nome' => $item->nome,
                    'patrimonio' => $item->patrimonio,
                    'quantidade' => $item->quantidade,
                    'categoria' => $item->categoria,
                ],
                'usuario_nome' => $admin?->name ?? 'Administrador IFMaker',
            ]
        );

        // 10. Notificação do Sistema (1 registro)
        if ($admin) {
            NotificacaoSistema::firstOrCreate(
                ['titulo' => 'Novo empréstimo pendente'],
                [
                    'user_id' => $admin->id,
                    'tipo' => 'info',
                    'mensagem' => 'Lucas Gabriel Ribeiro solicitou 1 Impressora 3D Creality Ender 3 V3.',
                    'created_at' => Carbon::now()->subHours(1),
                ]
            );
        }
    }
}
