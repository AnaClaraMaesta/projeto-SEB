@props([
    'action',
    'search' => null,
    'ordem' => null,
    'turma' => null,
])

@php
    $parametrosLimpeza = array_filter([
        'ordem' => $ordem,
        'turma_id' => $turma,
    ], fn ($valor) => filled($valor));
    $linkLimpar = $parametrosLimpeza
        ? $action.'?'.http_build_query($parametrosLimpeza)
        : $action;
@endphp

<form method="GET" action="{{ $action }}" class="max-w-2xl w-full sm:w-auto" role="search">
    @if ($ordem)
        <input type="hidden" name="ordem" value="{{ $ordem }}">
    @endif

    @if (filled($turma))
        <input type="hidden" name="turma_id" value="{{ $turma }}">
    @endif

    <div class="flex items-center gap-2">
        <div class="relative flex flex-1 rounded-md bg-[#3D2F2F] text-white">
            <input type="search" value="{{ $search }}" name="search"
                class="block w-full min-w-0 rounded-l-md border border-transparent bg-white px-3 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-white/50"
                placeholder="Buscar aluno pelo nome"
                aria-label="Buscar aluno pelo nome">

            <button type="submit" class="inline-flex shrink-0 cursor-pointer items-center rounded-r-md bg-[#3D2F2F] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#2F3D3D] focus:outline-none focus:ring-2 focus:ring-white/50">
                <svg class="w-4 h-4 me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
                Buscar
            </button>
        </div>

        @if (filled($search))
            <a href="{{ $linkLimpar }}"
                class="inline-flex shrink-0 items-center rounded-md bg-[#3D2F2F] px-4 py-2.5 text-sm text-white hover:bg-[#2F3D3D] focus:outline-none focus:ring-2 focus:ring-white/50">
                Limpar
            </a>
        @endif
    </div>
</form>
