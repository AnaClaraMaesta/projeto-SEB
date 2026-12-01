@extends('turma.turmasPage')
@section('dashboard')
 
@php
    $turnos = [
        'manha' => 'Manhã',
        'tarde' => 'Tarde',
        'noite' => 'Noite',
        'integral' => 'Integral',
    ];
@endphp
 
<div x-data class="bg-[#e6eaf0] text-black min-h-screen p-3 dark:bg-[#24272b] dark:text-white">
    <div class="m-3 flex flex-wrap items-center justify-between gap-2">
 
        <div class="flex flex-wrap gap-2">
 
            <button
                @click="$dispatch('abrir-add-turma')"
                class="btn cursor-pointer text-white bg-[#3D2F2F] hover:bg-[#2F3D3D] px-4 py-2 rounded-md whitespace-nowrap">
                Adicionar turma
            </button>
 
            <a
                href="{{ route('turma.pdf', request()->except('page')) }}"
                class="btn cursor-pointer text-white bg-[#3D2F2F] hover:bg-[#2F3D3D] px-4 py-2 rounded-md whitespace-nowrap">
                Emitir relatório
            </a>
        </div>
 
        <form class="w-full max-w-2xl" method="GET" action="{{ route('turma.index') }}">
            <div x-data="{ open_filter: false }" @click.away="open_filter = false" class="relative flex rounded-md bg-[#3D2F2F] text-white">
                <button @click="open_filter = !open_filter" type="button" class="z-10 inline-flex shrink-0 cursor-pointer items-center rounded-l-md bg-[#3D2F2F] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#2F3D3D] focus:outline-none focus:ring-2 focus:ring-white/50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white/80 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                </button>
 
                <div x-show="open_filter" x-cloak class="absolute left-0 top-full z-20 mt-1 w-44 rounded-md bg-[#3D2F2F] shadow-lg">
                    <select
                        name="turno_turma"
                        onchange="this.form.submit()"
                        class="w-full rounded-md bg-white p-2 text-sm font-medium text-gray-900" aria-label="Filtrar por turno">
                        <option value="">Todos os turnos</option>
                        @foreach ($turnos as $valor => $nome)
                            <option value="{{ $valor }}" @selected(request('turno_turma') === $valor) class="block rounded-md p-2">
                                {{ $nome }}
                            </option>
                        @endforeach
                    </select>
                </div>
 
                <input type="search" value="{{ $search }}" name="search"
<<<<<<< HEAD
                    class="block w-full min-w-0 border border-transparent bg-white px-3 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-white/50" placeholder="Buscar por turma, turno ou nível">
 
                <button type="submit" class="inline-flex shrink-0 cursor-pointer items-center rounded-r-md bg-[#3D2F2F] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#2F3D3D] focus:outline-none focus:ring-2 focus:ring-white/50">
                    <svg class="w-4 h-4 me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
                    Buscar
                </button>
 
                @if ($search)
=======
                class="px-3 py-2.5 bg-neutral-secondary-medium border text-heading text-sm focus:ring-brand focus:border-brand block w-full placeholder:text-body" placeholder="Buscar por turma, turno ou nível">
                    <button type="submit" class="inline-flex items-center box-border border text-white bg-[#3D2F2F] box-border border cursor-pointer hover:bg-[#2F3D3D] box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-e-base text-sm px-4 py-2.5 focus:outline-none">
                        <svg class="w-4 h-4 me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
                        Buscar
                    </button>

                 @if ($search)
>>>>>>> 958bf63b4bf321af49f0ceeb275750514f8e8a42
                    <a href="{{ route('turma.index') }}"
                        class="inline-flex shrink-0 cursor-pointer items-center rounded-r-md bg-[#3D2F2F] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#2F3D3D] focus:outline-none focus:ring-2 focus:ring-white/50">
                        Limpar
                    </a>
                @endif
            </div>
        </form>
    </div>
 
    <div class="m-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
    @forelse ($turmas as $turma)
        <div class="relative flex cursor-pointer flex-col overflow-hidden rounded-lg bg-[#3D2F2F] text-white shadow-lg transition-transform duration-300 ease-out hover:scale-[1.02] dark:bg-[#464a4f]"
            @if ($turma->cor) style="background-color: {{ $turma->cor }}; color: {{ $turma->cor_texto }};" @endif>
 
            {{-- Link invisível que cobre o card inteiro --}}
            <a href="{{ route('turma.show', $turma->id) }}" class="absolute inset-0 z-0"
                aria-label="Abrir turma {{ $turma->nome_turma }}">
            </a>
 
            <div class="p-4 border-b border-white/10">
                <h2 class="break-words text-lg font-bold">{{ $turma->nome_turma }}</h2>
            </div>
 
            <div class="p-4 flex-1">
                @if ($turma->ano_turma == 'fundamentali')
                    <p class="{{ $turma->cor ? 'opacity-80' : 'text-gray-300' }}">Fundamental I</p>
                @endif
                @if ($turma->ano_turma == 'fundamentalii')
                    <p class="{{ $turma->cor ? 'opacity-80' : 'text-gray-300' }}">Fundamental II</p>
                @endif
                @if ($turma->ano_turma == 'em')
                    <p class="{{ $turma->cor ? 'opacity-80' : 'text-gray-300' }}">Ensino Médio</p>
                @endif
