<?php

namespace App\Controllers;

use App\Models\Categoria;

class CategoriaController
{
    private $categoria;

    public function __construct()
    {
        $this->categoria = new Categoria();
    }

    public function index()
    {
        $categorias = $this->categoria->obter();

        if (isset($_POST['nome_categoria'])) {
            $descricao_categoria = htmlspecialchars($_POST['nome_categoria']);
            $categorias = $this->categoria->obter($descricao_categoria);
        }

        require __DIR__ . '/../../views/categorias/index.php';
    }

    public function create()
    {
        $this->renderForm(
            ['id_categoria' => '', 'descricao' => ''],
            '',
            '/index.php?pagina=categorias&acao=store'
        );
    }

    public function edit()
    {
        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=categorias&acao=index');
        }

        $registro = $this->categoria->obter_id($id);

        if (empty($registro)) {
            $this->redirecionar('/index.php?pagina=categorias&acao=index');
        }

        $this->renderForm(
            $registro,
            '',
            '/index.php?pagina=categorias&acao=update&id=' . $registro['id_categoria']
        );
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('/index.php?pagina=categorias&acao=index');
        }

        $descricao = htmlspecialchars($_POST['nome_categoria'] ?? '');

        if ($this->categoria->inserir($descricao)) {
            $this->redirecionar('/index.php?pagina=categorias&acao=index');
        }

        $this->renderForm(
            ['id_categoria' => '', 'descricao' => $descricao],
            'Não foi possível inserir',
            '/index.php?pagina=categorias&acao=store'
        );
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('/index.php?pagina=categorias&acao=index');
        }

        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=categorias&acao=index');
        }

        $registro = $this->categoria->obter_id($id);

        if (empty($registro)) {
            $this->redirecionar('/index.php?pagina=categorias&acao=index');
        }

        $descricao = htmlspecialchars($_POST['nome_categoria'] ?? '');

        if ($this->categoria->alterar($id, $descricao)) {
            $this->redirecionar('/index.php?pagina=categorias&acao=index');
        }

        $this->renderForm(
            ['id_categoria' => $id, 'descricao' => $descricao],
            'Não foi possível alterar o ' . $id,
            '/index.php?pagina=categorias&acao=update&id=' . $id
        );
    }

    public function destroy()
    {
        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=categorias&acao=index');
        }

        $registro = $this->categoria->obter_id($id);

        if (empty($registro)) {
            $this->redirecionar('/index.php?pagina=categorias&acao=index');
        }

        $this->categoria->deletar($id);

        $this->redirecionar('/index.php?pagina=categorias&acao=index');
    }

    private function renderForm($dados, $msg_erro, $form_action)
    {
        $id_categoria = $dados['id_categoria'];
        $descricao    = $dados['descricao'];

        require __DIR__ . '/../../views/categorias/form.php';
    }

    private function redirecionar($destino)
    {
        header('Location: ' . $destino);
        exit;
    }
}
