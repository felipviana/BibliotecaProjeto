<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class FuncionarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $funcionarios = Funcionario::orderBy('id', 'desc')->get();
        return view('funcionarios.index', compact('funcionarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('funcionarios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'name' => ['required','string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'cargo' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $dados['password'] = Hash::make($dados['password']);

        Funcionario::create($dados);

        return redirect()->route('funcionarios.index')->with('ok', 'Funcionário cadastrado!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Funcionario $funcionario)
    {
        return view('funcionarios.edit', compact('funcionario'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Funcionario $funcionario)
    {
        $dados = $request->validate([
            'name' => ['required','string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' .$funcionario->id],
            'cargo' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        if (!empty($dados['password'])) {
            $dados['password'] = Hash::make($dados['password']);
        } else {
            unset($dados['password']);
        }

        $funcionario->update($dados);

        return redirect()->route('funcionarios.index')->with('ok', 'Funcionário atualizado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Funcionario $funcionario)
    {
        if (Auth::id() === $funcionario->id) {
            return redirect()->route('funcionarios.index')->with('erro', 'Você não pode excluir seu próprio usuário!');
        }

        $funcionario->delete();

        return redirect()->route('funcionarios.index')->with('ok','Funcionário excluído!');
    }
}
