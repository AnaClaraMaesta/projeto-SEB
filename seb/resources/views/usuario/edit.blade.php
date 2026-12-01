@extends('layouts.app')
@section('edit-user')
 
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
 
    $turmasPerfil = collect($turmas ?? $turmasNav ?? []);
@endphp
 
<div class="flex min-h-screen w-full">
    @include('layouts.navBar')
 
    <main class="min-w-0 flex-1 bg-[#e6eaf0] pt-14 text-black lg:pt-0 dark:bg-[#24272b] dark:text-white">
        <div class="m-3 flex justify-between">
            <div class="justify-start">
                <a href="{{ route('turma.index') }}" class="m-3 inline-block text-sm text-gray-500 hover:underline dark:text-gray-400">
                    &larr; Voltar
                </a>
            </div>
        </div>

        <div class="mx-auto w-full max-w-4xl p-4 sm:p-6">
            <form method="POST" action="{{ route('usuarios.update', $user->id) }}" enctype="multipart/form-data"
                class="space-y-6"
                x-data="{
                    loading: false,
                    nome: @js(old('name', $user->name)),
                    foto: @js($user->foto_url),
                    preview: null,
                    valor: '',
                    minimo: 8,
                    showPassword: false,
                    escolher(event) {
                        const arquivo = event.target.files[0];
                        this.preview = arquivo ? URL.createObjectURL(arquivo) : null;
                    }
                }"
                @submit="loading = true">
                @csrf
                @method('PUT')
 
                @if (session('status'))
                    <div class="rounded-lg border border-green-500/40 bg-green-500/10 px-4 py-3 text-sm text-green-700 dark:text-green-400">
                        {{ session('status') }}
                    </div>
                @endif
 
                @if ($errors->any())
                    <div class="rounded-lg border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-700 dark:text-red-400">
                        {{ $errors->first() }}
                    </div>
                @endif
 
                <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8 dark:border-gray-600 dark:bg-[#3a3d41]">
                    <div class="flex flex-col-reverse items-center gap-6 text-center sm:flex-row sm:justify-between sm:text-left">
                        <div class="min-w-0 flex-1">
                            <h1 class="break-words text-2xl font-bold sm:text-3xl" x-text="nome.trim() || 'Seu nome'"></h1>
                            <p class="mt-1 break-all text-sm text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
 
                            <div class="mt-4 flex flex-wrap justify-center gap-2 sm:justify-start">
                                <span class="inline-flex items-center rounded-full border border-gray-300 bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700 dark:border-gray-500 dark:bg-[#24272b] dark:text-gray-300">
                                    {{ $turmasPerfil->count() }} {{ $turmasPerfil->count() === 1 ? 'turma criada' : 'turmas criadas' }}
                                </span>
 
                                @if ($user->created_at)
                                    <span class="inline-flex items-center rounded-full border border-gray-300 bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700 dark:border-gray-500 dark:bg-[#24272b] dark:text-gray-300">
                                        Membro desde {{ $user->created_at->format('m/Y') }}
                                    </span>
                                @endif
                            </div>
                        </div>
 
                        <div class="flex shrink-0 flex-col items-center">
                            <div class="relative">
                                <div class="relative flex h-28 w-28 items-center justify-center overflow-hidden rounded-full border-4 border-white bg-[#3D2F2F] text-4xl font-bold text-white shadow-md sm:h-36 sm:w-36 dark:border-[#3a3d41]">
                                    <span x-text="(nome.trim() || '?').charAt(0).toUpperCase()"></span>
 
                                    <img x-show="preview || foto" :src="preview || foto" alt="Foto de perfil"
                                        class="absolute inset-0 h-full w-full object-cover"
                                        x-on:error="foto = null; preview = null">
                                </div>
 
                                <label for="foto"
                                    class="absolute bottom-1 right-1 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border-2 border-white bg-[#3D2F2F] text-white shadow hover:bg-[#2F3D3D] dark:border-[#3a3d41]"
                                    title="Alterar foto">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                                    </svg>
                                    <span class="sr-only">Alterar foto</span>
                                </label>
 
                                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp"
                                    class="sr-only" @change="escolher($event)">
                            </div>
 
                            <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">JPG, PNG ou WebP, até 2 MB</p>
 
                            @error('foto')
                                <span class="mt-1 block text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </section>
 
                <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8 dark:border-gray-600 dark:bg-[#3a3d41]">
                    <h2 class="text-lg font-semibold">Informações da conta</h2>
 
                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="name" class="mb-1 block text-sm font-medium">Nome</label>
                            <input type="text" id="name" name="name" x-model="nome" required autocomplete="name"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-[#3D2F2F] focus:outline-none focus:ring-2 focus:ring-[#3D2F2F]/40 dark:border-gray-600 dark:bg-[#24272b] dark:text-white">
                            @error('name')
                                <span class="mt-1 block text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                            @enderror
                        </div>
 
                        <div>
                            <label for="email" class="mb-1 block text-sm font-medium">E-mail</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-[#3D2F2F] focus:outline-none focus:ring-2 focus:ring-[#3D2F2F]/40 dark:border-gray-600 dark:bg-[#24272b] dark:text-white">
                            @error('email')
                                <span class="mt-1 block text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </section>
 
                <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8 dark:border-gray-600 dark:bg-[#3a3d41]">
                    <h2 class="text-lg font-semibold">Alterar senha</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Deixe em branco para manter a senha atual.</p>
 
                    <div class="mt-4 max-w-md">
                        <label for="password" class="mb-1 block text-sm font-medium">Nova senha</label>
 
                        <div class="relative w-full">
                            <input :type="showPassword ? 'text' : 'password'" placeholder="Nova senha"
                                id="password" name="password" autocomplete="new-password"
                                x-model="valor"
                                class="w-full rounded-lg border px-3 py-2 pr-11 text-gray-900 focus:outline-none focus:ring-2 dark:text-white"
                                :class="{
                                    'border-gray-300 bg-white focus:border-[#3D2F2F] focus:ring-[#3D2F2F]/40 dark:border-gray-600 dark:bg-[#24272b]': valor.length === 0,
                                    'border-red-500 bg-red-500/10 focus:ring-red-500': valor.length > 0 && valor.length < minimo,
                                    'border-green-500 bg-green-500/10 focus:ring-green-500': valor.length >= minimo
                                }">
                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute right-0 top-0 flex h-full items-center px-3 text-gray-500 hover:text-gray-800 dark:hover:text-gray-200"
                                :aria-label="showPassword ? 'Esconder senha' : 'Mostrar senha'">
                                <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
 
                        <p class="mt-1 text-xs"
                            :class="valor.length >= minimo ? 'text-green-600 dark:text-green-400' : 'text-gray-500 dark:text-gray-400'">
                            Mínimo de 8 caracteres.
                        </p>
 
                        @error('password')
                            <span class="mt-1 block text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </div>
                </section>
 
                <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <button type="button" @click="$dispatch('abrir-excluir-conta')"
                        class="w-full rounded-md border border-red-500 px-6 py-2.5 font-bold text-red-600 hover:bg-red-500/10 sm:w-auto dark:border-red-500/60 dark:text-red-400 dark:hover:bg-red-500/10">
                        Excluir conta
                    </button>

                    <button type="submit"
                        class="w-full rounded-md bg-blue-500 px-6 py-2.5 font-bold text-white hover:bg-blue-700 sm:w-auto"
                        :disabled="loading"
                        :class="{ 'cursor-not-allowed opacity-50': loading }">
                        <span x-text="loading ? 'Salvando...' : 'Salvar alterações'"></span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Modal de exclusão da conta --}}
        <div
            x-data="{
                aberto: @js($errors->has('senha_exclusao')),
                mostrarSenha: false,
                enviando: false,
                abrir() {
                    this.aberto = true;
                    this.mostrarSenha = false;
                    this.enviando = false;
                },
                fechar() {
                    this.aberto = false;
                    this.mostrarSenha = false;
                    this.enviando = false;
                }
            }"
            @abrir-excluir-conta.window="abrir()"
            @keydown.escape.window="aberto && fechar()"
        >
            <div x-show="aberto" x-cloak x-transition.opacity @click.self="fechar()"
                class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black/40 p-4 backdrop-blur-sm">
                <div class="w-full max-w-md rounded-xl bg-[#3D2F2F] p-6 text-white shadow-2xl dark:bg-[#464a4f]">
                    <h2 class="mb-3 text-lg font-bold">Excluir conta</h2>

                    @if ($possuiEmprestimoAtivo)
                        <div class="rounded-lg border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm text-red-200">
                            Sua conta possui empréstimos em aberto e não pode ser excluída.
                            Devolva todos os livros antes de tentar novamente.
                        </div>

                        <div class="mt-4 flex justify-end">
                            <button type="button" @click="fechar()"
                                class="rounded bg-white/10 px-4 py-2 hover:bg-white/20">
                                Entendi
                            </button>
                        </div>
                    @else
                        <form method="POST" action="{{ route('usuarios.destroy', $user->id) }}"
                            class="flex flex-col gap-4" @submit="enviando = true">
                            @csrf
                            @method('DELETE')

                            <p class="text-sm text-white/80">
                                Esta ação é permanente e não pode ser desfeita. Para confirmar, informe a senha da sua conta.
                            </p>

                            <div>
                                <label for="senha_exclusao" class="mb-1 block font-bold">
                                    Senha da conta: <span class="font-normal text-white/40">*</span>
                                </label>

                                <div class="relative">
                                    <input :type="mostrarSenha ? 'text' : 'password'" placeholder="Senha atual"
                                        id="senha_exclusao" name="senha_exclusao" autocomplete="current-password" required
                                        class="w-full rounded-md border border-white/20 bg-white/10 px-2 py-1 pr-10 placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-white/40">

                                    <button type="button" @click="mostrarSenha = !mostrarSenha"
                                        class="absolute right-0 top-0 flex h-full items-center px-3 text-white/60 hover:text-white"
                                        :aria-label="mostrarSenha ? 'Esconder senha' : 'Mostrar senha'">
                                        <svg x-show="!mostrarSenha" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg x-show="mostrarSenha" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    </button>
                                </div>

                                @error('senha_exclusao')
                                    <span class="mt-1 block text-xs text-red-300">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end gap-2">
                                <button type="button" @click="fechar()"
                                    class="rounded bg-white/10 px-4 py-2 hover:bg-white/20">
                                    Cancelar
                                </button>
                                <button type="submit"
                                    class="rounded bg-red-500 px-4 py-2 font-bold text-white hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-50"
                                    :disabled="enviando">
                                    <span x-text="enviando ? 'Excluindo...' : 'Excluir conta'"></span>
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </main>
</div>
 
@endsection
 