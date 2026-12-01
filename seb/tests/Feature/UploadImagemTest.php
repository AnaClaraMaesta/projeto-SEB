<?php

namespace Tests\Feature;

use App\Models\Livro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadImagemTest extends TestCase
{
    use RefreshDatabase;

    private string $disco;

    protected function setUp(): void
    {
        parent::setUp();

        $this->disco = config('filesystems.uploads');

        Storage::fake($this->disco);
    }

    private function usuario(string $nome = 'Usuário Upload'): User
    {
        $user = User::create([
            'name' => $nome,
            'email' => uniqid('upload').'@example.com',
            'password' => 'senha-segura',
        ]);

        $user->markEmailAsVerified();

        return $user;
    }

    /**
     * PNG 1x1 válido, criado em memória para não depender da extensão GD.
     */
    private function imagem(string $nome = 'foto.png'): UploadedFile
    {
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk'
            .'+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        );

        return UploadedFile::fake()->createWithContent($nome, $png);
    }

    private function dadosDoLivro(array $extra = []): array
    {
        return array_merge([
            'titulo' => 'Livro de Teste',
            'autor' => 'Autor de Teste',
            'ano_publicacao' => 2024,
            'codigo' => '98765',
            'estoque' => 1,
        ], $extra);
    }

    public function test_usuario_pode_enviar_foto_de_perfil(): void
    {
        $user = $this->usuario();

        $this->actingAs($user)
            ->put(route('usuarios.update', $user->id), [
                'name' => $user->name,
                'email' => $user->email,
                'foto' => $this->imagem(),
            ])
            ->assertRedirect(route('usuarios.edit', $user->id))
            ->assertSessionHas('status');

        $caminho = $user->fresh()->getRawOriginal('foto_url');

        $this->assertStringStartsWith('fotos/', $caminho);
        Storage::disk($this->disco)->assertExists($caminho);
    }

    public function test_troca_de_foto_remove_arquivo_anterior(): void
    {
        $user = $this->usuario();

        $this->actingAs($user)->put(route('usuarios.update', $user->id), [
            'name' => $user->name,
            'email' => $user->email,
            'foto' => $this->imagem('primeira.png'),
        ])->assertRedirect();

        $primeira = $user->fresh()->getRawOriginal('foto_url');

        $this->actingAs($user)->put(route('usuarios.update', $user->id), [
            'name' => $user->name,
            'email' => $user->email,
            'foto' => $this->imagem('segunda.png'),
        ])->assertRedirect();

        $segunda = $user->fresh()->getRawOriginal('foto_url');

        $this->assertNotSame($primeira, $segunda);
        Storage::disk($this->disco)->assertMissing($primeira);
        Storage::disk($this->disco)->assertExists($segunda);
    }

    public function test_foto_e_removida_ao_excluir_conta(): void
    {
        $user = $this->usuario();

        $this->actingAs($user)->put(route('usuarios.update', $user->id), [
            'name' => $user->name,
            'email' => $user->email,
            'foto' => $this->imagem(),
        ])->assertRedirect();

        $caminho = $user->fresh()->getRawOriginal('foto_url');

        $this->actingAs($user)
            ->delete(route('usuarios.destroy', $user->id), [
                'senha_exclusao' => 'senha-segura',
            ])
            ->assertRedirect(route('login'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        Storage::disk($this->disco)->assertMissing($caminho);
    }

    public function test_livro_pode_ser_cadastrado_com_capa(): void
    {
        $user = $this->usuario();

        $this->actingAs($user)
            ->post(route('livro.store'), $this->dadosDoLivro([
                'capa' => $this->imagem('capa.png'),
            ]))
            ->assertRedirect(route('livro.index'))
            ->assertSessionHas('success');

        $caminho = Livro::firstOrFail()->getRawOriginal('capa_url');

        $this->assertStringStartsWith('capas/', $caminho);
        Storage::disk($this->disco)->assertExists($caminho);
    }

    public function test_capa_antiga_e_removida_ao_atualizar(): void
    {
        $user = $this->usuario();

        $this->actingAs($user)->post(route('livro.store'), $this->dadosDoLivro([
            'capa' => $this->imagem('capa-antiga.png'),
        ]))->assertRedirect();

        $livro = Livro::firstOrFail();
        $antiga = $livro->getRawOriginal('capa_url');

        $this->actingAs($user)
            ->put(route('livro.update', $livro), $this->dadosDoLivro([
                'capa' => $this->imagem('capa-nova.png'),
            ]))
            ->assertRedirect(route('livro.index'));

        $nova = $livro->fresh()->getRawOriginal('capa_url');

        $this->assertNotSame($antiga, $nova);
        Storage::disk($this->disco)->assertMissing($antiga);
        Storage::disk($this->disco)->assertExists($nova);
    }

    public function test_capa_e_removida_ao_excluir_livro(): void
    {
        $user = $this->usuario();

        $this->actingAs($user)->post(route('livro.store'), $this->dadosDoLivro([
            'capa' => $this->imagem('capa.png'),
        ]))->assertRedirect();

        $livro = Livro::firstOrFail();
        $caminho = $livro->getRawOriginal('capa_url');

        $this->actingAs($user)
            ->delete(route('livro.destroy', $livro))
            ->assertRedirect(route('livro.index'));

        $this->assertSoftDeleted('livros', ['id' => $livro->id]);
        Storage::disk($this->disco)->assertMissing($caminho);
    }

    public function test_urls_externas_antigas_continuam_funcionando(): void
    {
        $user = $this->usuario();
        $user->forceFill(['foto_url' => 'https://example.com/foto.jpg'])->save();

        $livro = Livro::create($this->dadosDoLivro([
            'codigo' => '11111',
            'capa_url' => 'https://example.com/capa.jpg',
        ]));

        $this->assertSame('https://example.com/foto.jpg', $user->fresh()->foto_url);
        $this->assertSame('https://example.com/capa.jpg', $livro->fresh()->capa_url);
    }

    public function test_arquivo_que_nao_e_imagem_e_rejeitado(): void
    {
        $user = $this->usuario();

        $this->actingAs($user)
            ->put(route('usuarios.update', $user->id), [
                'name' => $user->name,
                'email' => $user->email,
                'foto' => UploadedFile::fake()->createWithContent('documento.txt', 'não é uma imagem'),
            ])
            ->assertSessionHasErrors('foto');

        $this->assertNull($user->fresh()->getRawOriginal('foto_url'));
    }

    public function test_capa_que_nao_e_imagem_e_rejeitada(): void
    {
        $user = $this->usuario();

        $this->actingAs($user)
            ->post(route('livro.store'), $this->dadosDoLivro([
                'capa' => UploadedFile::fake()->createWithContent('documento.txt', 'não é uma imagem'),
            ]))
            ->assertSessionHasErrors('capa');

        $this->assertDatabaseCount('livros', 0);
    }
}
