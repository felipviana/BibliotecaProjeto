<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\Request;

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
    public function edit(Autor $autores)
    {
        return view('autores.edit', ['autor' => $autores]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Autor $autores)
    {
        $dados = $request->validate([
            'nome' => ['required','string','max:255'],
        ]);

        $autores->update($dados);

        return redirect()->route('autores.index')->with('ok', 'Autor atualizado!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Autor $autores)
    {
        $autores->delete();
        return redirect()->route('autores.index')->with('ok', 'Autor excluído!');
    }
}
