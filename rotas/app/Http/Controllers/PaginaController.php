<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Controller responsável por gerenciar páginas do site
 * Segue o padrão MVC do Laravel
 */
class PaginaController extends Controller
{
    /**
     * Método 1: Retorna texto simples para a rota /empresa
     * Sem usar view - apenas retorna uma string
     * 
     * @return string
     */
    public function empresa()
    {
        return 'Página da Empresa';
    }

    /**
     * Método 2: Retorna a view servicos
     * Carrega o arquivo resources/views/servicos.blade.php
     * 
     * @return \Illuminate\Contracts\View\View
     */
    public function servicos()
    {
        return view('servicos');
    }

    /**
     * Método 3: Retorna a view portfolio
     * Carrega o arquivo resources/views/portfolio.blade.php
     * 
     * @return \Illuminate\Contracts\View\View
     */
    public function portfolio()
    {
        return view('portfolio');
    }

    /**
     * Método 4: Retorna a view blog
     * Carrega o arquivo resources/views/blog.blade.php
     * 
     * @return \Illuminate\Contracts\View\View
     */
    public function blog()
    {
        return view('blog');
    }

    /**
     * Método 5: Retorna a view equipe
     * IMPORTANTE: Este método foi criado APÓS corrigir o erro
     * Quando tentamos acessar /equipe sem este método, Laravel retorna erro 500
     * 
     * @return \Illuminate\Contracts\View\View
     */
    public function equipe()
    {
        return view('equipe');
    }

    /**
     * Método 6: Recebe um parâmetro de rota
     * A rota /produto/{id} passa o id automaticamente para este método
     * O Laravel injeta o valor na variável $id
     * 
     * Exemplo: /produto/123 → exibe "Produto ID: 123"
     * 
     * @param int $id - Parâmetro vindo da rota
     * @return string
     */
    public function produto($id)
    {
        return "Produto ID: {$id}";
    }
}
