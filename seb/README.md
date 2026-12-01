<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Armazenamento de imagens (Supabase Storage)

As fotos de perfil (`users.foto_url`) e as capas de livros (`livros.capa_url`)
guardam apenas o caminho relativo do arquivo; a imagem em si fica no disco
configurado em `filesystems.uploads`.

- **Desenvolvimento e testes:** sem as variáveis `SUPABASE_STORAGE_*`, o disco
  usado é o `public` local (`storage/app/public`). Rode uma vez:
  `php artisan storage:link`.
- **Produção:** defina as variáveis abaixo para usar o Supabase Storage.

### Configuração no Supabase

1. Crie um bucket **público** (ex.: `seb-uploads`) em Storage.
2. Em **Project Settings → Storage → S3 Connection**, gere as credenciais.
3. Preencha o `.env`:

```dotenv
UPLOADS_DISK=supabase

SUPABASE_STORAGE_KEY=...
SUPABASE_STORAGE_SECRET=...
SUPABASE_STORAGE_REGION=us-east-1
SUPABASE_STORAGE_BUCKET=seb-uploads
SUPABASE_STORAGE_ENDPOINT=https://<project-ref>.supabase.co/storage/v1/s3
# Opcional; se omitida, é derivada do endpoint:
SUPABASE_STORAGE_URL=https://<project-ref>.supabase.co/storage/v1/object/public/seb-uploads
```

`UPLOADS_DISK` é opcional: quando `SUPABASE_STORAGE_BUCKET` está definido, o
disco `supabase` é usado automaticamente. O bucket precisa ser público para que
as URLs geradas por `Storage::url()` funcionem sem assinatura.

As imagens são gravadas em `fotos/` e `capas/` com nomes aleatórios. Ao trocar
ou excluir um registro, o arquivo antigo é removido do storage. Valores antigos
que já eram URLs completas (`https://...`) continuam funcionando. O upload
aceita JPG, PNG e WebP de até 2 MB (limite alinhado ao `upload_max_filesize`
do container).

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
