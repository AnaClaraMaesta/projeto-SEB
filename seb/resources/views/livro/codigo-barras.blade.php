<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Código de barras - {{ $livro->titulo }}</title>
    <style>
        @page {
            margin: 12mm;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .etiqueta {
            width: 140mm;
            margin: 0 auto;
            padding: 10mm 12mm 8mm;
            border: 2px solid #3D2F2F;
            border-radius: 6px;
            text-align: center;
        }

        .marca {
            color: #3D2F2F;
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 4px;
        }

        .subtitulo {
            margin-top: 2px;
            color: #777;
            font-size: 9px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .titulo {
            margin-top: 8mm;
            color: #222;
            font-size: 15px;
            font-weight: bold;
            line-height: 1.3;
        }

        .autor {
            margin-top: 1.5mm;
            color: #666;
            font-size: 11px;
        }

        .barcode {
            margin-top: 7mm;
        }

        .barcode img {
            width: 110mm;
            height: 26mm;
        }

        .codigo {
            margin-top: 2mm;
            color: #3D2F2F;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .rodape {
            margin-top: 7mm;
            padding-top: 3mm;
            border-top: 1px solid #ddd;
            color: #999;
            font-size: 8px;
        }
    </style>
</head>
<body>
    <div class="etiqueta">
        <div class="marca">SEB</div>
        <div class="subtitulo">Biblioteca</div>

        <div class="titulo">{{ $livro->titulo }}</div>
        <div class="autor">
            {{ $livro->autor }}@if ($livro->ano_publicacao) — {{ $livro->ano_publicacao }}@endif
        </div>

        <div class="barcode">
            <img src="data:image/svg+xml;base64,{{ base64_encode($barcode) }}"
                alt="Código de barras {{ $livro->codigo }}">
        </div>

        <div class="codigo">{{ $livro->codigo }}</div>

        <div class="rodape">
            Código de identificação do livro • Emitido em {{ now()->timezone('America/Sao_Paulo')->format('d/m/Y \à\s H:i') }}
        </div>
    </div>
</body>
</html>
