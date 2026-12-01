<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Alunos</title>
    <style>
        @page {
            margin: 20px 25px 45px;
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
            font-size: 18px;
            margin-bottom: 15px;
            color: #3D2F2F;
        }
 
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
 
        th, td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: left;
            word-wrap: break-word;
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
 
        th:nth-child(1), td:nth-child(1) { width: 22%; }
        th:nth-child(2), td:nth-child(2) { width: 14%; }
        th:nth-child(3), td:nth-child(3) { width: 18%; }
        th:nth-child(4), td:nth-child(4) { width: 10%; }
        th:nth-child(5), td:nth-child(5) { width: 9%;  }
        th:nth-child(6), td:nth-child(6) { width: 9%;  }
        th:nth-child(7), td:nth-child(7) { width: 9%;  }
        th:nth-child(8), td:nth-child(8) { width: 9%;  }
 
        table.com-ranking th:nth-child(1), table.com-ranking td:nth-child(1) { width: 19%; }
        table.com-ranking th:nth-child(2), table.com-ranking td:nth-child(2) { width: 12%; }
        table.com-ranking th:nth-child(3), table.com-ranking td:nth-child(3) { width: 16%; }
        table.com-ranking th:nth-child(4), table.com-ranking td:nth-child(4) { width: 9%;  }
        table.com-ranking th:nth-child(5), table.com-ranking td:nth-child(5) { width: 8%;  }
        table.com-ranking th:nth-child(6), table.com-ranking td:nth-child(6) { width: 8%;  }
        table.com-ranking th:nth-child(7), table.com-ranking td:nth-child(7) { width: 10%; }
        table.com-ranking th:nth-child(8), table.com-ranking td:nth-child(8) { width: 9%;  }
        table.com-ranking th:nth-child(9), table.com-ranking td:nth-child(9) { width: 9%;  }
 
        .filtros {
            border: 1px solid #ddd;
            border-left: 4px solid #3D2F2F;
            background-color: #f9f7f7;
            padding: 7px 10px;
            margin: 0 0 14px;
            font-size: 10px;
            color: #444;
        }
 
        .filtros .titulo {
            font-weight: bold;
            color: #3D2F2F;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-right: 6px;
        }
 
        .filtros .item {
            display: inline-block;
            margin-right: 14px;
        }
 
        .filtros .nota {
            margin-top: 4px;
            font-size: 9px;
            color: #777;
        }
 
        .footer {
            position: fixed;
            bottom: -30px;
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
        $dataInicio = $dataInicio ?? null;
        $dataFim = $dataFim ?? null;
        $ordenarPorEmprestimos = $ordenarPorEmprestimos ?? false;
        $turma = $turma ?? null;
 
        $filtrosAplicados = [];
 
        if ($turma) {
            $filtrosAplicados['Turma'] = $turma->nome_turma;
        }
 
        if ($dataInicio || $dataFim) {
            $de = $dataInicio ? \Illuminate\Support\Carbon::parse($dataInicio)->format('d/m/Y') : 'início';
            $ate = $dataFim ? \Illuminate\Support\Carbon::parse($dataFim)->format('d/m/Y') : 'hoje';
 
            $filtrosAplicados['Período dos empréstimos'] = "de {$de} a {$ate}";
        }
 
        if ($ordenarPorEmprestimos) {
            $filtrosAplicados['Ordenação'] = 'mais empréstimos devolvidos';
        }
 
        foreach (($filtros ?? []) as $rotulo => $valor) {
            if (filled($valor)) {
                $filtrosAplicados[$rotulo] = $valor;
            }
        }
 
        $somenteDevolvidos = $ordenarPorEmprestimos;
    @endphp
 
    <div class="footer">
        Página <span class="pagina"></span>
    </div>
 
    <h1>
        Relatório de Alunos
        @if ($ordenarPorEmprestimos)
            — Mais empréstimos devolvidos
        @endif
    </h1>
 
    @if (count($filtrosAplicados) > 0)
        <div class="filtros">
            <span class="titulo">Filtros aplicados:</span>
            @foreach ($filtrosAplicados as $rotulo => $valor)
                <span class="item"><strong>{{ $rotulo }}:</strong> {{ $valor }}</span>
            @endforeach
 
            @if ($somenteDevolvidos)
                <div class="nota">Considera somente empréstimos já devolvidos, com ou sem atraso.</div>
            @endif
        </div>
    @endif
 
    <table @class(['com-ranking' => $ordenarPorEmprestimos])>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Contato</th>
                <th>Turma</th>
                <th>Turno</th>
                <th>Ano</th>
                <th>Empréstimos</th>
                <th>Devoluções</th>
                @if ($ordenarPorEmprestimos)
                    <th>{{ ($dataInicio || $dataFim) ? 'Devolvidos no período' : 'Devolvidos (histórico)' }}</th>
                @endif
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($alunos as $aluno)
                <tr>
                    <td>{{ $aluno->nome }}</td>
                    <td>{{ $aluno->contato ?? 'N/A' }}</td>
                    <td>{{ $aluno->turma?->nome_turma ?? 'Sem Turma' }}</td>
                    <td>{{ $aluno->turma?->turno_turma ?? 'N/A' }}</td>
                    <td>{{ $aluno->turma?->ano_turma ?? 'N/A' }}</td>
                    <td>{{ $aluno->emprestimos_periodo ?? $aluno->emprestimos_total }}</td>
                    <td>{{ $aluno->devolucoes_total }}</td>
<<<<<<< HEAD
                    @if ($ordenarPorEmprestimos)
                        <td>{{ $aluno->emprestimos_periodo }}</td>
                    @endif
=======
>>>>>>> 958bf63b4bf321af49f0ceeb275750514f8e8a42
                    <td>{{ $aluno->statusLabel }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
 