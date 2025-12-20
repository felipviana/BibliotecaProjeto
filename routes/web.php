<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\EmprestimoController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LivroController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\RelatorioMovimentacaoController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function (){

    Route::get('/', fn() => redirect()->route('home'));

    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::get('/relatorios/movimentacao', [RelatorioMovimentacaoController::class, 'index'])->name('relatorios.movimentacao');
    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::post('/perfil/foto', [PerfilController::class, 'updateFoto'])->name('perfil.foto');
    Route::delete('/perfil/foto', [PerfilController::class, 'destroyFoto'])->name('perfil.foto.destroy');
    Route::post('/perfil/senha', [PerfilController::class, 'updateSenha'])->name('perfil.senha');

    Route::resource('autores', AutorController::class)
        ->parameters(['autores' => 'autor']);
    Route::resource('livros', LivroController::class);
    Route::resource('emprestimos', EmprestimoController::class);
    Route::resource('funcionarios', FuncionarioController::class);
});