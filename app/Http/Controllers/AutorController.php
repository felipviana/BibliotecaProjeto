<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AutorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $autores = Autor::orderBy('id', 'desc')->get();
        return view('autores.index', compact('autores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('autores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255']
        ]);

        Autor::create($dados);

        return redirect()->route('autores.index')->with('ok','Autor cadastrado!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Autor $autor)
    {
        return view('autores.edit', compact('autor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Autor $autor)
    {
        $dados = $request->validate([
            'nome' => ['required','string','max:255'],
        ]);

        $autor->update($dados);

        return redirect()->route('autores.index')->with('ok', 'Autor atualizado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Autor $autor)
    {
        try {
            $autor->delete();

            return redirect()
                ->route('autores.index')
                ->with('ok', 'Autor excluído!');
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return redirect()
                    ->route('autores.index')
                    ->with('erro', 'Não é possível excluir este autor porque existem livros vinculados a ele.');
            }

            throw $e;
        }
    }
}