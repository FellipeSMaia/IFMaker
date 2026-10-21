<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <style>
        @page {
            margin: 25px 28px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #1f2937;
        }

        .cabecalho {
            text-align: center;
            border-bottom: 2px solid #166534;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .cabecalho h1 {
            color: #166534;
            font-size: 19px;
            margin: 0 0 5px;
        }

        .cabecalho p {
            margin: 3px 0;
        }

        .filtros {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            padding: 10px;
            margin-bottom: 15px;
        }

        .filtros p {
            margin: 4px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #166534;
            color: white;
            font-weight: bold;
            text-align: left;
        }

        th, td {
            border: 1px solid #d1d5db;
            padding: 6px 5px;
            vertical-align: top;
            word-wrap: break-word;
        }

        tr {
            page-break-inside: avoid;
        }

        .secao-titulo {
            color: #166534;
            font-size: 12px;
            margin-top: 20px;
            margin-bottom: 8px;
        }

        .detalhe-registro {
            margin-bottom: 14px;
            page-break-inside: avoid;
        }

        .detalhe-cabecalho {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            padding: 8px;
            margin-bottom: 0;
        }

        .detalhe-cabecalho p {
            margin: 3px 0;
        }

        .tabela-detalhes th {
            background: #374151;
        }

        .sem-detalhes {
            color: #6b7280;
            font-style: italic;
        }

        .vazio {
            text-align: center;
            padding: 20px;
        }

        .rodape {
            margin-top: 15px;
            font-size: 8px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="cabecalho">
        <h1>IFMaker — Uruaçu</h1>
        <p>Relatório de movimentação do inventário</p>
        <p>Instituto Federal de Goiás</p>
    </div>

    <div class="filtros">
        <p>
            <strong>Tipo de relatório:</strong>
            {{ $filtros['tipo_label'] ?? 'Todas as movimentações' }}
        </p>

        <p>
            <strong>Período:</strong>
            {{ !empty($filtros['data_inicial'])
                ? \Carbon\Carbon::parse($filtros['data_inicial'])->format('d/m/Y')
                : 'Sem data inicial' }}
            até
            {{ !empty($filtros['data_final'])
                ? \Carbon\Carbon::parse($filtros['data_final'])->format('d/m/Y')
                : 'Sem data final' }}
        </p>

        <p>
            <strong>Item:</strong>
            {{ $filtros['item_nome'] ?? 'Inventário geral' }}
        </p>

        <p>
            <strong>Total de registros:</strong>
            {{ $movimentacoes->count() }}
        </p>

        <p>
            <strong>Gerado em:</strong>
            {{ $geradoEm->format('d/m/Y H:i') }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Tipo de movimentação</th>
                <th>Item</th>
                <th>Patrimônio</th>
                <th>Descrição</th>
                <th>Qtd.</th>
                <th>Status</th>
                <th>Responsável</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($movimentacoes as $movimentacao)
                <tr>
                    <td>
                        {{ $movimentacao->data
                            ? \Carbon\Carbon::parse($movimentacao->data)->format('d/m/Y H:i')
                            : '—' }}
                    </td>

                    <td>{{ $movimentacao->tipo_label }}</td>
                    <td>{{ $movimentacao->item_nome }}</td>
                    <td>{{ $movimentacao->patrimonio }}</td>
                    <td>{{ $movimentacao->descricao }}</td>
                    <td>{{ $movimentacao->quantidade }}</td>
                    <td>{{ $movimentacao->status }}</td>
                    <td>{{ $movimentacao->responsavel }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="vazio">
                        Nenhuma movimentação encontrada para os filtros selecionados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @php
        $movimentacoesAdministrativas = $movimentacoes->filter(
            fn ($movimentacao) => in_array(
                $movimentacao->tipo,
                ['cadastro_item', 'edicao_item', 'exclusao_item'],
                true
            )
        );
    @endphp

    @if ($movimentacoesAdministrativas->isNotEmpty())
        <h2 class="secao-titulo">
            Detalhamento das movimentações administrativas
        </h2>

        @foreach ($movimentacoesAdministrativas as $movimentacao)
            <div class="detalhe-registro">
                <div class="detalhe-cabecalho">
                    <p>
                        <strong>{{ $movimentacao->tipo_label }}</strong>
                    </p>

                    <p>
                        <strong>Item:</strong>
                        {{ $movimentacao->item_nome }}
                    </p>

                    <p>
                        <strong>Patrimônio:</strong>
                        {{ $movimentacao->patrimonio }}
                    </p>

                    <p>
                        <strong>Data:</strong>
                        {{ $movimentacao->data
                            ? \Carbon\Carbon::parse($movimentacao->data)->format('d/m/Y H:i')
                            : '—' }}
                    </p>

                    <p>
                        <strong>Responsável:</strong>
                        {{ $movimentacao->responsavel }}
                    </p>

                    <p>
                        <strong>Descrição:</strong>
                        {{ $movimentacao->descricao }}
                    </p>
                </div>

                @if (!empty($movimentacao->detalhes))
                    <table class="tabela-detalhes">
                        <thead>
                            <tr>
                                <th>Campo</th>
                                <th>Valor anterior</th>
                                <th>Valor novo</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($movimentacao->detalhes as $detalhe)
                                <tr>
                                    <td>{{ $detalhe['campo'] }}</td>
                                    <td>{{ $detalhe['anterior'] }}</td>
                                    <td>{{ $detalhe['novo'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="sem-detalhes">
                        Não há detalhes dos campos disponíveis para esta movimentação.
                    </p>
                @endif
            </div>
        @endforeach
    @endif

    <div class="rodape">
        Documento gerado automaticamente pelo sistema de inventário do IFMaker.
        Os dados refletem os registros disponíveis no banco no momento da emissão.
    </div>
</body>
</html>
