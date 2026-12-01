@extends('layouts.app')
@section('login')
 
<div class="flex min-h-screen w-full items-center justify-center p-4 sm:p-6 lg:justify-start lg:pl-6 xl:pl-10">
    <div class="w-full max-w-md overflow-hidden rounded-2xl border border-gray-200 bg-[#e6eaf0] shadow-xl sm:max-w-lg dark:border-gray-700 dark:bg-[#464a4f]">
 
        <div class="px-6 pb-2 pt-8 text-center sm:px-10 sm:pt-12">
 
            <h1 class="text-2xl font-bold text-gray-900 sm:text-4xl dark:text-white">Olá novamente</h1>
            <p class="mt-2 text-sm text-gray-500 sm:text-base dark:text-gray-400">Entre com sua conta para continuar</p>
        </div>
 
        <div class="px-6 pb-8 pt-6 sm:px-10 sm:pb-12">
            @if (session('status'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-800 dark:bg-green-900/30 dark:text-green-300">
                    {{ session('status') }}
                </div>
            @endif
 
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-800 dark:bg-red-900/30 dark:text-red-300">
                    {{ $errors->first() }}
                </div>
            @endif
 
            <form method="POST" action="{{ route('login.store') }}" id="formLogin">
                @csrf
 
                <div class="mb-5">
                    <label for="email" class="mb-2 ml-1 block text-xs font-medium uppercase tracking-wide text-gray-600 sm:text-sm dark:text-gray-300">Email</label>
 
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="2rem" height="2rem" viewBox="0 0 24 24" class="shrink-0 text-gray-600 dark:text-gray-300" aria-hidden="true">
                            <path d="M0 0h24v24H0z" fill="none" />
                            <path fill="currentColor" d="M22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2zm-2 0l-8 5l-8-5zm0 12H4V8l8 5l8-5z" />
                        </svg>
                        <input type="email" placeholder="E-mail"
                            class="min-w-0 flex-1 rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[#3D2F2F] focus:outline-none focus:ring-2 focus:ring-[#3D2F2F]/40 sm:py-3.5 sm:text-base dark:border-gray-600 dark:bg-[#3a3d41] dark:text-white dark:placeholder:text-gray-400"
                            id="email" name="email" value="{{ old('email') }}"
                            autocomplete="email" required autofocus>
                    </div>
<<<<<<< HEAD
                </div>
 
                <div class="mb-5" x-data="{ showPassword: false }">
                    <label for="password" class="mb-2 ml-1 block text-xs font-medium uppercase tracking-wide text-gray-600 sm:text-sm dark:text-gray-300">Senha</label>
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="2rem" height="2rem" viewBox="0 0 24 24" class="shrink-0 text-gray-600 dark:text-gray-300" aria-hidden="true">
                            <path d="M0 0h24v24H0z" fill="none" />
                            <path fill="currentColor" d="M12 17a2 2 0 0 1-2-2c0-1.11.89-2 2-2a2 2 0 0 1 2 2a2 2 0 0 1-2 2m6 3V10H6v10zm0-12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V10c0-1.11.89-2 2-2h1V6a5 5 0 0 1 5-5a5 5 0 0 1 5 5v2zm-6-5a3 3 0 0 0-3 3v2h6V6a3 3 0 0 0-3-3" />
                        </svg>
 
                        <div class="relative min-w-0 flex-1">
                            <input :type="showPassword ? 'text' : 'password'" placeholder="Senha"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 pr-11 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[#3D2F2F] focus:outline-none focus:ring-2 focus:ring-[#3D2F2F]/40 sm:py-3.5 sm:text-base dark:border-gray-600 dark:bg-[#3a3d41] dark:text-white dark:placeholder:text-gray-400"
                                id="password" name="password"
                                autocomplete="current-password" required>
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
                    </div>
=======
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 px-4 py-3 text-sm text-red-700 dark:text-red-300">
                        {{ $errors->first() }}
                    </div>
                @endif
    
                <form method="POST" action="{{ route('login.store') }}" id="formLogin" class="" x-data="{ loading: false }" @submit="loading = true">
                    @csrf
    
                    <div class="mb-3 rounded-xs" >
                        <label class=" block text-xs font-medium text-muted ml-9 mb-2 tracking-wide uppercase">Email</label>
                        
                        <div class="flex columns-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="2.5em" height="2.5em" viewBox="0 0 24 24" class="mr-1" >
                                <path d="M0 0h24v24H0z" fill="none" />
                                <path fill="currentColor" d="M22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2zm-2 0l-8 5l-8-5zm0 12H4V8l8 5l8-5z" />
                            </svg>
                            <input type="email" placeholder="E-mail" 
                            class=" justify-end w-full bg-card border border-border rounded-lg px-4 py-3 text-parchment text-sm placeholder:text-muted/60 focus:outline-none focus:ring-1 focus:ring-gold focus:border-gold transition-colors"
                            id="email" name="email" 
                            required>
                        </div>
                    </div>
    
                    <div class="mb-3 rounded-xs">
                        <label class="block text-xs font-medium text-muted ml-9 mb-2 tracking-wide uppercase">Senha</label>
                        <div class="flex columns-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="2.5em" height="2.5em" viewBox="0 0 24 24">
                                <path d="M0 0h24v24H0z" fill="none" />
                                <path fill="currentColor" d="M12 17a2 2 0 0 1-2-2c0-1.11.89-2 2-2a2 2 0 0 1 2 2a2 2 0 0 1-2 2m6 3V10H6v10zm0-12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V10c0-1.11.89-2 2-2h1V6a5 5 0 0 1 5-5a5 5 0 0 1 5 5v2zm-6-5a3 3 0 0 0-3 3v2h6V6a3 3 0 0 0-3-3" />
                            </svg>
                            
                            <input type="password" placeholder="Senha" 
                            class="w-full bg-card border border-border rounded-lg px-4 py-3 text-parchment text-sm placeholder:text-muted/60 focus:outline-none focus:ring-1 focus:ring-gold focus:border-gold transition-colors" 
                            id="password" name="password" 
                            required>
                        </div>
                    </div>
                         
                     <div class="w-full py-4 rounded-lg text-sm font-semibold text-white focus:outline-none focus:ring-2 focus:ring-offset-2"> 
                        <button type="submit" :disabled="loading"
                            class="flex items-center rounded-sm w-full justify-center bg-[#3D2F2F] hover:bg-[#2F3D3D] cursor-pointer btn py-2 text-white disabled:opacity-50 disabled:cursor-not-allowed">
                            <span x-text="loading ? 'ENTRANDO...' : 'ENTRAR'">ENTRAR</span>
                        </button>
                    </div>
                </form>
    
                <div class="mb-3 text-sm text-blue-500 dark:text-cyan-300">
                    <a href="{{route('password.request')}}" class="text-decoration-none">Esqueci a senha</a>
>>>>>>> 958bf63b4bf321af49f0ceeb275750514f8e8a42
                </div>
 
                <div class="w-full py-2">
                    <button type="submit" class="flex w-full cursor-pointer items-center justify-center rounded-md bg-[#3D2F2F] py-3 text-sm font-semibold text-white hover:bg-[#2F3D3D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3D2F2F] focus-visible:ring-offset-2 sm:text-base">
                        ENTRAR
                    </button>
                </div>
            </form>
 
            <div class="mt-4 text-sm text-blue-600 sm:text-base dark:text-cyan-300">
                <a href="{{ route('password.request') }}">Esqueci a senha</a>
            </div>
 
            <div class="mt-2 text-sm sm:text-base">
                <a href="{{ route('usuarios.create') }}">Não tenho conta</a>
            </div>
        </div>
    </div>
</div>
 
@endsection
 