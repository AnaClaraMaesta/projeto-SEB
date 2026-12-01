@extends('layouts.app')
@section('reset-password')

<div class="flex min-h-screen w-full items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-md overflow-hidden rounded-2xl border border-gray-200 bg-[#e6eaf0] shadow-xl dark:border-gray-700 dark:bg-[#464a4f]">

        <div class="p-6 text-center sm:p-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Criar nova senha</h1>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Defina uma nova senha para acessar sua conta.</p>
        </div>

<<<<<<< HEAD
        <div class="px-6 pb-8 sm:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-md border border-green-200 bg-green-100 p-3 text-sm text-green-800 dark:border-green-800 dark:bg-green-900/30 dark:text-green-300">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-4">
                    <label for="email" class="mb-2 ml-1 block text-xs font-medium uppercase tracking-wide text-gray-600 dark:text-gray-300">Email</label>
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="2rem" height="2rem" viewBox="0 0 24 24" class="shrink-0 text-gray-600 dark:text-gray-300" aria-hidden="true">
                            <path d="M0 0h24v24H0z" fill="none" />
                            <path fill="currentColor" d="M22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2zm-2 0l-8 5l-8-5zm0 12H4V8l8 5l8-5z" />
                        </svg>
                        <input type="email" placeholder="E-mail"
                            class="min-w-0 flex-1 rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[#3D2F2F] focus:outline-none focus:ring-2 focus:ring-[#3D2F2F]/40 dark:border-gray-600 dark:bg-[#3a3d41] dark:text-white"
                            id="email" name="email" value="{{ old('email', request('email')) }}"
                            autocomplete="email" required>
                    </div>
                    @error('email')
                        <span class="mt-1 block text-xs text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="mb-2 ml-1 block text-xs font-medium uppercase tracking-wide text-gray-600 dark:text-gray-300">Nova Senha</label>
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="2rem" height="2rem" viewBox="0 0 24 24" class="shrink-0 text-gray-600 dark:text-gray-300" aria-hidden="true">
                            <path d="M0 0h24v24H0z" fill="none" />
                            <path fill="currentColor" d="M12 17a2 2 0 0 1-2-2c0-1.11.89-2 2-2a2 2 0 0 1 2 2a2 2 0 0 1-2 2m6 3V10H6v10zm0-12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V10c0-1.11.89-2 2-2h1V6a5 5 0 0 1 5-5a5 5 0 0 1 5 5v2zm-6-5a3 3 0 0 0-3 3v2h6V6a3 3 0 0 0-3-3" />
                        </svg>
                        <input type="password" placeholder="Nova Senha"
                            class="min-w-0 flex-1 rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[#3D2F2F] focus:outline-none focus:ring-2 focus:ring-[#3D2F2F]/40 dark:border-gray-600 dark:bg-[#3a3d41] dark:text-white"
                            id="password" name="password"
                            autocomplete="new-password" required>
                    </div>
                    @error('password')
                        <span class="mt-1 block text-xs text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="mb-2 ml-1 block text-xs font-medium uppercase tracking-wide text-gray-600 dark:text-gray-300">Confirme a Senha</label>
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="2rem" height="2rem" viewBox="0 0 24 24" class="shrink-0 text-gray-600 dark:text-gray-300" aria-hidden="true">
                            <path d="M0 0h24v24H0z" fill="none" />
                            <path fill="currentColor" d="M12 17a2 2 0 0 1-2-2c0-1.11.89-2 2-2a2 2 0 0 1 2 2a2 2 0 0 1-2 2m6 3V10H6v10zm0-12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V10c0-1.11.89-2 2-2h1V6a5 5 0 0 1 5-5a5 5 0 0 1 5 5v2zm-6-5a3 3 0 0 0-3 3v2h6V6a3 3 0 0 0-3-3" />
                        </svg>
                        <input type="password" placeholder="Confirme a Senha"
                            class="min-w-0 flex-1 rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[#3D2F2F] focus:outline-none focus:ring-2 focus:ring-[#3D2F2F]/40 dark:border-gray-600 dark:bg-[#3a3d41] dark:text-white"
                            id="password_confirmation" name="password_confirmation"
                            autocomplete="new-password" required>
                    </div>
                </div>

                <div class="mb-3 mt-3 flex items-center justify-center rounded-md bg-[#3D2F2F] hover:bg-[#2F3D3D]">
                    <button type="submit" class="flex w-full cursor-pointer items-center justify-center rounded-md py-2.5 text-sm font-semibold text-white">
                        REDEFINIR SENHA
