<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaginaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/ola', function () {
    return 'Olá, Laravel!';
});

Route::get('/curso/ads', function () {
    return 'Curso de Análise e Desenvolvimento de Sistemas';
});

Route::get('/curso/web', function () {
    return 'Disciplina Programação Web I';
});

Route::view('/sobre', 'sobre', ['mensagem' => 'Esta é a página Sobre']);
Route::view('/contato', 'contato', ['mensagem' => 'Página de Contato']);
Route::view('/institucional/missao', 'missao');

Route::get('/empresa', [PaginaController::class, 'empresa']);
Route::get('/servicos', [PaginaController::class, 'servicos']);
Route::get('/portfolio', [PaginaController::class, 'portfolio']);
Route::get('/blog', [PaginaController::class, 'blog']);
Route::get('/equipe', [PaginaController::class, 'equipe']);

Route::get('/usuario/{nome}', function ($nome) {
    return "Usuário: {$nome}";
});

Route::get('/produto/{id}', [PaginaController::class, 'produto']);
