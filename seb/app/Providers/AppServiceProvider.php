<?php

namespace App\Providers;

use App\Models\Aluno;
use App\Models\Livro;
use App\Models\Turma;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            $view->with('turmasNav', Auth::check()
                ? Turma::where('user_id', Auth::id())->orderBy('nome_turma')->get()
                : collect());

            $view->with('alunosNav', Auth::check()
<<<<<<< HEAD
                ? Aluno::with('turma')->orderBy('nome')->get()
                : collect());

            // Apenas livros com exemplar disponível: o estoque pode chegar a 0,
            // mas nunca fica negativo.
=======
                ? Aluno::with(['turma', 'emprestimo' => fn ($query) => $query->whereNull('data_devolucao')])
                    ->orderBy('nome')
                    ->get()
                : collect());

            // Apenas livros que podem ser emprestados (o último exemplar fica na biblioteca).
>>>>>>> 958bf63b4bf321af49f0ceeb275750514f8e8a42
            $view->with('livrosNav', Auth::check()
                ? Livro::where('estoque', '>', 0)->orderBy('titulo')->get()
                : collect());
        });
    }
}
