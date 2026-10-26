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
use Illuminate\Support\Facades\Hash;

class DadosTesteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Usuários Administradores
        $admin = User::withTrashed()->firstOrNew(['email' => 'admin@ifmaker.com']);
        if ($admin->trashed()) {
            $admin->restore();
        }
        $admin->fill([
            'name' => 'Coordenador IFMaker',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ])->save();

        $prof = User::withTrashed()->firstOrNew(['email' => 'professor@ifmaker.com']);
        if ($prof->trashed()) {
            $prof->restore();
        }
        $prof->fill([
            'name' => 'Prof. Carlos Eduardo',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ])->save();

        // 2. Monitores
        $monitor1 = Monitor::withTrashed()->firstOrNew(['matricula' => 'MON-001']);
        if ($monitor1->trashed()) {
            $monitor1->restore();
        }
        $monitor1->fill([
            'nome' => 'Monitor João Silva',
            'email' => 'joao.monitor@example.com',
            'senha' => Hash::make('password123'),
            'status' => true,
            'email_verified_at' => now(),
        ])->save();

        $monitor2 = Monitor::withTrashed()->firstOrNew(['matricula' => 'MON-002']);
        if ($monitor2->trashed()) {
            $monitor2->restore();
        }
        $monitor2->fill([
            'nome' => 'Monitora Ana Costa',
            'email' => 'ana.monitor@example.com',
            'senha' => Hash::make('password123'),
            'status' => true,
            'email_verified_at' => now(),
        ])->save();

        // 3. Itens do Inventário
        $itemImpressora = Item::withTrashed()->firstOrNew(['patrimonio' => 'PAT-MKR-001']);
        if ($itemImpressora->trashed()) {
            $itemImpressora->restore();
        }
        $itemImpressora->fill([
            'nome' => 'Impressora 3D Creality Ender 3 V3',
            'categoria' => 'maquina',
            'quantidade' => 4,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
            'descricao' => 'Impressora FDM com volume de impressão 220x220x250mm, nivelamento automático.',
        ])->save();

        $itemLaser = Item::withTrashed()->firstOrNew(['patrimonio' => 'PAT-MKR-002']);
        if ($itemLaser->trashed()) {
            $itemLaser->restore();
        }
        $itemLaser->fill([
            'nome' => 'Cortadora a Laser CO2 60W CNC',
            'categoria' => 'maquina',
            'quantidade' => 1,
            'ativo' => 'ativo',
            'disponibilidade' => 'exclusivo para uso local',
            'descricao' => 'Máquina de corte e gravação a laser para acrílico, MDF e madeira com área 600x400mm.',
        ])->save();

        $itemOsciloscopio = Item::withTrashed()->firstOrNew(['patrimonio' => 'PAT-MKR-003']);
        if ($itemOsciloscopio->trashed()) {
            $itemOsciloscopio->restore();
        }
        $itemOsciloscopio->fill([
            'nome' => 'Osciloscópio Digital Tektronix 100MHz',
            'categoria' => 'maquina',
            'quantidade' => 2,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
            'descricao' => 'Osciloscópio de bancada com 2 canais, amostragem de 1GS/s para análise de circuitos.',
        ])->save();

        $itemSolda = Item::withTrashed()->firstOrNew(['patrimonio' => 'PAT-MKR-004']);
        if ($itemSolda->trashed()) {
            $itemSolda->restore();
        }
        $itemSolda->fill([
            'nome' => 'Estação de Solda e Retrabalho SMD',
            'categoria' => 'ferramenta',
            'quantidade' => 3,
            'ativo' => 'manutenção',
            'disponibilidade' => 'disponivel',
            'descricao' => 'Estação com controle de temperatura digital e soprador de ar quente.',
        ])->save();

        $itemArduino = Item::withTrashed()->firstOrNew(['patrimonio' => 'PAT-MKR-005']);
        if ($itemArduino->trashed()) {
            $itemArduino->restore();
        }
        $itemArduino->fill([
            'nome' => 'Kit Didático Arduino Uno R3 com Sensores',
            'categoria' => 'componente',
            'quantidade' => 15,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
            'descricao' => 'Kit para prototipagem de robótica e internet das coisas contendo sensores e jumpers.',
        ])->save();

        $itemFilamento = Item::withTrashed()->firstOrNew(['nome' => 'Filamento PLA Preto 1.75mm 1Kg']);
        if ($itemFilamento->trashed()) {
            $itemFilamento->restore();
        }
        $itemFilamento->fill([
            'patrimonio' => null,
            'categoria' => 'insumo',
            'quantidade' => 8,
            'ativo' => 'ativo',
            'disponibilidade' => 'disponivel',
            'descricao' => 'Insumo biodegradável para impressoras 3D FDM.',
        ])->save();

        // 4. Vitrine do Laboratório (Equipamentos Públicos)
        $vitrine1 = LaboratorioItem::withTrashed()->firstOrNew(['inventario_id' => $itemImpressora->id]);
        if ($vitrine1->trashed()) {
            $vitrine1->restore();
        }
        $vitrine1->fill([
            'especificacoes_tecnicas' => "• Tecnologia: FDM (Fused Deposition Modeling)\n• Volume útil: 220 x 220 x 250 mm\n• Materiais suportados: PLA, PETG, TPU\n• Velocidade máxima: 500 mm/s",
            'imagem_path' => null,
        ])->save();

        $vitrine2 = LaboratorioItem::withTrashed()->firstOrNew(['inventario_id' => $itemLaser->id]);
        if ($vitrine2->trashed()) {
            $vitrine2->restore();
        }
        $vitrine2->fill([
            'especificacoes_tecnicas' => "• Potência do laser: Tubo CO2 60W\n• Área de trabalho: 600 x 400 mm\n• Materiais para corte: MDF até 6mm, Acrílico até 8mm, EVA, Papelão\n• Chiller de refrigeração e exaustor dedicados",
            'imagem_path' => null,
        ])->save();

        // 5. Serviços do Laboratório
        $servicos = [
            [
                'nome' => 'Impressão 3D e Prototipagem Rápida',
                'tipo' => 'Prototipagem',
                'descricao' => 'Impressão de peças tridimensionais a partir de modelos STL para projetos de pesquisa, TCCs e extensão.',
            ],
            [
                'nome' => 'Corte a Laser e Gravação CNC',
                'tipo' => 'Usinagem CNC',
                'descricao' => 'Corte de precisão milimétrica e gravação de painéis e gabinetes em acrílico, madeira e materiais orgânicos.',
            ],
            [
                'nome' => 'Laboratório de Eletrônica e Soldagem',
                'tipo' => 'Eletrônica',
                'descricao' => 'Bancadas equipadas com fontes de alimentação ajustáveis, osciloscópios e estações de solda para montagem de circuitos.',
            ],
        ];

        foreach ($servicos as $s) {
            $servico = Servico::withTrashed()->firstOrNew(['nome' => $s['nome']]);
            if ($servico->trashed()) {
                $servico->restore();
            }
            $servico->fill([
                'tipo' => $s['tipo'],
                'descricao' => $s['descricao'],
                'imagem_path' => null,
            ])->save();
        }

        // 6. Eventos
        $eventos = [
            [
                'titulo' => 'Workshop de Introdução à Modelagem e Impressão 3D',
                'subtitulo' => 'Aprenda Fusion 360 e opere as impressoras do IFMaker',
                'tipo' => 'treinamento',
                'descricao' => 'Treinamento prático voltado para alunos e servidores da comunidade acadêmica interessados em manufatura aditiva.',
                'data_inicio' => Carbon::now()->addDays(5)->setHour(14)->setMinute(0),
                'data_fim' => Carbon::now()->addDays(5)->setHour(18)->setMinute(0),
                'local' => 'Espaço Maker — Bloco Central',
                'responsavel' => 'Coordenadoria IFMaker',
                'status' => 'inscricoes_abertas',
                'link_externo' => 'https://suap.ifg.edu.br',
            ],
            [
                'titulo' => 'Maratona Maker de Robótica Aplicada 2026',
                'subtitulo' => 'Desenvolvimento intensivo de soluções robóticas para sustentabilidade',
                'tipo' => 'reserva',
                'descricao' => 'Hackathon de 48 horas de desenvolvimento de projetos integrados de hardware e software.',
                'data_inicio' => Carbon::now()->addDays(15)->setHour(8)->setMinute(30),
                'data_fim' => Carbon::now()->addDays(17)->setHour(18)->setMinute(0),
                'local' => 'Laboratório Maker e Auditório',
                'responsavel' => 'Prof. Carlos Eduardo',
                'status' => 'em_breve',
                'link_externo' => 'https://ifg.edu.br/ifmaker',
            ],
            [
                'titulo' => 'Semana de Ciência e Inovação Tecnológica',
                'subtitulo' => 'Apresentação dos projetos desenvolvidos no laboratório',
                'tipo' => 'inventario',
                'descricao' => 'Mostra aberta à comunidade externa de protótipos e equipamentos interativos.',
                'data_inicio' => Carbon::now()->subDays(20)->setHour(9)->setMinute(0),
                'data_fim' => Carbon::now()->subDays(18)->setHour(17)->setMinute(0),
                'local' => 'Hall Principal do Câmpus',
                'responsavel' => 'Comissão IFMaker',
                'status' => 'encerrado',
                'link_externo' => null,
            ],
        ];

        foreach ($eventos as $e) {
            $evento = Evento::withTrashed()->firstOrNew(['titulo' => $e['titulo']]);
            if ($evento->trashed()) {
                $evento->restore();
            }
            $evento->fill($e)->save();
        }

        // 7. Conquistas
        $conquistas = [
            [
                'titulo' => '1º Lugar na Feira Estadual de Inovação e Robótica',
                'descricao' => 'Alunos do projeto de robótica do IFMaker conquistaram o primeiro lugar com o projeto de esteira seletora automatizada.',
                'link' => 'https://ifg.edu.br/noticias',
            ],
            [
                'titulo' => 'Selo de Reconhecimento Laboratório Maker Modelo',
                'descricao' => 'O laboratório IFMaker recebeu a certificação da rede federal por boas práticas de gestão de patrimônio e suporte discente.',
                'link' => 'https://ifg.edu.br/ifmaker',
            ],
        ];

        foreach ($conquistas as $c) {
            $conquista = Conquista::withTrashed()->firstOrNew(['titulo' => $c['titulo']]);
            if ($conquista->trashed()) {
                $conquista->restore();
            }
            $conquista->fill([
                'descricao' => $c['descricao'],
                'link' => $c['link'],
                'imagem' => null,
            ])->save();
        }

        // 8. Empréstimos
        $emprestimos = [
            [
                'identificador' => ['aluno_matricula' => '202401001', 'item_id' => $itemArduino->id],
                'dados' => [
                    'aluno_nome' => 'Lucas Gabriel Ribeiro',
                    'quantidade' => 2,
                    'status' => 'pendente',
                    'solicitante_id' => $monitor1->id,
                    'solicitante_type' => Monitor::class,
                    'data_emissao' => Carbon::now()->subHours(3),
                    'data_devolucao' => Carbon::now()->addDays(2),
                    'motivo' => 'Desenvolvimento do protótipo da disciplina de Microcontroladores.',
                ],
            ],
            [
                'identificador' => ['aluno_matricula' => '202401002', 'item_id' => $itemOsciloscopio->id],
                'dados' => [
                    'aluno_nome' => 'Beatriz Mendes Rocha',
                    'quantidade' => 1,
                    'status' => 'aprovado',
                    'solicitante_id' => $monitor2->id,
                    'solicitante_type' => Monitor::class,
                    'data_emissao' => Carbon::now()->subDays(1),
                    'data_devolucao' => Carbon::now()->addDays(3),
                    'motivo' => 'Análise de sinal PWM para projeto de pesquisa.',
                ],
            ],
            [
                'identificador' => ['aluno_matricula' => '202401003', 'item_id' => $itemImpressora->id],
                'dados' => [
                    'aluno_nome' => 'Rodrigo Ferreira Lima',
                    'quantidade' => 1,
                    'status' => 'aprovado',
                    'solicitante_id' => $monitor1->id,
                    'solicitante_type' => Monitor::class,
                    'data_emissao' => Carbon::now()->subDays(8),
                    'data_devolucao' => Carbon::now()->subDays(1),
                    'motivo' => 'Impressão dos componentes de suporte para o TCC.',
                ],
            ],
            [
                'identificador' => ['aluno_matricula' => '202401004', 'item_id' => $itemArduino->id],
                'dados' => [
                    'aluno_nome' => 'Camila Albuquerque',
                    'quantidade' => 1,
                    'status' => 'devolvido',
                    'solicitante_id' => $monitor2->id,
                    'solicitante_type' => Monitor::class,
                    'data_emissao' => Carbon::now()->subDays(15),
                    'data_devolucao' => Carbon::now()->subDays(10),
                    'data_devolucao_real' => Carbon::now()->subDays(10),
                    'motivo' => 'Aulas de automação industrial.',
                ],
            ],
        ];

        foreach ($emprestimos as $emp) {
            $emprestimo = Emprestimo::withTrashed()->firstOrNew($emp['identificador']);
            if ($emprestimo->trashed()) {
                $emprestimo->restore();
            }
            $emprestimo->fill($emp['dados'])->save();
        }

        // 9. Notas Fiscais
        $nota1 = NotaFiscal::firstOrNew(['numero' => 'NF-2026-00451']);
        $nota1->fill([
            'chave_acesso' => '52260100000000000000550010000004511000000451',
            'fornecedor' => 'Creality do Brasil Comércio de Eletrônicos Ltda',
            'valor' => 4500.00,
            'data_emissao' => Carbon::now()->subMonths(3),
            'data_expiracao' => Carbon::now()->addMonths(9),
            'status' => 'ativa',
            'observacoes' => 'Aquisição de impressoras 3D via pregão eletrônico IFG.',
        ])->save();
        $nota1->itens()->syncWithoutDetaching([$itemImpressora->id]);

        $nota2 = NotaFiscal::firstOrNew(['numero' => 'NF-2026-00892']);
        $nota2->fill([
            'chave_acesso' => '52260200000000000000550010000008921000000892',
            'fornecedor' => 'Minipa Ferramentas e Instrumentos de Medição',
            'valor' => 6200.00,
            'data_emissao' => Carbon::now()->subMonths(2),
            'data_expiracao' => Carbon::now()->addMonths(10),
            'status' => 'ativa',
            'observacoes' => 'Osciloscópios e estações de solda para bancadas didáticas.',
        ])->save();
        $nota2->itens()->syncWithoutDetaching([$itemOsciloscopio->id, $itemSolda->id]);

        // 10. Histórico de Movimentações (para o Relatório do Inventário)
        MovimentacaoItem::firstOrCreate(
            ['patrimonio' => $itemImpressora->patrimonio, 'tipo' => 'cadastro_item'],
            [
                'item_id' => $itemImpressora->id,
                'item_nome' => $itemImpressora->nome,
                'descricao' => 'Item cadastrado no inventário do laboratório.',
                'dados_novos' => [
                    'nome' => $itemImpressora->nome,
                    'patrimonio' => $itemImpressora->patrimonio,
                    'quantidade' => $itemImpressora->quantidade,
                    'categoria' => $itemImpressora->categoria,
                ],
                'usuario_nome' => 'Administrador IFMaker',
            ]
        );

        MovimentacaoItem::firstOrCreate(
            ['patrimonio' => $itemLaser->patrimonio, 'tipo' => 'cadastro_item'],
            [
                'item_id' => $itemLaser->id,
                'item_nome' => $itemLaser->nome,
                'descricao' => 'Equipamento de corte e gravação a laser adicionado ao inventário.',
                'dados_novos' => [
                    'nome' => $itemLaser->nome,
                    'patrimonio' => $itemLaser->patrimonio,
                    'quantidade' => $itemLaser->quantidade,
                    'categoria' => $itemLaser->categoria,
                ],
                'usuario_nome' => 'Administrador IFMaker',
            ]
        );

        // 11. Notificações do Sistema (para o componente da Topbar)
        NotificacaoSistema::firstOrCreate(
            ['titulo' => 'Empréstimo em atraso detectado'],
            [
                'user_id' => $admin->id,
                'tipo' => 'warning',
                'mensagem' => 'O empréstimo da Impressora 3D para Rodrigo Ferreira Lima venceu ontem.',
                'created_at' => Carbon::now()->subHours(2),
            ]
        );

        NotificacaoSistema::firstOrCreate(
            ['titulo' => 'Novo empréstimo pendente'],
            [
                'user_id' => $admin->id,
                'tipo' => 'info',
                'mensagem' => 'Lucas Gabriel Ribeiro solicitou 2 Kits Didáticos Arduino Uno R3.',
                'created_at' => Carbon::now()->subHours(1),
            ]
        );
    }
}
