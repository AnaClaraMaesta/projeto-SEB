<div x-data="{
        open_nav: true,
        mobile_open: false,
        dark: document.documentElement.classList.contains('dark'),
        toggleTheme() {
            this.dark = ! this.dark;
            document.documentElement.classList.toggle('dark', this.dark);
            document.documentElement.style.colorScheme = this.dark ? 'dark' : 'light';
            localStorage.setItem('theme', this.dark ? 'dark' : 'light');
        }
     }"
     x-effect="document.body.classList.toggle('overflow-hidden', mobile_open)"
     @resize.window="if (window.innerWidth >= 1024) mobile_open = false"
     @keydown.escape.window="mobile_open = false"
     class="contents">

    {{-- Barra superior (apenas em telas pequenas) --}}
    <div class="fixed inset-x-0 top-0 z-30 flex h-14 items-center gap-2 bg-[#3D2F2F] px-3 text-white shadow-md dark:bg-[#464a4f] lg:hidden">
        <button type="button"
                @click="mobile_open = true"
                class="cursor-pointer rounded-md p-2 hover:bg-[#2F3D3D] focus:outline-none focus-visible:ring-2 focus-visible:ring-white/70"
                aria-label="Abrir menu"
                aria-controls="menu-principal"
                :aria-expanded="mobile_open.toString()">
            <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="currentColor" fill-rule="evenodd" d="M3.5 5a1 1 0 0 0 0 2h17a1 1 0 1 0 0-2zm-1 7a1 1 0 0 1 1-1h17a1 1 0 1 1 0 2h-17a1 1 0 0 1-1-1m0 6.001a1 1 0 0 1 1-1h17a1 1 0 1 1 0 2h-17a1 1 0 0 1-1-1" clip-rule="evenodd"/>
            </svg>
        </button>

        <a href="{{ route('turma.index') }}" class="text-base font-semibold tracking-wide">SEB</a>

        <button type="button"
                @click="toggleTheme()"
                class="ml-auto cursor-pointer rounded-md p-2 hover:bg-[#2F3D3D] focus:outline-none focus-visible:ring-2 focus-visible:ring-white/70"
                :aria-label="dark ? 'Ativar tema claro' : 'Ativar tema escuro'"
                :aria-pressed="dark.toString()"
                :title="dark ? 'Ativar tema claro' : 'Ativar tema escuro'">
            <svg x-show="! dark" x-cloak xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
            </svg>
            <svg x-show="dark" x-cloak xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
            </svg>
        </button>
    </div>

    {{-- Fundo do menu lateral no celular --}}
    <div x-show="mobile_open"
         x-cloak
         x-transition.opacity
         @click="mobile_open = false"
         class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm lg:hidden"
         aria-hidden="true"></div>

    <header id="menu-principal"
            :class="[open_nav ? 'lg:w-56' : 'lg:w-14', mobile_open ? 'translate-x-0' : '-translate-x-full lg:translate-x-0']"
            class="fixed left-0 top-0 z-50 flex h-screen w-64 shrink-0 flex-col overflow-hidden bg-[#3D2F2F] text-white shadow-md transition-all duration-300 dark:bg-[#464a4f] lg:sticky lg:z-auto">

        <div class="flex shrink-0 items-center justify-between p-2" :class="open_nav ? 'lg:justify-end' : 'lg:justify-center'">
            <button type="button"
                    @click="mobile_open = false"
                    class="cursor-pointer rounded-md p-2 hover:bg-[#2F3D3D] lg:hidden"
                    aria-label="Fechar menu">
                <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="currentColor" d="M18.3 5.71a1 1 0 0 0-1.41 0L12 10.59 7.11 5.7A1 1 0 0 0 5.7 7.11L10.59 12 5.7 16.89a1 1 0 1 0 1.41 1.41L12 13.41l4.89 4.89a1 1 0 0 0 1.41-1.41L13.41 12l4.89-4.89a1 1 0 0 0 0-1.41"/>
                </svg>
            </button>

            <button type="button"
                    @click="open_nav = ! open_nav"
                    class="hidden cursor-pointer rounded-md p-2 hover:bg-[#2F3D3D] lg:block"
                    aria-label="Mostrar ou esconder menu"
                    :aria-expanded="open_nav.toString()">
                <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="currentColor" fill-rule="evenodd" d="M3.5 5a1 1 0 0 0 0 2h17a1 1 0 1 0 0-2zm-1 7a1 1 0 0 1 1-1h17a1 1 0 1 1 0 2h-17a1 1 0 0 1-1-1m0 6.001a1 1 0 0 1 1-1h17a1 1 0 1 1 0 2h-17a1 1 0 0 1-1-1" clip-rule="evenodd"/>
                </svg>
            </button>
        </div>

        <div x-show="open_nav || mobile_open"
             x-cloak
             x-transition.opacity
             class="flex w-full flex-col gap-2 overflow-y-auto whitespace-nowrap pb-6">

            <div x-data="{ open_user: false }" class="relative p-2">
                <button type="button" @click="open_user = ! open_user"
                        class="flex w-full cursor-pointer items-center justify-between gap-3 rounded-md p-3 hover:bg-[#2F3D3D]"
                        :aria-expanded="open_user.toString()"
                        aria-label="Menu da conta">
                    <span class="relative inline-flex size-8 shrink-0 items-center justify-center overflow-hidden rounded-full bg-white/10">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>

                        @if (auth()->user()->foto_url)
                            <img src="{{ auth()->user()->foto_url }}" alt="Foto de {{ auth()->user()->name }}"
                                 class="absolute inset-0 h-full w-full object-cover"
                                 x-on:error="$el.remove()">
                        @endif
                    </span>

                    <span class="min-w-0 flex-1 truncate text-left text-sm font-medium">{{ auth()->user()->name }}</span>

                    <svg class="h-4 w-4 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': open_user }" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="open_user"
                     x-cloak
                     @click.away="open_user = false"
                     x-transition
                     class="m-2 rounded-md">
                    <a href="{{ route('usuarios.edit', auth()->id()) }}"
                       class="block w-full rounded-md p-2 hover:bg-[#2F3D3D]">
                        PERFIL
                    </a>

                    <a href="{{ route('usuarios.logout') }}"
                       @click.prevent="$dispatch('abrir-logout'); open_user = false; mobile_open = false"
                       class="block w-full rounded-md p-2 text-red-400 hover:bg-[#2F3D3D]">
                        SAIR
                    </a>
                </div>
            </div>

            <nav class="flex flex-col gap-1 p-2" aria-label="Menu principal">
                <div x-data="{ open_alunos: false }" class="relative">
                    <button type="button" @click="open_alunos = ! open_alunos"
                            class="flex w-full cursor-pointer items-center justify-between rounded-md p-3 hover:bg-[#2F3D3D]"
                            :aria-expanded="open_alunos.toString()">
                        ALUNOS
                        <svg class="h-4 w-4 transition-transform duration-200" :class="{ 'rotate-180': open_alunos }" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div x-show="open_alunos" x-cloak x-transition
                         @click.outside="open_alunos = false"
                         class="m-2 bg-[#3D2F2F] dark:bg-[#464a4f]">
                        <a href="#" @click.prevent="$dispatch('abrir-add-aluno'); open_alunos = false; mobile_open = false"
                           class="block w-full rounded-md p-2 hover:bg-[#2F3D3D]">
                            CADASTRAR
                        </a>

                        <a href="{{ route('aluno.index') }}"
                           class="block w-full rounded-md p-2 hover:bg-[#2F3D3D]">
                            CONSULTAR
                        </a>
                    </div>
                </div>

                <div x-data="{ open_turma: false }" class="relative">
                    <button type="button" @click="open_turma = ! open_turma"
                            class="flex w-full cursor-pointer items-center justify-between rounded-md p-3 hover:bg-[#2F3D3D]"
                            :aria-expanded="open_turma.toString()">
                        TURMA
                        <svg class="h-4 w-4 transition-transform duration-200" :class="{ 'rotate-180': open_turma }" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div x-show="open_turma" x-cloak x-transition
                         @click.outside="open_turma = false"
                         class="m-2 bg-[#3D2F2F] dark:bg-[#464a4f]">
                        <a href="#" @click.prevent="$dispatch('abrir-add-turma'); open_turma = false; mobile_open = false"
                           class="block w-full rounded-md p-2 hover:bg-[#2F3D3D]">
                            CADASTRAR
                        </a>

                        <a href="{{ route('turma.index') }}"
                           class="block w-full rounded-md p-2 hover:bg-[#2F3D3D]">
                            CONSULTAR
                        </a>
                    </div>
                </div>

