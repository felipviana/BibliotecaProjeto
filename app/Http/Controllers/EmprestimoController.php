<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use App\Models\Livro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmprestimoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $emprestimos = Emprestimo::with(['livro','funcionario'])
            ->orderBy('id','desc')
            ->get();

        return view('emprestimos.index', compact('emprestimos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $livros = Livro::orderBy('titulo')->get();
        return view('emprestimos.create',compact('livros'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'livro_id' => ['required', 'exists:livros,id'],
            'nome_leitor' => ['required', 'string', 'max:255'],
            'telefone_leitor' => ['required', 'string', 'max:20'],
            'data_emprestimo' => ['required', 'date'],
            'data_prevista_devolucao' => ['nullable', 'date'],
            'data_devolucao' => ['nullable', 'date']
        ]);

        $dados['funcionario_id'] = Auth::id();

        Emprestimo::create($dados);

        return redirect()->route('emprestimos.index')->with('ok','Empréstimo registrado!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Emprestimo $emprestimo)
    {
        $livros = Livro::orderBy('titulo')->get();
        return view('emprestimos.edit', compact('emprestimo','livros'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Emprestimo $emprestimo)
    {
        $dados = $request->validate([
            'livro_id' => ['required', 'exists:livros,id'],
            'nome_leitor' => ['required', 'string', 'max:255'],
            'telefone_leitor' => ['required', 'string', 'max:20'],
            'data_emprestimo' => ['required', 'date'],
            'data_prevista_devolucao' => ['nullable', 'date'],
            'data_devolucao' => ['nullable', 'date'],
        ]);

        $emprestimo->update($dados);

        return redirect()->route('emprestimos.index')->with('ok', 'Empréstimo atualizado!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Emprestimo $emprestimo)
    {
        $emprestimo->delete();
        return redirect()->route('emprestimos.index')->with('ok','Empréstimo excluído!');
    }
}
