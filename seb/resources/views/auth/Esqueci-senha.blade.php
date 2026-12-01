@extends('layouts.app')
@section('forgot-password')

<div class="flex min-h-screen w-full items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-md overflow-hidden rounded-2xl border border-gray-200 bg-[#e6eaf0] shadow-xl dark:border-gray-700 dark:bg-[#464a4f]">

<<<<<<< HEAD
        <div class="p-6 text-center sm:p-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Redefinir Senha</h1>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Enviaremos um link de redefinição para o seu e-mail.</p>
        </div>

        <div class="px-6 pb-8 sm:px-8">
            <form method="POST" action="{{ route('password.email') }}">
=======
    <div class="shadow-sm card rounded-xl bg-[#e6eaf0] dark:bg-[#464a4f]" style="width: 25rem">
    
        <div class="card-body p-6 mt-3">
            <form method="POST" action="{{ route('password.email') }}" x-data="{ loading: false }" @submit="loading = true">
>>>>>>> 958bf63b4bf321af49f0ceeb275750514f8e8a42
                @csrf

                <div class="mb-4">
                    <label for="email" class="mb-2 ml-1 block text-xs font-medium uppercase tracking-wide text-gray-600 dark:text-gray-300">Email</label>
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="2rem" height="2rem" viewBox="0 0 24 24" class="shrink-0 text-gray-600 dark:text-gray-300" aria-hidden="true">
                            <path d="M0 0h24v24H0z" fill="none" />
                            <path fill="currentColor" d="M22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2zm-2 0l-8 5l-8-5zm0 12H4V8l8 5l8-5z" />
                        </svg>
                        <input type="email" placeholder="E-mail"
                            class="min-w-0 flex-1 rounded-lg border bg-white px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[#3D2F2F] focus:outline-none focus:ring-2 focus:ring-[#3D2F2F]/40 dark:bg-[#3a3d41] dark:text-white @error('email') border-red-500 @else border-gray-300 dark:border-gray-600 @enderror"
                            id="email" name="email"
                            value="{{ old('email') }}"
                            autocomplete="email" required autofocus>
                    </div>
                    @error('email')
                        <span class="mt-1 block text-xs text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                @if (session('status'))
                    <div class="mb-4 rounded-md border border-green-200 bg-green-100 p-3 text-center text-sm font-medium text-green-800 dark:border-green-800 dark:bg-green-900/30 dark:text-green-300">
                        {{ session('status') }}
                    </div>
                @endif
<<<<<<< HEAD

                <div class="mb-3 mt-3 flex items-center justify-center rounded-md bg-[#3D2F2F] hover:bg-[#2F3D3D]">
                    <button type="submit" class="flex w-full cursor-pointer items-center justify-center rounded-md py-2.5 text-sm font-semibold text-white">
                        ENVIAR EMAIL
                    </button>
=======
    
                @error('email')
                <span style="color: #700909; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
    
                <div class="  flex items-center justify-center mt-3 mb-3 rounded-sm bg-[#3D2F2F] hover:bg-[#2F3D3D] cursor-pointer "> 
                 <button type="submit" :disabled="loading" class="flex items-center justify-center btn btn-primary py-2 text-white w-full disabled:opacity-50 disabled:cursor-not-allowed">
                     <span x-text="loading ? 'ENVIANDO...' : 'ENVIAR EMAIL'">ENVIAR EMAIL</span>
                 </button>
>>>>>>> 958bf63b4bf321af49f0ceeb275750514f8e8a42
                </div>
            </form>

            <div class="mt-2 text-sm text-blue-600 dark:text-cyan-300">
                <a href="{{ route('login') }}">Lembrei a senha</a>
            </div>
        </div>
    </div>
</div>

@endsection
