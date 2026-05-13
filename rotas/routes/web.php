<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaginaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| 
| Todas as rotas da aplicação web são registradas aqui
| Padrão: Route::get('/caminho', callback ou [Controller::class, 'metodo'])
|
*/

// ========================================
// 1. ROTA SIMPLES - Retorna string
// ========================================
Route::get('/ola', function () {
    return 'Olá, Laravel!';
});

// ========================================
// 2. SUB-ROTAS COM SLASH - Retornam strings
// ========================================
Route::get('/curso/ads', function () {
    return 'Curso de Análise e Desenvolvimento de Sistemas';
});

Route::get('/curso/web', function () {
    return 'Disciplina Programação Web I';
});

// ========================================
// 3. ROTAS COM VIEWS - Usando Route::view()
// ========================================
// Retorna a view 'sobre' e passa dados para ela
Route::view('/sobre', 'sobre', ['mensagem' => 'Esta é a página Sobre']);

// Retorna a view 'contato' e passa dados para ela
Route::view('/contato', 'contato', ['mensagem' => 'Página de Contato']);

// Retorna a view 'missao' (sub-rota institucional)
Route::view('/institucional/missao', 'missao');

// ========================================
// 4. ROTAS COM CONTROLLER
// ========================================
// Chama o método empresa() do PaginaController
Route::get('/empresa', [PaginaController::class, 'empresa']);

// Chama o método servicos() do PaginaController e retorna view
Route::get('/servicos', [PaginaController::class, 'servicos']);

// Chama o método portfolio() do PaginaController e retorna view
Route::get('/portfolio', [PaginaController::class, 'portfolio']);

// Chama o método blog() do PaginaController e retorna view
Route::get('/blog', [PaginaController::class, 'blog']);

// Chama o método equipe() do PaginaController e retorna view
Route::get('/equipe', [PaginaController::class, 'equipe']);

// ========================================
// 5. ROTAS COM PARÂMETROS (dinâmicas)
// ========================================
// {nome} é um parâmetro obrigatório
// Exemplo: /usuario/joao → exibe "Usuário: joao"
Route::get('/usuario/{nome}', function ($nome) {
    return "Usuário: {$nome}";
});

// {id} é um parâmetro obrigatório que passa para o método produto()
// Exemplo: /produto/42 → exibe "Produto ID: 42"
Route::get('/produto/{id}', [PaginaController::class, 'produto']);
