@extends('layouts.app')
@section('createUser')
 
@push('scripts')
    @if ($errors->any())
        <script>
            Swal.fire({ icon: 'error', title: 'Não foi possível criar a conta', text: 'Verifique os campos abaixo.' });
        </script>
    @endif
@endpush
<<<<<<< HEAD
 
<div class="flex min-h-screen w-full items-center justify-center p-4 sm:p-6 lg:justify-start lg:pl-6 xl:pl-10">
    <div class="w-full max-w-md overflow-hidden rounded-2xl border border-gray-200 bg-[#e6eaf0] shadow-xl sm:max-w-lg dark:border-gray-700 dark:bg-[#464a4f]">
 
        <div class="px-6 pb-2 pt-8 text-center sm:px-10 sm:pt-12">
 
            <h1 class="text-2xl font-bold text-gray-900 sm:text-4xl dark:text-white">Criar conta</h1>
        </div>
 
        <div class="px-6 pb-8 pt-6 sm:px-10 sm:pb-12">
            <form method="POST" action="{{ route('usuarios.store') }}">
                @csrf
 
                <div class="mb-5">
                    <label for="nome" class="mb-2 ml-1 block text-xs font-medium uppercase tracking-wide text-gray-600 sm:text-sm dark:text-gray-300">Nome</label>
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="2rem" height="2rem" viewBox="0 0 32 32" class="shrink-0 text-gray-600 dark:text-gray-300" aria-hidden="true">
                            <path d="M0 0h32v32H0z" fill="none" />
                            <path fill="currentColor" d="M16 8a5 5 0 1 0 5 5a5 5 0 0 0-5-5" />
                            <path fill="currentColor" d="M16 2a14 14 0 1 0 14 14A14.016 14.016 0 0 0 16 2m7.993 22.926A5 5 0 0 0 19 20h-6a5 5 0 0 0-4.992 4.926a12 12 0 1 1 15.985 0" />
                        </svg>
 
                        <div class="min-w-0 flex-1">
                            <input type="text" placeholder="Nome do Usuário"
                                class="w-full rounded-lg border bg-white px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[#3D2F2F] focus:outline-none focus:ring-2 focus:ring-[#3D2F2F]/40 sm:py-3.5 sm:text-base dark:bg-[#3a3d41] dark:text-white @error('name') border-red-500 @else border-gray-300 dark:border-gray-600 @enderror"
                                id="nome" name="name" value="{{ old('name') }}" autocomplete="name" required>
                            @error('name')
                                <span class="mt-1 block text-xs text-red-500">{{ $message }}</span>
                            @enderror
=======

<div class="p-5">
    
    
    <div class="shadow-sm card rounded-xl bg-[#e6eaf0] dark:bg-[#464a4f]" style="width: 25rem">
                    
            <div class="card-header text-center p-8 rounded-top-xl">
                <h1 class="text-2xl font-bold card-title">Criar conta</h1>
            </div>  
    
            <div class="card-body p-6 mt-3">
    
                <form method="POST" action="{{ route('usuarios.store') }}" class="" x-data="{ loading: false }" @submit="loading = true">
                    @csrf
                    
                    <div class='mb-3 rounded-xs'>
                         <label class=" block text-xs font-medium text-muted ml-10 mb-2 tracking-wide uppercase">Nome</label>
                         <div class="flex columns-2">
                           <svg xmlns="http://www.w3.org/2000/svg" width="2.5em" height="2.5em" viewBox="0 0 32 32" class="mr-1">
                                <path d="M0 0h32v32H0z" fill="none" />
                                <path fill="currentColor" d="M16 8a5 5 0 1 0 5 5a5 5 0 0 0-5-5" />
                                <path fill="currentColor" d="M16 2a14 14 0 1 0 14 14A14.016 14.016 0 0 0 16 2m7.993 22.926A5 5 0 0 0 19 20h-6a5 5 0 0 0-4.992 4.926a12 12 0 1 1 15.985 0" />
                            </svg>
    
                            <div class="w-full">
                                <input type="text" placeholder="Nome do Usuario"  class=" justify-end w-full bg-card border @error('name') border-red-500 @else border-border @enderror rounded-lg px-4 py-3 text-parchment text-sm placeholder:text-muted/60 focus:outline-none focus:ring-1 focus:ring-gold focus:border-gold transition-colors"
                                id="nome" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <span class="text-red-500 text-xs ml-1 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
    
