<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Empréstimos</title>

    <style>
        @page {
            margin: 30px 30px 55px;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            font-size: 20px;
            margin-bottom: 20px;
            color: #3D2F2F;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 7px 9px;
            text-align: left;
        }

        th {
            background-color: #3D2F2F;
            color: white;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .filtros,
        .resumo {
            border: 1px solid #ddd;
            border-left: 4px solid #3D2F2F;
            background-color: #f9f7f7;
            padding: 7px 10px;
            margin: 0 0 10px;
            font-size: 11px;
            color: #444;
        }

        .filtros .titulo {
            font-weight: bold;
            color: #3D2F2F;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-right: 6px;
        }

        .filtros .item,
        .resumo .item {
            display: inline-block;
            margin-right: 14px;
        }

        .footer {
            position: fixed;
            bottom: -35px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }

        .pagina:before {
            content: counter(page);
        }
    </style>
</head>
<body>
    @php
        $filtrosAplicados = [];

        if (filled($dataInicio) && filled($dataFim)) {
            $filtrosAplicados['Período'] = \Illuminate\Support\Carbon::parse($dataInicio)->format('d/m/Y')
                .' até '.\Illuminate\Support\Carbon::parse($dataFim)->format('d/m/Y');
        } elseif (filled($dataInicio)) {
            $filtrosAplicados['A partir de'] = \Illuminate\Support\Carbon::parse($dataInicio)->format('d/m/Y');
        } elseif (filled($dataFim)) {
            $filtrosAplicados['Até'] = \Illuminate\Support\Carbon::parse($dataFim)->format('d/m/Y');
        }

        $total = $emprestimos->count();
        $ativos = $emprestimos->filter(fn ($item) => ! $item->data_devolucao)->count();
        $atrasados = $emprestimos->filter(
            fn ($item) => ! $item->data_devolucao && $item->data_devolucao_prevista?->lt(today())
        )->count();
        $devolvidos = $emprestimos->filter(fn ($item) => (bool) $item->data_devolucao)->count();
    @endphp

    <div class="footer">
        Gerado em {{ date('d/m/Y H:i') }} &nbsp;|&nbsp; Página <span class="pagina"></span>
    </div>

    <h1>RELATÓRIO DE EMPRÉSTIMOS</h1>

    @if (count($filtrosAplicados) > 0)
        <div class="filtros">
            <span class="titulo">Filtros aplicados:</span>
            @foreach ($filtrosAplicados as $rotulo => $valor)
                <span class="item"><strong>{{ $rotulo }}:</strong> {{ $valor }}</span>
            @endforeach
        </div>
    @endif

    <div class="resumo">
        <span class="item"><strong>Total:</strong> {{ $total }}</span>
        <span class="item"><strong>Em andamento:</strong> {{ $ativos }}</span>
        <span class="item"><strong>Em atraso:</strong> {{ $atrasados }}</span>
        <span class="item"><strong>Devolvidos:</strong> {{ $devolvidos }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>Estudante</th>
                <th>Turma</th>
                <th>Livro</th>
                <th>Empréstimo</th>
                <th>Previsão</th>
                <th>Devolução</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($emprestimos as $registro)
                @php
                    $status = match ($registro->status) {
                        'No prazo' => 'Empréstimo ativo',
                        default => $registro->status,
                    };
                @endphp
                <tr>
                    <td>{{ $registro->aluno?->nome ?? '-' }}</td>
                    <td>{{ $registro->aluno?->turma?->nome_turma ?? '-' }}</td>
                    <td>{{ $registro->livro?->titulo ?? '-' }}</td>
                    <td>{{ $registro->data_emprestimo?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $registro->data_devolucao_prevista?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $registro->data_devolucao?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        {{ count($filtrosAplicados) > 0 ? 'Nenhum empréstimo encontrado para os filtros aplicados.' : 'Nenhum empréstimo cadastrado.' }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
