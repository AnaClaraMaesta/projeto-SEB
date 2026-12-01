<?php

namespace Tests\Feature;

use App\Models\Livro;
use App\Models\User;
use App\Support\Barcode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LivroCodigoBarrasTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(): User
    {
        $user = User::create([
            'name' => 'Usuário Código de Barras',
            'email' => 'codigo-barras'.uniqid().'@example.com',
            'password' => 'senha-segura',
        ]);

        $user->markEmailAsVerified();

        $this->actingAs($user);

        return $user;
    }

    /**
     * @param  array<string, mixed>  $extra
     */
    private function livro(array $extra = []): Livro
    {
        return Livro::create(array_merge([
            'titulo' => 'Livro com Código',
            'autor' => 'Autor do Código',
            'ano_publicacao' => 2024,
            'codigo' => '654321',
            'estoque' => 2,
        ], $extra));
    }

    public function test_etiqueta_e_gerada_automaticamente_ao_cadastrar_livro(): void
    {
        $this->usuario();

        $this->post('/livros', [
            'titulo' => 'Livro com Código',
            'autor' => 'Autor do Código',
            'ano_publicacao' => 2024,
            'codigo' => '654321',
            'estoque' => 2,
        ])->assertRedirect(route('livro.index'))
            ->assertSessionHas('codigo_barras_livro_id');

        $livro = Livro::firstOrFail();

        // A tela de consulta recebe o comando para baixar a etiqueta recém-gerada.
        $this->get(route('livro.index'))
            ->assertOk()
            ->assertSee('codigo-barras-livro-gerado', false)
            ->assertSee('codigo_barras_livro.pdf', false)
            ->assertSee(route('livro.codigoBarras', $livro), false);
    }

    public function test_etiqueta_pode_ser_reimpressa_pela_listagem(): void
    {
        $this->usuario();
        $livro = $this->livro();

        $this->get(route('livro.index'))
            ->assertOk()
            ->assertSee('Emitir código de barras')
            ->assertSee(route('livro.codigoBarras', $livro), false);

        $this->get(route('livro.codigoBarras', $livro))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_etiqueta_pode_ser_baixada_diretamente(): void
    {
        $this->usuario();
        $livro = $this->livro();

        $this->get(route('livro.codigoBarras', ['livro' => $livro, 'download' => 1]))
            ->assertOk()
            ->assertDownload('codigo_barras_livro_'.$livro->id.'.pdf');
    }

    public function test_etiqueta_contem_os_dados_e_o_codigo_do_livro(): void
    {
        $this->usuario();
        $livro = $this->livro();

        $barcode = Barcode::code128Svg((string) $livro->codigo);

        $html = view('livro.codigo-barras', compact('livro', 'barcode'))->render();

        $this->assertStringContainsString('Livro com Código', $html);
        $this->assertStringContainsString('Autor do Código', $html);
        $this->assertStringContainsString('654321', $html);
        $this->assertStringContainsString('data:image/svg+xml;base64,', $html);
        $this->assertStringContainsString(base64_encode($barcode), $html);
    }
}
