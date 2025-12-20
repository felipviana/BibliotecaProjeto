<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Livro;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class LivroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $livros = Livro::with('autor')->orderBy('id','desc')->get();
        return view('livros.index', compact('livros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $autores = Autor::orderBy('nome')->get();
        return view('livros.create', compact('autores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'autor_id' => ['required', 'exists:autores,id'],
            'titulo' => ['required', 'string', 'max:255'],
            'editora' => ['nullable', 'string', 'max:255'],
            'data_lancamento' => ['nullable', 'date'],
            'estoque' => ['required', 'integer', 'min:0'],
        ]);

        Livro::create($dados);

        return redirect()->route('livros.index')->with('ok', 'Livro cadastrado!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Livro $livro)
    {
        $autores = Autor::orderBy('nome')->get();
        return view('livros.edit', compact('livro', 'autores'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Livro $livro)
    {
        $dados = $request->validate([
            'autor_id' => ['required', 'exists:autores,id'],
            'titulo' => ['required', 'string', 'max:255'],
            'editora' => ['nullable', 'string', 'max:255'],
            'data_lancamento' => ['nullable', 'date'],
            'estoque' => ['required', 'integer', 'min:0'],
        ]);

        $livro->update($dados);

        return redirect()->route('livros.index')->with('ok', 'Livro atualizado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Livro $livro)
{
    try {
        $livro->delete();

        return redirect()
            ->route('livros.index')
            ->with('ok', 'Livro excluído!');
    } catch (QueryException $e) {

        if ($e->getCode() === '23000') {
            return redirect()
                ->route('livros.index')
                ->with('erro', 'Não é possível excluir este livro porque ele possui movimentações (empréstimos/devoluções) registradas.');
        }

        throw $e;
    }
    }
}