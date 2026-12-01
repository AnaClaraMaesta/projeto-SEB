<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SEB</title>
    <style>[x-cloak]{display:none!important}</style>
    <script>
        (function () {
            const temaSalvo = localStorage.getItem('theme');
            const prefereEscuro = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const escuro = temaSalvo ? temaSalvo === 'dark' : prefereEscuro;

            document.documentElement.classList.toggle('dark', escuro);
            document.documentElement.style.colorScheme = escuro ? 'dark' : 'light';
        })();
    </script>
    @stack('styles')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @custom-variant dark (&:where(.dark, .dark *));
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-white dark:bg-[#24272b] dark:text-white">
        
            <div class="flex">
                @yield('login')
                @yield('createUser')
            </div>

            <div class="flex">
                 @yield('forgot-password')
                 @yield('reset-password')
            </div>
     @auth
        <x-modal-aluno :turmas="$turmasNav" />
        <x-modal-livro />
<<<<<<< HEAD
        <x-modal-turma />
        <x-modal-emprestimo :alunos="$alunosNav" :livros="$livrosNav" />
        <x-modal-logout />
=======
          <x-modal-turma />
          <x-modal-emprestimo :alunos="$alunosNav" :livros="$livrosNav" />
>>>>>>> 958bf63b4bf321af49f0ceeb275750514f8e8a42
        @yield('turmas')
        @yield('alunos')
        @yield('livros')
        @yield('edit-user')
        @yield('emprestimo')
        @yield('logout')
    @endauth
    @stack('scripts')
</body>
</html>
