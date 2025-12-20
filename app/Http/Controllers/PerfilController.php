<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PerfilController extends Controller
{
    public function edit(){
        return view('perfil.edit');
    }

    public function updateFoto(Request $request){
        $request->validate([
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $funcionario = auth()->user();

        if($funcionario->foto && Storage::disk('public')->exists($funcionario->foto)){
            Storage::disk('public')->delete($funcionario->foto);
        }

       $path = $request->file('foto')->store('perfil', 'public');

       $funcionario->foto = $path;
       $funcionario->save();

       return back()->with('ok', 'Foto atualizada!');
    }

    public function updateSenha(Request $request){
        $request->validate([
            'senha_atual' => ['required'],
            'senha' => ['required', 'min:8', 'confirmed'],
        ]);

        $funcionario = auth()->user();

        if(!Hash::check($request->senha_atual, $funcionario->password)){
            return back()->with('erro', 'Senha atual incorreta.');
        }

        $funcionario->password = Hash::make($request->senha);
        $funcionario->save();

        return back()->with('ok', 'Senha atualizada!');
    }

    public function destroyFoto()
{
    $funcionario = auth()->user();

    // se você salva o caminho em $user->foto (ex: "perfil/arquivo.png")
    if ($funcionario->foto && Storage::disk('public')->exists($funcionario->foto)) {
        Storage::disk('public')->delete($funcionario->foto);
    }

    $funcionario->foto = null;
    $funcionario->save();
    return back()->with('ok', 'Foto removida! Voltamos para a padrão.');
    }
}