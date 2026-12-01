<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use App\Models\User;
use App\Support\ImagemStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Throwable;

class UserController extends Controller
{
    public function create()
    {
        return view('usuario.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'name' => 'required|string|max:255|regex:/^[\p{L}\s]+$/u',
            'email' => 'required|string|email:strict|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ], [
            'name.required' => 'O campo nome é obrigatório.',
            'name.regex' => 'O nome deve conter apenas letras e espaços válidos (sem símbolos ou acentos isolados).',
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.email' => 'Por favor, insira um endereço de e-mail válido.',
            'email.unique' => 'Já existe uma conta com esse e-mail.',
            'password.required' => 'O campo senha é obrigatório.',
            'password.min' => 'A senha precisa ter pelo menos 8 caracteres.',
        ]);

        $user = User::create($dados);
        Auth::login($user);
        $user->sendEmailVerificationNotification();

        return redirect()->route('verification.notice')
            ->with('status', 'Enviamos um link de verificação para o seu e-mail.');
    }

    public function edit(string $id)
    {
        abort_if(Auth::id() !== (int) $id, 403);

        $user = User::findOrFail($id);

        return view('usuario.edit', [
            'user' => $user,
            'turmas' => $user->turmas()->orderBy('nome_turma')->get(),
            'possuiEmprestimoAtivo' => $this->possuiEmprestimoAtivo($user),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        abort_if(Auth::id() !== (int) $id, 403);

        $user = User::findOrFail($id);

        $dados = $request->validate([
            'name' => 'required|string|max:255|regex:/^[\p{L}\s]+$/u',
            'email' => ['required', 'string', 'email:strict', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'password' => 'nullable|string|min:8',
        ], [
            'name.required' => 'O campo nome é obrigatório.',
            'name.regex' => 'O nome deve conter apenas letras e espaços válidos (sem símbolos ou acentos isolados).',
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.email' => 'Por favor, insira um endereço de e-mail válido.',
            'email.unique' => 'Já existe uma conta com esse e-mail.',
            'foto.image' => 'Envie um arquivo de imagem válido para a foto de perfil.',
            'foto.mimes' => 'A foto de perfil deve ser JPG, PNG ou WebP.',
            'foto.max' => 'A foto de perfil deve ter no máximo 2 MB.',
            'password.min' => 'A senha precisa ter pelo menos 8 caracteres.',
        ]);

        unset($dados['foto']);

        if (blank($dados['password'] ?? null)) {
            unset($dados['password']);
        }

        $fotoAnterior = $user->getRawOriginal('foto_url');

        if ($request->hasFile('foto')) {
            try {
                $dados['foto_url'] = ImagemStorage::salvar($request->file('foto'), 'fotos');
            } catch (Throwable $e) {
                report($e);

                return back()->withInput()->withErrors([
                    'foto' => 'Não foi possível enviar a foto. Tente novamente.',
                ]);
            }
        }

        $emailMudou = $dados['email'] !== $user->email;

        $user->update($dados);

        // Só apaga o arquivo antigo depois que o novo caminho foi salvo.
        if (isset($dados['foto_url'])) {
            ImagemStorage::remover($fotoAnterior);
        }

        // Ao trocar o e-mail, a conta precisa ser verificada novamente.
        if ($emailMudou) {
            $user->forceFill(['email_verified_at' => null])->save();
            $user->sendEmailVerificationNotification();

            return redirect()->route('verification.notice')
                ->with('status', 'E-mail atualizado. Enviamos um novo link de verificação.');
        }

        return redirect()->route('usuarios.edit', $user->id)
            ->with('status', 'Dados atualizados com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        abort_if(Auth::id() !== (int) $id, 403);

        $request->validate([
            'senha_exclusao' => ['required', 'current_password'],
        ], [
            'senha_exclusao.required' => 'Informe sua senha para excluir a conta.',
            'senha_exclusao.current_password' => 'A senha informada está incorreta.',
        ]);

        $user = User::findOrFail($id);

        // Contas com empréstimos em aberto não podem ser removidas.
        if ($this->possuiEmprestimoAtivo($user)) {
            return back()->withErrors([
                'senha_exclusao' => 'Sua conta possui empréstimos em aberto e não pode ser excluída.',
            ]);
        }

        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        $foto = $user->getRawOriginal('foto_url');

        $user->delete();

        ImagemStorage::remover($foto);

        return redirect()->route('login')->with('success', 'Conta excluída com sucesso.');
    }

    /**
     * Verifica se a conta possui algum empréstimo ainda não devolvido.
     */
    private function possuiEmprestimoAtivo(User $user): bool
    {
        return Emprestimo::withoutGlobalScope('user_turmas')
            ->whereHas('aluno.turma', fn ($query) => $query->where('user_id', $user->id))
            ->whereNull('data_devolucao')
            ->exists();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
