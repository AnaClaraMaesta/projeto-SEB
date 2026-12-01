<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

/**
 * Centraliza o armazenamento das imagens enviadas pelos usuários.
 *
 * O banco guarda apenas o caminho relativo (ex.: "fotos/abc123.jpg"). O
 * arquivo em si fica no disco configurado em filesystems.uploads, que em
 * produção aponta para o Supabase Storage e, no desenvolvimento/testes,
 * aponta para o disco local "public".
 */
class ImagemStorage
{
    public static function disco(): string
    {
        return config('filesystems.uploads', 'public');
    }

    /**
     * Salva o arquivo e devolve o caminho relativo a ser persistido no banco.
     *
     * @throws RuntimeException quando o disco não consegue gravar o arquivo.
     */
    public static function salvar(UploadedFile $arquivo, string $pasta): string
    {
        $caminho = $arquivo->store($pasta, self::disco());

        if (! is_string($caminho) || $caminho === '') {
            throw new RuntimeException('Não foi possível enviar a imagem para o armazenamento.');
        }

        return $caminho;
    }

    /**
     * Remove um arquivo gerenciado por nós. URLs externas são ignoradas,
     * pois não pertencem ao nosso storage.
     */
    public static function remover(?string $caminho): void
    {
        if (blank($caminho) || self::ehUrlExterna($caminho)) {
            return;
        }

        try {
            $disco = Storage::disk(self::disco());

            if ($disco->exists($caminho)) {
                $disco->delete($caminho);
            }
        } catch (Throwable $e) {
            // A imagem já pode ter sido removida ou o storage estar
            // indisponível; não vale interromper a operação principal.
            report($e);
        }
    }

    /**
     * Converte o valor persistido em uma URL pronta para o navegador.
     * Valores antigos que já eram URLs completas continuam funcionando.
     */
    public static function url(?string $caminho): ?string
    {
        if (blank($caminho)) {
            return null;
        }

        if (self::ehUrlExterna($caminho)) {
            return $caminho;
        }

        return Storage::disk(self::disco())->url($caminho);
    }

    public static function ehUrlExterna(string $caminho): bool
    {
        return str_starts_with($caminho, 'http://') || str_starts_with($caminho, 'https://');
    }
}
