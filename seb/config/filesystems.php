<?php

$supabaseEndpoint = env('SUPABASE_STORAGE_ENDPOINT');
$supabaseBucket = env('SUPABASE_STORAGE_BUCKET');


$supabaseUrl = env('SUPABASE_STORAGE_URL');

if (! $supabaseUrl && $supabaseEndpoint && $supabaseBucket) {
    $supabaseUrl = preg_replace(
        '#/s3/?$#',
        '/object/public/'.$supabaseBucket,
        rtrim($supabaseEndpoint, '/')
    );
}

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application for file storage.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Below you may configure as many filesystem disks as necessary, and you
    | may even configure multiple disks for the same driver. Examples for
    | most supported storage drivers are configured here for reference.
    |
    | Supported drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'report' => false,
        ],

        /*
         * Supabase Storage via protocolo S3. As credenciais são geradas em
         * Project Settings > Storage > S3 Connection. O bucket precisa ser
         * público para que a URL gerada por Storage::url() funcione sem
         * assinatura.
         */
        'supabase' => [
            'driver' => 's3',
            'key' => env('SUPABASE_STORAGE_KEY'),
            'secret' => env('SUPABASE_STORAGE_SECRET'),
            'region' => env('SUPABASE_STORAGE_REGION', 'us-east-1'),
            'bucket' => $supabaseBucket,
            'url' => $supabaseUrl,
            'endpoint' => $supabaseEndpoint,
            'use_path_style_endpoint' => true,
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Upload Disk
    |--------------------------------------------------------------------------
    |
    | Disco usado para fotos de perfil e capas de livros. Em produção, defina
    | SUPABASE_STORAGE_BUCKET (e as demais variáveis SUPABASE_STORAGE_*) para
    | usar o Supabase Storage. Sem essas variáveis, cai no disco local
    | "public", mantendo o desenvolvimento e os testes funcionando.
    |
    */

    'uploads' => env(
        'UPLOADS_DISK',
        ($supabaseBucket && $supabaseEndpoint) ? 'supabase' : 'public'
    ),

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Here you may configure the symbolic links that will be created when the
    | `storage:link` Artisan command is executed. The array keys should be
    | the locations of the links and the values should be their targets.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
