<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Turmas</title>
 
    <style>
        @page {
            margin: 30px 30px 55px;
        }
 
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 14px;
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
            padding: 10px 12px;
            text-align: left;
        }
 
        th {
            background-color: #3D2F2F;
            color: white;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
 
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
 
        .filtros {
            border: 1px solid #ddd;
            border-left: 4px solid #3D2F2F;
            background-color: #f9f7f7;
            padding: 8px 12px;
            margin: 0 0 12px;
            font-size: 12px;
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
 
        .footer {
            position: fixed;
            bottom: -35px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 6px;
        }
 
        .pagina:before {
            content: counter(page);
        }
    </style>
</head>
<body>
    @php
        $turnos = [
            'manha' => 'Manhã',
            'tarde' => 'Tarde',
            'noite' => 'Noite',
            'integral' => 'Integral',
        ];

        $niveis = [
            'fundamentali' => 'Fundamental I',
            'fundamentalii' => 'Fundamental II',
            'em' => 'Ensino Médio',
        ];
 
        $filtrosAplicados = [];
 
        if (filled(request('search'))) {
            $filtrosAplicados['Busca'] = request('search');
        }
 
        if (filled(request('turno_turma'))) {
            $filtrosAplicados['Turno'] = $turnos[request('turno_turma')] ?? request('turno_turma');
        }
 
        foreach (($filtros ?? []) as $rotulo => $valor) {
            if (filled($valor)) {
                $filtrosAplicados[$rotulo] = $valor;
            }
        }
    @endphp
 
    <div class="footer">
        Gerado em {{ date('d/m/Y H:i') }} &nbsp;|&nbsp; Página <span class="pagina"></span>
    </div>
 
    <h1>RELATÓRIO DE TURMAS</h1>
 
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
                <th>Turma</th>
                <th>Turno</th>
                <th>Nível/Ano</th>
                <th>Alunos</th>
                <th>Empréstimos</th>
                <th>Devoluções</th>
                <th>Em atraso</th>
<<<<<<< HEAD
            </tr>
        </thead>
        <tbody>
            @forelse ($turmas as $turma)
                @php
                    $emprestimos = $turma->alunos->sum('emprestimos_total');
                    $devolucoes = $turma->alunos->sum('devolucoes_total');
                    $emAtraso = $turma->alunos->filter(fn ($aluno) => $aluno->status_emprestimo === 'Atrasado')->count();
                @endphp
                <tr>
                    <td>{{ $turma->nome_turma }}</td>
                    <td>{{ ucfirst($turma->turno_turma) }}</td>
                    <td>{{ $niveis[$turma->ano_turma] ?? ucfirst($turma->ano_turma) }}</td>
                    <td>{{ $turma->alunos->count() }}</td>
                    <td>{{ $emprestimos }}</td>
                    <td>{{ $devolucoes }}</td>
                    <td>{{ $emAtraso }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        {{ count($filtrosAplicados) > 0 ? 'Nenhuma turma encontrada para os filtros aplicados.' : 'Nenhuma turma cadastrada.' }}
                    </td>
                </tr>
            @endforelse
=======
                <th>Responsável</th>
            </tr>
        </thead>
        <tbody>
            @foreach($turmas as $turma)
            @php
                $emprestimos = $turma->alunos->sum('emprestimos_total');
                $devolucoes = $turma->alunos->sum('devolucoes_total');
                $emAtraso = $turma->alunos->filter(fn ($aluno) => $aluno->status_emprestimo === 'Em atraso')->count();
            @endphp
            <tr>
                <td>{{ $turma->nome_turma }}</td>
                <td>{{ ucfirst($turma->turno_turma) }}</td>
                <td>{{ ucfirst($turma->ano_turma) }}</td>
                <td>{{ $turma->alunos->count() }}</td>
                <td>{{ $emprestimos }}</td>
                <td>{{ $devolucoes }}</td>
                <td>{{ $emAtraso }}</td>
                <td>{{ $turma->user?->name ?? '-' }}</td>
            </tr>
            @endforeach
>>>>>>> 958bf63b4bf321af49f0ceeb275750514f8e8a42
        </tbody>
    </table>
</body>
</html>
 