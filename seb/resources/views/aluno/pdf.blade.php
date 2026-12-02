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
        $turma = $turma ?? null;
        $filtrosAplicados = [];
 
        if ($turma) {
            $filtrosAplicados['Turma'] = $turma->nome_turma;
        }
 
        foreach (($filtros ?? []) as $rotulo => $valor) {
            if (filled($valor)) {
                $filtrosAplicados[$rotulo] = $valor;
            }
        }
    @endphp
 
    <div class="footer">
        Página <span class="pagina"></span>
    </div>
 
    <h1>Relatório de Alunos</h1>
 
    @if (count($filtrosAplicados) > 0)
        <div class="filtros">
            <span class="titulo">Filtros aplicados:</span>
            @foreach ($filtrosAplicados as $rotulo => $valor)
                <span class="item"><strong>{{ $rotulo }}:</strong> {{ $valor }}</span>
            @endforeach
        </div>
    @endif
 
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Contato</th>
                <th>Turma</th>
                <th>Turno</th>
                <th>Ano</th>
                <th>Empréstimos</th>
                <th>Devoluções</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($alunos as $aluno)
                <tr>
                    <td>{{ $aluno->nome }}</td>
                    <td>{{ $aluno->contato ? $aluno->contato_formatado : 'N/A' }}</td>
                    <td>{{ $aluno->turma?->nome_turma ?? 'Sem Turma' }}</td>
                    <td>{{ $aluno->turma?->turno_turma ?? 'N/A' }}</td>
                    <td>{{ $aluno->turma?->ano_turma ?? 'N/A' }}</td>
                    <td>{{ $aluno->emprestimos_total }}</td>
                    <td>{{ $aluno->devolucoes_total }}</td>
                    <td>{{ $aluno->statusLabel }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
 