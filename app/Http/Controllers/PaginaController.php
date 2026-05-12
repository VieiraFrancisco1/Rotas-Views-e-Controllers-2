<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaginaController extends Controller
{
    /**
     * Retorna texto direto para a rota /empresa.
     *
     * @return string
     */
    public function empresa()
    {
        return 'Página da Empresa';
    }

    /**
     * Retorna a view servicos para a rota /servicos.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function servicos()
    {
        return view('servicos');
    }

    /**
     * Retorna a view portfolio para a rota /portfolio.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function portfolio()
    {
        return view('portfolio');
    }

    /**
     * Retorna a view blog para a rota /blog.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function blog()
    {
        return view('blog');
    }

    /**
     * Retorna a view equipe para a rota /equipe.
     * Foi necessário criar o método para corrigir o erro de rota não encontrada.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function equipe()
    {
        return view('equipe');
    }

    /**
     * Retorna o parâmetro id recebido na rota /produto/{id}.
     * O valor do parâmetro é passado automaticamente pelo Laravel ao método.
     *
     * @param int $id
     * @return string
     */
    public function produto($id)
    {
        return "Produto ID: {$id}";
    }
}