<<<<<<< HEAD
                <div x-data="{ open_livro: false }" class="relative">
                    <button type="button" @click="open_livro = ! open_livro"
                            class="flex w-full cursor-pointer items-center justify-between rounded-md p-3 hover:bg-[#2F3D3D]"
                            :aria-expanded="open_livro.toString()">
                        LIVROS
                        <svg class="h-4 w-4 transition-transform duration-200" :class="{ 'rotate-180': open_livro }" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div x-show="open_livro" x-cloak x-transition
                         @click.outside="open_livro = false"
                         class="m-2 bg-[#3D2F2F] dark:bg-[#464a4f]">
                        <a href="#" @click.prevent="$dispatch('abrir-add-livro'); open_livro = false; mobile_open = false"
                           class="block w-full rounded-md p-2 hover:bg-[#2F3D3D]">
                            CADASTRAR
                        </a>

                        <a href="{{ route('livro.index') }}"
                           class="block w-full rounded-md p-2 hover:bg-[#2F3D3D]">
                            CONSULTAR
                        </a>
                    </div>
                </div>

                <div x-data="{ open_emprestimo: false }" class="relative">
                    <button type="button" @click="open_emprestimo = ! open_emprestimo"
                            class="flex w-full cursor-pointer items-center justify-between rounded-md p-3 hover:bg-[#2F3D3D]"
                            :aria-expanded="open_emprestimo.toString()">
                        EMPRÉSTIMOS
                        <svg class="h-4 w-4 transition-transform duration-200" :class="{ 'rotate-180': open_emprestimo }" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div x-show="open_emprestimo" x-cloak x-transition
                         @click.outside="open_emprestimo = false"
                         class="m-2 bg-[#3D2F2F] dark:bg-[#464a4f]">
                        <a href="#" @click.prevent="$dispatch('abrir-add-emprestimo'); open_emprestimo = false; mobile_open = false"
                           class="block w-full rounded-md p-2 hover:bg-[#2F3D3D]">
                            CADASTRAR
                        </a>

                        <a href="{{ route('emprestimo.index') }}"
                           class="block w-full rounded-md p-2 hover:bg-[#2F3D3D]">
                            CONSULTAR
                        </a>
                    </div>
                </div>
            </nav>
        </div>
