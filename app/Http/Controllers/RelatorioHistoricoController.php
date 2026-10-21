<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Emprestimo;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;
use App\Models\Item;
use App\Models\MovimentacaoItem;


class RelatorioHistoricoController extends Controller
{
     public function gerar(Request $request)
    {
        $filtros = $request->validate([
            'data_inicial' => ['nullable', 'date_format:Y-m-d'],
            'data_final' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:data_inicial',
            ],
            'tipo' => [
                'nullable',
                Rule::in([
                    'todos',
                    'emprestimo',
                    'devolucao',
                    'perda',
                    'troca',
                    'cadastro_item',
                    'edicao_item',
                    'exclusao_item',
                ]),
            ],
            'item_id' => [
                'nullable',
                'integer',
                'exists:itens,id',
            ],
        ]);

        $inicio = $filtros['data_inicial'] ?? null;
        $fim = $filtros['data_final'] ?? null;
        $tipo = $filtros['tipo'] ?? 'todos';
        $itemId = $filtros['item_id'] ?? null;

        
        $queryEmprestimos = Emprestimo::query()
            ->with(['item', 'itemSubstituto', 'solicitante']);

        if ($itemId) {
            $queryEmprestimos->where(function (Builder $q) use ($itemId) {
                $q->where('item_id', $itemId)
                    ->orWhere('item_substituto_id', $itemId);
            });
        }

        $aplicarPeriodo = function (
            Builder $q,
            string $coluna
        ) use ($inicio, $fim): void {
            if ($inicio) {
                $q->whereDate($coluna, '>=', $inicio);
            }

            if ($fim) {
                $q->whereDate($coluna, '<=', $fim);
            }
        };

        if ($tipo === 'emprestimo') {
            $aplicarPeriodo($queryEmprestimos, 'data_emissao');

            $queryEmprestimos->whereIn(
                'status',
                ['aprovado', 'devolvido']
            );
        } elseif ($tipo === 'devolucao') {
            $queryEmprestimos->where('status', 'devolvido');
            $aplicarPeriodo(
                $queryEmprestimos,
                'data_devolucao_real'
            );
        } elseif ($tipo === 'perda') {
            $queryEmprestimos
                ->where('status', 'devolvido')
                ->where('quantidade_perdida', '>', 0);

            $aplicarPeriodo(
                $queryEmprestimos,
                'data_devolucao_real'
            );
        } elseif ($tipo === 'troca') {
            $queryEmprestimos
                ->where('status', 'devolvido')
                ->where('tipo_devolucao', 'troca');

            $aplicarPeriodo(
                $queryEmprestimos,
                'data_devolucao_real'
            );
        } elseif (in_array($tipo, [
            'cadastro_item',
            'edicao_item',
            'exclusao_item',
        ], true)) {
            $queryEmprestimos->whereRaw('1 = 0');
        } elseif ($inicio || $fim) {
            $queryEmprestimos->where(function (Builder $q) use (
                $aplicarPeriodo
            ) {
                $q->where(function (Builder $sub) use (
                    $aplicarPeriodo
                ) {
                    $aplicarPeriodo($sub, 'data_emissao');
                })->orWhere(function (Builder $sub) use (
                    $aplicarPeriodo
                ) {
                    $sub->whereNotNull('data_devolucao_real');
                    $aplicarPeriodo($sub, 'data_devolucao_real');
                });
            });
        }

        $emprestimos = $queryEmprestimos->get();

     
        $queryItens = MovimentacaoItem::query();

        if ($itemId) {
            $itemSelecionado = Item::findOrFail($itemId);

            $queryItens->where(function (Builder $q) use (
                $itemId,
                $itemSelecionado
            ) {
                $q->where('item_id', $itemId);

                
                if ($itemSelecionado->patrimonio) {
                    $q->orWhere(
                        'patrimonio',
                        $itemSelecionado->patrimonio
                    );
                }
            });
        }

        if ($inicio) {
            $queryItens->whereDate('created_at', '>=', $inicio);
        }

        if ($fim) {
            $queryItens->whereDate('created_at', '<=', $fim);
        }

        if (in_array($tipo, [
            'cadastro_item',
            'edicao_item',
            'exclusao_item',
        ], true)) {
            $queryItens->where('tipo', $tipo);
        } elseif ($tipo !== 'todos') {
          
            $queryItens->whereRaw('1 = 0');
        }

        $movimentacoesItens = $queryItens->get();

        $normalizarDados = function ($dados): array {
            if (is_string($dados)) {
                $dados = json_decode($dados, true);
            }

            return is_array($dados) ? $dados : [];
        };

        $formatarValor = function ($valor): string {
            if ($valor === null || $valor === '') {
                return '—';
            }

            if (is_bool($valor)) {
                return $valor ? 'Sim' : 'Não';
            }

            if (is_array($valor)) {
                return json_encode(
                    $valor,
                    JSON_UNESCAPED_UNICODE
                        | JSON_UNESCAPED_SLASHES
                ) ?: '—';
            }

            return (string) $valor;
        };

