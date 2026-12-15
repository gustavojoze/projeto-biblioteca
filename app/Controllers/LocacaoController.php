<?php

namespace App\Controllers;

use App\Models\Imagem;
use App\Models\Livro;
use App\Models\Locacao;
use App\Models\Usuario;

class LocacaoController
{
    private $locacao;
    private $livro;
    private $usuario;
    private $imagem;

    public function __construct()
    {
        $this->locacao = new Locacao();
        $this->livro   = new Livro();
        $this->usuario = new Usuario();
        $this->imagem  = new Imagem();
    }

    public function index()
    {
        $status_locacao = null;

        $status_classe = [
            1 => ['bg' => 'bg-green-500/20', 'text' => 'text-green-300'],
            2 => ['bg' => 'bg-red-500/20', 'text' => 'text-red-300'],
            3 => ['bg' => 'bg-indigo-500/20', 'text' => 'text-indigo-300'],
        ];

        if (isset($_POST['usuario'])) {
            $usuario        = htmlspecialchars($_POST['usuario']);
            $titulo         = htmlspecialchars($_POST['titulo']);
            $status_locacao = htmlspecialchars($_POST['status']);

            $locacoes = $this->locacao->obter($usuario, $titulo, $status_locacao);
        } else {
            $locacoes = $this->locacao->obter();
        }

        if (isset($_GET['id_usuario']) && is_numeric($_GET['id_usuario'])) {
            $id_usuario = htmlspecialchars($_GET['id_usuario']);
            $locacoes   = $this->locacao->obter(null, null, null, $id_usuario);

            $dados_usuario = $this->usuario->obter_id($id_usuario);

            if (!empty($dados_usuario)) {
                $usuario = $dados_usuario['nome'];
            }
        }

        foreach ($locacoes as &$loc) {
            $loc['status_classe'] = $status_classe[$loc['id_status_locacao']];
            $loc['imagem']        = $this->imagem->nome_arquivo($loc['imagem']);
        }
        unset($loc);

        require __DIR__ . '/../../views/locacoes/index.php';
    }

    public function create()
    {
        $id_locacao     = '';
        $lista_usuarios = $this->usuario->obter(1);
        $lista_livros   = $this->livro->obter_livros_disponiveis();
        $msg_erro       = '';
        $form_action    = '/index.php?pagina=locacoes&acao=store';

        require __DIR__ . '/../../views/locacoes/form.php';
    }

    public function show()
    {
        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=locacoes&acao=index');
        }

        $registro = $this->locacao->obter_id($id);

        if (empty($registro)) {
            $this->redirecionar('/index.php?pagina=locacoes&acao=index');
        }

        $id_locacao              = $registro['id_locacao'];
        $id_usuario              = $registro['id_usuario'];
        $nome                    = $registro['nome'];
        $id_livro                = $registro['id_livro'];
        $titulo                  = $registro['titulo'];
        $data_locacao            = $registro['data_locacao'];
        $data_devolucao          = $registro['data_devolucao'];
        $data_devolucao_prevista = $registro['data_devolucao_prevista'];
        $id_status_locacao       = $registro['id_status_locacao'];
        $status_desc             = $registro['status_desc'];
        $msg_erro                = '';

        $form_action = '/index.php?pagina=locacoes&acao=devolver&id=' . $id_locacao;

        require __DIR__ . '/../../views/locacoes/form.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('/index.php?pagina=locacoes&acao=index');
        }

        $id_usuario              = htmlspecialchars($_POST['usuario'] ?? '');
        $id_livro                = htmlspecialchars($_POST['livro'] ?? '');
        $data_devolucao_prevista = htmlspecialchars($_POST['data_devolucao_prevista'] ?? '');

        if (!is_numeric($id_livro) || !is_numeric($id_usuario)) {
            $this->redirecionar('/index.php?pagina=locacoes&acao=index');
        }

        $msg_erro = '';

        if (strtotime($data_devolucao_prevista) < strtotime(date('Y-m-d'))) {
            $msg_erro = 'Data prevista para devolução deve ser maior ou igual a data de hoje.';
        }

        if (empty($msg_erro)) {
            $id_locacao = $this->locacao->incluir($id_usuario, $id_livro, $data_devolucao_prevista);

            if (!empty($id_locacao)) {
                $this->redirecionar('/index.php?pagina=locacoes&acao=show&id=' . $id_locacao);
            }

            $msg_erro = 'Falha no cadastro do aluguel';
        }

        $id_locacao     = '';
        $lista_usuarios = $this->usuario->obter(1);
        $lista_livros   = $this->livro->obter_livros_disponiveis();
        $form_action    = '/index.php?pagina=locacoes&acao=store';

        require __DIR__ . '/../../views/locacoes/form.php';
    }

    public function devolver()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('/index.php?pagina=locacoes&acao=index');
        }

        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=locacoes&acao=index');
        }

        $this->locacao->devolver_aluguel($id);

        $this->redirecionar('/index.php?pagina=locacoes&acao=show&id=' . $id);
    }

     public function deletar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('/index.php?pagina=locacoes&acao=index');
        }

        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=locacoes&acao=index');
        }

        $registro = $this->locacao->obter_id($id);

        // Só permite excluir locação já devolvida (status 3).
        if (empty($registro) || $registro['id_status_locacao'] != 3) {
            $this->redirecionar('/index.php?pagina=locacoes&acao=index');
        }

        $this->locacao->excluir_devolvido($id);

        $this->redirecionar('/index.php?pagina=locacoes&acao=index');
    }

    private function redirecionar($destino)
    {
        header('Location: ' . $destino);
        exit;
    }
}
