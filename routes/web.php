<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\EmprestimoController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LivroController;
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
    

    Route::resource('autores', AutorController::class);
    Route::resource('livros', LivroController::class);
    Route::resource('emprestimos', EmprestimoController::class);
    Route::resource('funcionarios', FuncionarioController::class);
});