        $rotulosCampos = [
            'nome' => 'Nome',
            'patrimonio' => 'Patrimônio',
            'categoria' => 'Categoria',
            'quantidade' => 'Quantidade',
            'descricao' => 'Descrição',
            'localizacao' => 'Localização',
            'estado' => 'Estado',
            'marca' => 'Marca',
            'modelo' => 'Modelo',
            'numero_serie' => 'Número de série',
            'valor' => 'Valor',
            'data_aquisicao' => 'Data de aquisição',
            'observacoes' => 'Observações',
        ];

        $camposIgnorados = [
            'id',
            'created_at',
            'updated_at',
            'deleted_at',
        ];

       
        $registrosEmprestimos = $emprestimos->map(
            function ($emprestimo) {
                $detalhes = 'Aluno: '
                    . ($emprestimo->aluno_nome ?? 'Não informado')
                    . ' | Matrícula: '
                    . ($emprestimo->aluno_matricula ?? '—');

                if ($emprestimo->itemSubstituto) {
                    $detalhes .= ' | Substituto: '
                        . $emprestimo->itemSubstituto->nome;
                }

                if ($emprestimo->quantidade_perdida > 0) {
                    $detalhes .= ' | Quantidade perdida: '
                        . $emprestimo->quantidade_perdida;
                }

                return (object) [
                    'data' => $emprestimo->data_emissao,
                    'tipo' => 'emprestimo',
                    'tipo_label' => 'Empréstimo',
                    'item_nome' => $emprestimo->item?->nome
                        ?? 'Item não disponível',
                    'patrimonio' => $emprestimo->item?->patrimonio
                        ?? '—',
                    'descricao' => $detalhes,
                    'quantidade' => $emprestimo->quantidade ?? '—',
                    'status' => $emprestimo->status ?? '—',
                    'responsavel' => $emprestimo->solicitante?->name
                        ?? $emprestimo->solicitante?->nome
                        ?? 'Não identificado',
                ];
            }
        );

        $registrosItens = $movimentacoesItens->map(
        function (MovimentacaoItem $movimentacao) use (
            $normalizarDados,
            $formatarValor,
            $rotulosCampos,
            $camposIgnorados
        ) {
            $tipos = [
                'cadastro_item' => 'Cadastro de item',
                'edicao_item' => 'Edição de item',
                'exclusao_item' => 'Exclusão de item',
            ];

            $anteriores = $normalizarDados(
                $movimentacao->dados_anteriores
            );

            $novos = $normalizarDados(
                $movimentacao->dados_novos
            );

            $campos = array_unique(array_merge(
                array_keys($anteriores),
                array_keys($novos)
            ));

            $detalhes = collect($campos)
                ->reject(fn ($campo) => in_array(
                    $campo,
                    $camposIgnorados,
                    true
                ))
                ->map(function ($campo) use (
                    $anteriores,
                    $novos,
                    $rotulosCampos,
                    $formatarValor
                ) {
                    return [
                        'campo' => $rotulosCampos[$campo]
                            ?? ucfirst(str_replace('_', ' ', $campo)),

                        'anterior' => array_key_exists(
                            $campo,
                            $anteriores
                        )
                            ? $formatarValor($anteriores[$campo])
                            : '—',

                        'novo' => array_key_exists($campo, $novos)
                            ? $formatarValor($novos[$campo])
                            : '—',
                    ];
                })
                ->values()
                ->all();

            return (object) [
                'data' => $movimentacao->created_at,

                'tipo' => $movimentacao->tipo,

                'tipo_label' => $tipos[$movimentacao->tipo]
                    ?? ucfirst(str_replace(
                        '_',
                        ' ',
                        $movimentacao->tipo
                    )),

                'item_nome' => $movimentacao->item_nome,

                'patrimonio' => $movimentacao->patrimonio ?? '—',

                'descricao' => $movimentacao->descricao
                    ?? 'Sem descrição',

                'detalhes' => $detalhes,

                'quantidade' => '—',

                'status' => '—',

                'responsavel' => $movimentacao->usuario_nome
                    ?? 'Não identificado',
            ];
        }
    );

        
        
        $movimentacoes = $registrosEmprestimos
            ->concat($registrosItens)
            ->sortByDesc('data')
            ->values();

        
        $itemNome = $itemId
            ? Item::whereKey($itemId)->value('nome')
            : null;

        $tipoLabels = [
            'todos' => 'Todas as movimentações',
            'emprestimo' => 'Empréstimos',
            'devolucao' => 'Devoluções',
            'perda' => 'Perdas / avarias',
            'troca' => 'Trocas de itens',
            'cadastro_item' => 'Cadastro de itens',
            'edicao_item' => 'Edição de itens',
            'exclusao_item' => 'Exclusão de itens',
        ];

        $pdf = Pdf::loadView('pdf.historico', [
            'movimentacoes' => $movimentacoes,
            'filtros' => [
                'data_inicial' => $inicio,
                'data_final' => $fim,
                'tipo' => $tipo,
                'tipo_label' => $tipoLabels[$tipo]
                    ?? 'Todas as movimentações',
                'item_id' => $itemId,
                'item_nome' => $itemNome,
            ],
            'geradoEm' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download(
            'relatorio-historico-inventario-'
            . now()->format('Y-m-d_H-i-s')
            . '.pdf'
        );
    }
}
