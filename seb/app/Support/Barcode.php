<?php

namespace App\Support;

use InvalidArgumentException;

/**
 * Gera códigos de barras Code 128 (jogo B) em SVG, sem depender de extensões
 * gráficas. O SVG é leve e pode ser embutido diretamente nos PDFs do Dompdf.
 */
class Barcode
{
    /**
     * Larguras dos módulos de cada símbolo Code 128. Cada padrão alterna
     * barra/espaço começando por barra; o símbolo 106 (STOP) tem 7 elementos.
     *
     * @var list<string>
     */
    private const PATTERNS = [
        '212222', '222122', '222221', '121223', '121322', '131222', '122213', '122312', '132212', '221213',
        '221312', '231212', '112232', '122132', '122231', '113222', '123122', '123221', '223211', '221132',
        '221231', '213212', '223112', '312131', '311222', '321122', '321221', '312212', '322112', '322211',
        '212123', '212321', '232121', '111323', '131123', '131321', '112313', '132113', '132311', '211313',
        '231113', '231311', '112133', '112331', '132131', '113123', '113321', '133121', '313121', '211331',
        '231131', '213113', '213311', '213131', '311123', '311321', '331121', '312113', '312311', '332111',
        '314111', '221411', '431111', '111224', '111422', '121124', '121421', '141122', '141221', '112214',
        '112412', '122114', '122411', '142112', '142211', '241211', '221114', '413111', '241112', '134111',
        '111242', '121142', '121241', '114212', '124112', '124211', '411212', '421112', '421211', '212141',
        '214121', '412121', '111143', '111341', '131141', '114113', '114311', '411113', '411311', '113141',
        '114131', '311141', '411131', '211412', '211214', '211232', '2331112',
    ];

    private const START_B = 104;

    private const STOP = 106;

    /**
     * Devolve um SVG com o código informado. O valor é codificado exatamente
     * como recebido, sem acrescentar zeros ou dígitos verificadores.
     *
     * A altura é calculada a partir da largura para manter uma proporção
     * próxima de 4,2:1, adequada às etiquetas impressas em A4.
     */
    public static function code128Svg(
        string $codigo,
        int $quietZone = 10,
        ?int $barHeight = null,
    ): string {
        if ($codigo === '') {
            throw new InvalidArgumentException('O código do livro não pode estar vazio.');
        }

        $valores = [];
        $soma = self::START_B;
        $posicao = 0;

        foreach (str_split($codigo) as $caractere) {
            $ascii = ord($caractere);

            if ($ascii < 32 || $ascii > 126) {
                throw new InvalidArgumentException('O código contém caracteres não suportados pelo código de barras.');
            }

            $valor = $ascii - 32;
            $valores[] = $valor;
            $posicao++;
            $soma += $valor * $posicao;
        }

        $valores[] = $soma % 103;
        $simbolos = [self::START_B, ...$valores, self::STOP];

        $x = $quietZone;
        $barras = [];

        foreach ($simbolos as $simbolo) {
            $ehBarra = true;

            foreach (str_split(self::PATTERNS[$simbolo]) as $largura) {
                $largura = (int) $largura;

                if ($ehBarra) {
                    $barras[] = [$x, $largura];
                }

                $x += $largura;
                $ehBarra = ! $ehBarra;
            }
        }

        $larguraTotal = $x + $quietZone;
        $barHeight ??= max(20, (int) round($larguraTotal / 4.2));

        $svg = sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" width="%d" height="%d" viewBox="0 0 %d %d">',
            $larguraTotal,
            $barHeight,
            $larguraTotal,
            $barHeight,
        );

        $svg .= sprintf('<rect width="%d" height="%d" fill="#ffffff"/>', $larguraTotal, $barHeight);

        foreach ($barras as [$barraX, $barraLargura]) {
            $svg .= sprintf(
                '<rect x="%d" y="0" width="%d" height="%d" fill="#000000"/>',
                $barraX,
                $barraLargura,
                $barHeight,
            );
        }

        return $svg.'</svg>';
    }
}
