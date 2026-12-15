<?php

require_once __DIR__ . '/autoload.php';

use App\Controllers\AutorController;
use App\Controllers\CategoriaController;
use App\Controllers\DashboardController;
use App\Controllers\EditoraController;
use App\Controllers\LivroController;
use App\Controllers\LocacaoController;
use App\Controllers\UsuarioController;

$pagina = $_GET['pagina'] ?? 'dashboard';
$acao   = $_GET['acao'] ?? 'index';

switch ($pagina) {

    case 'dashboard':

        $controller = new DashboardController();
        $controller->index();

        break;

    case 'livros':

        $controller = new LivroController();

        switch ($acao) {

            case 'index':
                $controller->index();
                break;

            case 'create':
                $controller->create();
                break;

            case 'show':
                $controller->show();
                break;

            case 'store':
                $controller->store();
                break;

            case 'edit':
                $controller->edit();
                break;

            case 'update':
                $controller->update();
                break;

            case 'destroy':
                $controller->destroy();
                break;

            case 'exemplar':
                $controller->exemplarForm();
                break;

            case 'exemplar_store':
                $controller->exemplarStore();
                break;

            case 'exemplar_destroy':
                $controller->exemplarDestroy();
                break;

            default:
                http_response_code(404);
                echo 'Ação não encontrada.';
        }

        break;

    case 'autores':

        $controller = new AutorController();

        switch ($acao) {

            case 'index':
                $controller->index();
                break;

            case 'create':
                $controller->create();
                break;

            case 'edit':
                $controller->edit();
                break;

            case 'store':
                $controller->store();
                break;

            case 'update':
                $controller->update();
                break;

            case 'destroy':
                $controller->destroy();
                break;

            default:
                http_response_code(404);
                echo 'Ação não encontrada.';
        }

        break;

    case 'categorias':

        $controller = new CategoriaController();

        switch ($acao) {

            case 'index':
                $controller->index();
                break;

            case 'create':
                $controller->create();
                break;

            case 'edit':
                $controller->edit();
                break;

            case 'store':
                $controller->store();
                break;

            case 'update':
                $controller->update();
                break;

            case 'destroy':
                $controller->destroy();
                break;

            default:
                http_response_code(404);
                echo 'Ação não encontrada.';
        }

        break;

    case 'editoras':

        $controller = new EditoraController();

        switch ($acao) {

            case 'index':
                $controller->index();
                break;

            case 'create':
                $controller->create();
                break;

            case 'edit':
                $controller->edit();
                break;

            case 'store':
                $controller->store();
                break;

            case 'update':
                $controller->update();
                break;

            case 'destroy':
                $controller->destroy();
                break;

            default:
                http_response_code(404);
                echo 'Ação não encontrada.';
        }

        break;

    case 'usuarios':

        $controller = new UsuarioController();

        switch ($acao) {

            case 'index':
                $controller->index();
                break;

            case 'create':
                $controller->create();
                break;

            case 'edit':
                $controller->edit();
                break;

            case 'show':
                $controller->show();
                break;

            case 'store':
                $controller->store();
                break;

            case 'update':
                $controller->update();
                break;

            case 'destroy':
                $controller->destroy();
                break;

            default:
                http_response_code(404);
                echo 'Ação não encontrada.';
        }

        break;

    case 'locacoes':

        $controller = new LocacaoController();

        switch ($acao) {

            case 'index':
                $controller->index();
                break;

            case 'create':
                $controller->create();
                break;

            case 'show':
                $controller->show();
                break;

            case 'store':
                $controller->store();
                break;

            case 'devolver':
                $controller->devolver();
                break;

            case 'deletar':
                $controller->deletar();
                break;

            default:
                http_response_code(404);
                echo 'Ação não encontrada.';
        }

        break;

    default:
        http_response_code(404);
        echo 'Página não encontrada.';
}