=======
                            <div class="p-0.5"> 
                             <a href="{{ route('turma.index') }}" 
                             {{-- @click.prevent="$dispatch('abrir-consultar-turma'); open_turma = false" --}}
                            class="block w-full p-2 rounded-md hover:bg-[#2F3D3D]">
                                 CONSULTAR
                             </a>
                         </div>
                     </div>
                 </div>
         
                 <div x-data="{ open_livro: false }" class="relative">
         
                     <button @click="open_livro = !open_livro" 
                        class="cursor-pointer p-3 w-full flex items-center justify-between hover:bg-[#2F3D3D] rounded-md">
                         LIVROS  
                         
                         <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': open_livro}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                         </svg>
                     </button>
         
                     <div
                         x-show="open_livro" 
                         @click.away="open_livro = false"
                         x-transition
                         class="m-2 bg-[#3D2F2F] dark:bg-[#464a4f]"
                        >
                        <div class="p-0.5">
                                <a href="#"
                                @click.prevent="$dispatch('abrir-add-livro'); open_livro = false"
                                class="block w-full p-2 rounded-md hover:bg-[#2F3D3D]">
                                    CADASTRAR
                                </a>
                            </div>
>>>>>>> 958bf63b4bf321af49f0ceeb275750514f8e8a42

        <div class="mt-auto shrink-0 border-t border-white/10 p-2">
            <button type="button"
                    @click="toggleTheme()"
                    class="flex w-full cursor-pointer items-center gap-3 rounded-md p-3 hover:bg-[#2F3D3D] focus:outline-none focus-visible:ring-2 focus-visible:ring-white/70"
                    :class="{ 'lg:justify-center': ! open_nav }"
                    :aria-label="dark ? 'Ativar tema claro' : 'Ativar tema escuro'"
                    :aria-pressed="dark.toString()"
                    :title="dark ? 'Ativar tema claro' : 'Ativar tema escuro'">
                <svg x-show="! dark" x-cloak xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 shrink-0" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                </svg>
                <svg x-show="dark" x-cloak xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 shrink-0" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                </svg>
                <span x-show="open_nav || mobile_open"
                      x-cloak
                      x-text="dark ? 'Tema claro' : 'Tema escuro'"
                      class="whitespace-nowrap text-sm font-medium"></span>
            </button>
        </div>
    </header>
</div>
