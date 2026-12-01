<div x-data="{ aberto: false }"
     @abrir-logout.window="aberto = true"
     @keydown.escape.window="aberto = false">

    <div x-show="aberto"
         x-cloak
         x-transition.opacity
         @click.self="aberto = false"
         class="fixed inset-0 z-[60] flex items-center justify-center overflow-y-auto bg-black/40 p-4 backdrop-blur-md"
         role="dialog"
         aria-modal="true"
         aria-labelledby="titulo-logout">

        <div x-show="aberto"
             x-transition
             class="w-full max-w-md rounded-2xl bg-[#3D2F2F] p-8 text-white shadow-2xl ring-1 ring-white/10 dark:bg-[#464a4f]">
            <h1 id="titulo-logout" class="text-xl font-bold">Sair da conta</h1>
            <p class="mt-2 text-sm text-white/70">Tem certeza que deseja sair?</p>

            <form method="POST" action="{{ route('logout') }}" class="mt-6 flex justify-end gap-3">
                @csrf
                <button type="button"
                        @click="aberto = false"
                        class="cursor-pointer rounded-lg px-4 py-2.5 text-sm font-medium text-white/70 transition hover:bg-white/10 hover:text-white">
                    Cancelar
                </button>
                <button type="submit"
                        class="cursor-pointer rounded-lg border border-white/20 bg-red-500 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
                    Sair
                </button>
            </form>
        </div>
    </div>
</div>
