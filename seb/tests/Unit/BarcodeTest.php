<?php

namespace Tests\Unit;

use App\Support\Barcode;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class BarcodeTest extends TestCase
{
    public function test_code128_b_gera_as_barras_esperadas_para_um_codigo_numerico(): void
    {
        $svg = Barcode::code128Svg('123456');

        $this->assertStringContainsString('width="121" height="29" viewBox="0 0 121 29"', $svg);

        preg_match_all('/<rect x="\d+" y="0" width="(\d+)" height="29"/', $svg, $matches);

        // START B + "123456" + dígito verificador + STOP.
        $this->assertSame([
            2, 1, 1,
            1, 3, 2,
            2, 3, 1,
            2, 1, 3,
            2, 1, 3,
            2, 3, 1,
            2, 3, 1,
            1, 3, 2,
            2, 3, 1, 2,
        ], array_map('intval', $matches[1]));
    }

    public function test_codigo_vazio_e_rejeitado(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Barcode::code128Svg('');
    }

    public function test_caractere_fora_do_jogo_b_e_rejeitado(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Barcode::code128Svg("12\n34");
    }
}