=======
    @if (session('status'))
    <div class="alert alert-success" style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px; border-radius: 4px;">
        {{ session('status') }}
    </div>
    @endif

        <form method="POST" action="{{ route('password.update') }}" x-data="{ loading: false }" @submit="loading = true">
            @csrf
            <!-- Token necessário para o Laravel validar a requisição -->
            <input type="hidden" name="token" value="{{ $token }}">

             <div class="mb-3 rounded-xs" >
                            <label class=" block text-xs font-medium text-muted ml-9 mb-2 tracking-wide uppercase">Email</label>
                            <div class="flex columns-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="2.5em" height="2.5em" viewBox="0 0 24 24" class="mr-1" >
                                    <path d="M0 0h24v24H0z" fill="none" />
                                    <path fill="currentColor" d="M22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2zm-2 0l-8 5l-8-5zm0 12H4V8l8 5l8-5z" />
                                </svg>
                                <input type="email" placeholder="E-mail" 
                                class=" justify-end w-full bg-card border border-border rounded-lg px-4 py-3 text-parchment text-sm placeholder:text-muted/60 focus:outline-none focus:ring-1 focus:ring-gold focus:border-gold transition-colors"
                                id="email" name="email" value="{{ request('email') }}"
                                required>
                            </div>
                        </div>

             <div class="mb-3 rounded-xs">
                            <label class="block text-xs font-medium text-muted ml-9 mb-2 tracking-wide uppercase">Nova Senha</label>
                            <div class="flex columns-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="2.5em" height="2.5em" viewBox="0 0 24 24">
                                    <path d="M0 0h24v24H0z" fill="none" />
                                    <path fill="currentColor" d="M12 17a2 2 0 0 1-2-2c0-1.11.89-2 2-2a2 2 0 0 1 2 2a2 2 0 0 1-2 2m6 3V10H6v10zm0-12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V10c0-1.11.89-2 2-2h1V6a5 5 0 0 1 5-5a5 5 0 0 1 5 5v2zm-6-5a3 3 0 0 0-3 3v2h6V6a3 3 0 0 0-3-3" />
                                </svg>
                                <input type="password" placeholder="Nova Senha" 
                                class="w-full bg-card border border-border rounded-lg px-4 py-3 text-parchment text-sm placeholder:text-muted/60 focus:outline-none focus:ring-1 focus:ring-gold focus:border-gold transition-colors" 
                                id="password" name="password" 
                                required>
                            </div>
                        </div>

               <div class="mb-3 rounded-xs">
                        <label class="block text-xs font-medium text-muted ml-9 mb-2 tracking-wide uppercase">Confirme a Senha</label>
                            <div class="flex columns-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="2.5em" height="2.5em" viewBox="0 0 24 24">
                                    <path d="M0 0h24v24H0z" fill="none" />
                                    <path fill="currentColor" d="M12 17a2 2 0 0 1-2-2c0-1.11.89-2 2-2a2 2 0 0 1 2 2a2 2 0 0 1-2 2m6 3V10H6v10zm0-12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V10c0-1.11.89-2 2-2h1V6a5 5 0 0 1 5-5a5 5 0 0 1 5 5v2zm-6-5a3 3 0 0 0-3 3v2h6V6a3 3 0 0 0-3-3" />
                                </svg>
                                <input type="password" placeholder="Confirme a Senha" 
                                class="w-full bg-card border border-border rounded-lg px-4 py-3 text-parchment text-sm placeholder:text-muted/60 focus:outline-none focus:ring-1 focus:ring-gold focus:border-gold transition-colors" 
                                id="password" name="password_confirmation" 
                                required>
                            </div>
                </div>
                <div class=" flex items-center justify-center mt-3 mb-3 rounded-sm bg-[#3D2F2F] hover:bg-[#2F3D3D] cursor-pointer "> 
                    <button type="submit" :disabled="loading" class="flex items-center justify-center btn btn-primary py-2 text-white w-full disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-text="loading ? 'SALVANDO...' : 'REDEFINIR SENHA'">REDEFINIR SENHA</span>
>>>>>>> 958bf63b4bf321af49f0ceeb275750514f8e8a42
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
