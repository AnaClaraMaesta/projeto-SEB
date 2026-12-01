@extends('livro.livrosPage')
@section('index')

    <div x-data class="bg-[#e6eaf0] text-black min-h-screen p-3 dark:bg-[#24272b] dark:text-white">
        <div class="mx-3 mt-1 mb-2 flex justify-between">
            <div class="justify-start">
                <a href="{{ route('livro.index') }}" class="inline-block text-sm text-gray-500 dark:text-gray-400 hover:underline">
                    &larr; Voltar
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="mx-3 mb-2 rounded-md border border-red-500 bg-red-500/10 px-4 py-3 text-sm text-red-700 dark:text-red-400">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="m-3 grid grid-cols-1 gap-4 lg:grid-cols-3">
            {{-- Capa --}}
            <div class="relative h-96 overflow-hidden rounded-lg bg-[#3D2F2F] text-white shadow-lg dark:bg-[#464a4f] lg:h-auto">
                <div class="absolute inset-0 overflow-hidden bg-black/25">
                    @if ($livro->capa_url)
                        <img src="{{ $livro->capa_url }}" alt="Capa de {{ $livro->titulo }}"
                            class="h-full w-full object-cover"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                        <div class="hidden absolute inset-0 items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-14 h-14 text-white/30" viewBox="0 0 16 16">
                                <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783z"/>
                            </svg>
                        </div>
                    @else
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-14 h-14 text-white/30" viewBox="0 0 16 16">
                                <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783z"/>
                            </svg>
                        </div>
                    @endif

                    {{-- Status --}}
                    <span class="absolute top-2 right-2">
                        @if ($livro->status === 'Disponível')
                            <span class="inline-block rounded-full bg-green-500/90 text-white border border-green-400/60 px-3 py-0.5 text-xs font-medium shadow">Disponível</span>
                        @elseif ($livro->status === 'Indisponível')
                            <span class="inline-block rounded-full bg-red-500/90 text-white border border-red-400/60 px-3 py-0.5 text-xs font-medium shadow">Indisponível</span>
                        @else
                            <span class="inline-block rounded-full bg-gray-500/90 text-white border border-gray-400/60 px-3 py-0.5 text-xs font-medium shadow">{{ $livro->status ?? 'N/A' }}</span>
                        @endif
                    </span>
                </div>
            </div>

            <div class="flex flex-col gap-4 lg:col-span-2">
                {{-- Informações --}}
                <div class="rounded-lg bg-white p-4 shadow-md dark:bg-[#3a3d41] sm:p-6">
                    <h1 class="break-words text-2xl font-bold leading-snug">{{ $livro->titulo }}</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $livro->autor }}</p>

                    <h2 class="mb-4 mt-6 border-t border-gray-200 pt-4 text-lg font-bold dark:border-gray-600">Informações do livro</h2>

                    <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">Código</dt>
                            <dd class="mt-0.5 text-base font-semibold">{{ $livro->codigo }}</dd>
                        </div>

                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">Ano de publicação</dt>
                            <dd class="mt-0.5 text-base font-semibold">{{ $livro->ano_publicacao }}</dd>
                        </div>

                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">Estoque</dt>
                            <dd class="mt-0.5 text-base font-semibold">{{ $livro->estoque }}</dd>
                        </div>

                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">
                                <a href="{{ route('emprestimo.index') }}"
                                   class="underline decoration-dotted underline-offset-2 transition hover:text-[#3D2F2F] hover:decoration-solid dark:hover:text-white">
                                    Seus empréstimos ativos
                                </a>
                            </dt>
                            <dd class="mt-0.5 text-base font-semibold">{{ $emprestimosAtivos }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6 flex flex-wrap gap-2">
                        <a href="{{ route('livro.codigoBarras', $livro) }}"
                            target="_blank" rel="noopener"
                            class="inline-flex cursor-pointer items-center rounded bg-[#3D2F2F] px-4 py-2 font-bold text-white hover:bg-[#2F3D3D]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M1.5 1.5a.5.5 0 0 0-1 0v2a.5.5 0 0 0 1 0v-2zm13 0a.5.5 0 0 1 1 0v2a.5.5 0 0 1-1 0v-2zM1 13.5a.5.5 0 0 0-1 0v2a.5.5 0 0 0 1 0v-2zm13 0a.5.5 0 0 1 1 0v2a.5.5 0 0 1-1 0v-2z"/>
                                <path d="M3 4h1v8H3V4zm2 0h1v8H5V4zm2 0h1v8H7V4zm2 0h1v8H9V4zm2 0h1v8h-1V4zm2 0h1v8h-1V4z"/>
                            </svg>
                            <span class="ml-1">Código de barras</span>
                        </a>

                        <button type="button"
                            class="inline-flex cursor-pointer items-center rounded bg-blue-500 px-4 py-2 font-bold text-white hover:bg-blue-700"
                            @click="$dispatch('abrir-edit-livro', {
                                livro: @js(array_merge(
                                    $livro->only(['id', 'titulo', 'autor', 'ano_publicacao', 'codigo', 'estoque']),
                                    ['capa_url' => $livro->capa_url]
                                ))
                            })">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z"/>
                            </svg>
                            <span class="ml-1">Editar livro</span>
                        </button>
                    </div>
                </div>

                {{-- Observação --}}
                <div class="rounded-lg bg-white p-4 shadow-md dark:bg-[#3a3d41] sm:p-6">
                    <h2 class="mb-1 text-lg font-bold">Observação</h2>
                    <p class="mb-3 text-sm text-gray-500 dark:text-gray-400">
                        Use este espaço para registrar alguma informação importante sobre o livro.
                    </p>

                    <form method="POST" action="{{ route('livro.observacao.update', $livro) }}">
                        @csrf
                        @method('PUT')

                        <textarea name="observacao" id="observacao" rows="5" maxlength="2000"
                            placeholder="Digite aqui a observação sobre o livro..."
                            class="w-full resize-none rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[#3D2F2F] focus:outline-none focus:ring-2 focus:ring-[#3D2F2F]/40 dark:border-gray-600 dark:bg-[#2f3236] dark:text-white dark:placeholder:text-gray-500">{{ old('observacao', $livro->observacao) }}</textarea>

                        <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                @if ($livro->observacao)
                                    Última atualização do livro: {{ $livro->updated_at?->format('d/m/Y H:i') }}
                                @else
                                    Nenhuma observação registrada.
                                @endif
                            </span>

                            <button type="submit"
                                class="cursor-pointer rounded bg-[#3D2F2F] px-4 py-2 font-bold text-white hover:bg-[#2F3D3D]">
                                Salvar observação
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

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
