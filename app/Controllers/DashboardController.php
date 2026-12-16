<?php

namespace App\Controllers;

use App\Core\Rotinas;
use App\Models\Autor;
use App\Models\Categoria;
use App\Models\Livro;
use App\Models\Usuario;

class DashboardController
{
    public function index()
    {
        $rotina = new Rotinas();

        $livro     = new Livro();
        $autor     = new Autor();
        $categoria = new Categoria();
        $usuario   = new Usuario();

        $rotina->executar_rotina('atualizacao_atrasos');

        $total_livros     = $livro->obter_total();
        $total_autores    = $autor->obter_total();
        $total_categorias = $categoria->obter_total();
        $total_usuarios   = $usuario->obter_total();

        require __DIR__ . '/../../views/dashboard.php';
    }
}