<<<<<<< HEAD
 
                <p class="{{ $turma->cor ? 'opacity-80' : 'text-gray-300' }}">
                    {{ $turnos[$turma->turno_turma] ?? $turma->turno_turma }}
=======

                <p class="mt-2 {{ $turma->cor ? 'opacity-80' : 'text-gray-300' }}">
                    Responsável: {{ $turma->user?->name ?? 'Não definido' }}
>>>>>>> 958bf63b4bf321af49f0ceeb275750514f8e8a42
                </p>
            </div>
 
            {{-- Rodapé: deixa o clique passar para o link, exceto nos botões --}}
            <div class="pointer-events-none relative z-10 flex justify-end p-4">
 
                {{-- editar --}}
                <button type="button"
                    class="pointer-events-auto cursor-pointer bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded ml-2"
                    aria-label="Editar turma {{ $turma->nome_turma }}"
                    @click="$dispatch('abrir-edit-turma', {
<<<<<<< HEAD
                        turma: @js($turma->only(['id', 'nome_turma', 'turno_turma', 'ano_turma', 'cor']))
                    })">
=======
                    turma: @js($turma->only(['id', 'nome_turma', 'turno_turma', 'ano_turma', 'cor']))
                })">
>>>>>>> 958bf63b4bf321af49f0ceeb275750514f8e8a42
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                        <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                        <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z"/>
                    </svg>
                </button>
 
                {{-- deletar --}}
                <button type="button"
                    class="pointer-events-auto cursor-pointer bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-2"
                    aria-label="Excluir turma {{ $turma->nome_turma }}"
                    @click="$dispatch('abrir-del-turma', {
                        turma: @js($turma->only(['id', 'nome_turma']))
                    })">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                        <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                        <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                    </svg>
                </button>
            </div>
        </div>
 
    @empty
 
        <div class="col-span-full flex flex-col items-center justify-center text-center py-16 w-full">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="size-16 mb-3 text-gray-400 dark:text-gray-500" viewBox="0 0 16 16">
                <path d="M0 2a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1v7.5a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1 1 12.5V5a1 1 0 0 1-1-1zm2 3v7.5A1.5 1.5 0 0 0 3.5 14h9a1.5 1.5 0 0 0 1.5-1.5V5H2zm13-3H1V2h14v1z"/>
            </svg>
            <p class="text-gray-500 dark:text-gray-400">Nenhuma turma encontrada.</p>
        </div>
 
    @endforelse
    </div>
 
    <div class="m-3 overflow-x-auto">
        {{ $turmas->links() }}
    </div>
 
</div>
 
@if (session('error') || $errors->any())
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 5000)"
            x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-4"
            class="fixed bottom-4 left-1/2 z-50 flex w-[calc(100%-2rem)] max-w-md -translate-x-1/2 items-center gap-3
                   rounded-lg border border-red-500 bg-red-500/10 backdrop-blur
                   px-5 py-3 shadow-lg text-sm text-red-600 dark:text-red-400"
            role="alert"
        >
            <span>{{ session('error') ?: $errors->first() }}</span>
            <button type="button" @click="show = false" class="ml-2 opacity-70 hover:opacity-100" aria-label="Fechar">✕</button>
        </div>
@endif
 
@if (session('success'))
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 4000)"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-4"
        class="fixed bottom-4 left-1/2 z-50 flex w-[calc(100%-2rem)] max-w-md -translate-x-1/2 items-center gap-3
               rounded-lg border border-green-500 bg-green-500/10 backdrop-blur
               px-5 py-3 shadow-lg text-sm text-green-600 dark:text-green-400"
        role="status"
    >
        <span>{{ session('success') }}</span>
        <button type="button" @click="show = false" class="ml-2 opacity-70 hover:opacity-100" aria-label="Fechar">✕</button>
    </div>
@endif
@endsection
 