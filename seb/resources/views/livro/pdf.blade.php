<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Livros</title>
    <style>
        @page {
            margin: 30px 30px 55px;
        }
 
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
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
            padding: 8px 10px;
            text-align: left;
        }
 
        th {
            background-color: #3D2F2F;
            color: white;
            font-size: 11px;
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
            padding: 7px 10px;
            margin: 0 0 12px;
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
 
        if (filled(request('search_livros'))) {
            $filtrosAplicados['Busca'] = request('search_livros');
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
 
    <h1>RELATÓRIO DE LIVROS</h1>
 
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
                <th>Título</th>
                <th>Autor</th>
                <th>Ano</th>
                <th>Código</th>
                <th>Estoque</th>
                <th>Disponibilidade</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($livros as $livro)
                <tr>
                    <td>{{ $livro->titulo }}</td>
                    <td>{{ $livro->autor }}</td>
                    <td>{{ $livro->ano_publicacao }}</td>
                    <td>{{ $livro->codigo }}</td>
                    <td>{{ $livro->estoque }}</td>
                    <td>{{ $livro->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        {{ count($filtrosAplicados) > 0 ? 'Nenhum livro encontrado para os filtros aplicados.' : 'Nenhum livro cadastrado.' }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
 