>>>>>>> 958bf63b4bf321af49f0ceeb275750514f8e8a42
                        </div>
                    </div>
                </div>
 
                <div class="mb-5">
                    <label for="email" class="mb-2 ml-1 block text-xs font-medium uppercase tracking-wide text-gray-600 sm:text-sm dark:text-gray-300">Email</label>
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="2rem" height="2rem" viewBox="0 0 24 24" class="shrink-0 text-gray-600 dark:text-gray-300" aria-hidden="true">
                            <path d="M0 0h24v24H0z" fill="none" />
                            <path fill="currentColor" d="M22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2zm-2 0l-8 5l-8-5zm0 12H4V8l8 5l8-5z" />
                        </svg>
 
                        <div class="min-w-0 flex-1">
                            <input type="email" placeholder="E-mail"
                                class="w-full rounded-lg border bg-white px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[#3D2F2F] focus:outline-none focus:ring-2 focus:ring-[#3D2F2F]/40 sm:py-3.5 sm:text-base dark:bg-[#3a3d41] dark:text-white @error('email') border-red-500 @else border-gray-300 dark:border-gray-600 @enderror"
                                id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                            @error('email')
                                <span class="mt-1 block text-xs text-red-500">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
 
                <div class="mb-5" x-data="{ valor: '', minimo: 8, showPassword: false }">
                    <label for="password" class="mb-2 ml-1 block text-xs font-medium uppercase tracking-wide text-gray-600 sm:text-sm dark:text-gray-300">
                        Senha
                    </label>
 
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="2rem" height="2rem" viewBox="0 0 24 24" class="shrink-0 text-gray-600 dark:text-gray-300" aria-hidden="true">
                            <path d="M0 0h24v24H0z" fill="none" />
                            <path fill="currentColor" d="M12 17a2 2 0 0 1-2-2c0-1.11.89-2 2-2a2 2 0 0 1 2 2a2 2 0 0 1-2 2m6 3V10H6v10zm0-12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V10c0-1.11.89-2 2-2h1V6a5 5 0 0 1 5-5a5 5 0 0 1 5 5v2zm-6-5a3 3 0 0 0-3 3v2h6V6a3 3 0 0 0-3-3" />
                        </svg>
 
                        <div class="relative min-w-0 flex-1">
                            <input :type="showPassword ? 'text' : 'password'" placeholder="Senha"
                                id="password" name="password"
                                autocomplete="new-password" required
                                x-model="valor"
                                class="w-full rounded-lg border px-4 py-3 pr-11 text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 sm:py-3.5 sm:text-base"
                                :class="{
                                    'bg-white dark:bg-[#3a3d41] dark:text-white border-gray-300 dark:border-gray-600 focus:border-[#3D2F2F] focus:ring-[#3D2F2F]/40': valor.length === 0,
                                    'bg-red-500/10 border-red-500 focus:ring-red-500': valor.length > 0 && valor.length < minimo,
                                    'bg-green-500/10 border-green-500 focus:ring-green-500': valor.length >= minimo
                                }">
<<<<<<< HEAD
                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute right-0 top-0 flex h-full items-center px-3 text-gray-500 hover:text-gray-800"
                                :aria-label="showPassword ? 'Esconder senha' : 'Mostrar senha'">
                                <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
 
                            @error('password')
                                <span class="mt-1 block text-xs text-red-500">{{ $message }}</span>
                            @enderror
                        </div>
=======
                                <button type="button" @click="showPassword = !showPassword" class="absolute top-3 right-0 flex items-center pr-3 text-muted hover:text-parchment focus:outline-none">
                                    <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                </button>
    
                                @error('password')
                                    <span class="text-red-500 text-xs ml-1 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                            
                        </div>                    
                    </div>
                         
                    <div class="w-full py-4 rounded-lg text-sm font-semibold text-white focus:outline-none focus:ring-2 focus:ring-offset-2"> 
                        <button type="submit" :disabled="loading"
                            class="flex items-center rounded-sm w-full justify-center bg-[#3D2F2F] hover:bg-[#2F3D3D] cursor-pointer btn py-2 text-white disabled:opacity-50 disabled:cursor-not-allowed">
                            <span x-text="loading ? 'CRIANDO...' : 'CRIAR CONTA'">CRIAR CONTA</span>
                        </button>
                    </div>
                </form>
                 <div class="mb-3 text-sm text-blue-500 dark:text-cyan-300">
                        <a href="{{route('login')}}" class="text-decoration-none">Já tenho conta</a>
>>>>>>> 958bf63b4bf321af49f0ceeb275750514f8e8a42
                    </div>
                </div>
 
                <div class="w-full py-2">
                    <button type="submit" class="flex w-full cursor-pointer items-center justify-center rounded-md bg-[#3D2F2F] py-3 text-sm font-semibold text-white hover:bg-[#2F3D3D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3D2F2F] focus-visible:ring-offset-2 sm:text-base">
                        CRIAR CONTA
                    </button>
                </div>
            </form>
 
            <div class="mt-4 text-sm text-blue-600 sm:text-base dark:text-cyan-300">
                <a href="{{ route('login') }}">Já tenho conta</a>
            </div>
        </div>
    </div>
</div>
 
@endsection
 