<?php

namespace App\Controllers;

use App\Models\Editora;

class EditoraController
{
    private $editora;

    public function __construct()
    {
        $this->editora = new Editora();
    }

    public function index()
    {
        $editoras = $this->editora->obter();

        if (isset($_POST['nome_editora'])) {
            $nome_editora = htmlspecialchars($_POST['nome_editora']);
            $editoras = $this->editora->obter($nome_editora);
        }

        require __DIR__ . '/../../views/editoras/index.php';
    }

    public function create()
    {
        $this->renderForm(
            ['id_editora' => '', 'nome' => ''],
            '',
            '/index.php?pagina=editoras&acao=store'
        );
    }

    public function edit()
    {
        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=editoras&acao=index');
        }

        $registro = $this->editora->obter_id($id);

        if (empty($registro)) {
            $this->redirecionar('/index.php?pagina=editoras&acao=index');
        }

        $this->renderForm(
            $registro,
            '',
            '/index.php?pagina=editoras&acao=update&id=' . $registro['id_editora']
        );
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('/index.php?pagina=editoras&acao=index');
        }

        $nome = htmlspecialchars($_POST['nome_editora'] ?? '');

        if ($this->editora->inserir($nome)) {
            $this->redirecionar('/index.php?pagina=editoras&acao=index');
        }

        $this->renderForm(
            ['id_editora' => '', 'nome' => $nome],
            'Não foi possivel inserir',
            '/index.php?pagina=editoras&acao=store'
        );
    }
 
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('/index.php?pagina=editoras&acao=index');
        }

        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=editoras&acao=index');
        }

        $registro = $this->editora->obter_id($id);

        if (empty($registro)) {
            $this->redirecionar('/index.php?pagina=editoras&acao=index');
        }

        $nome = htmlspecialchars($_POST['nome_editora'] ?? '');

        if ($this->editora->alterar($id, $nome)) {
            $this->redirecionar('/index.php?pagina=editoras&acao=index');
        }

        $this->renderForm(
            ['id_editora' => $id, 'nome' => $nome],
            'Não foi possivel alterar o ' . $id,
            '/index.php?pagina=editoras&acao=update&id=' . $id
        );
    }

    public function destroy()
    {
        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=editoras&acao=index');
        }

        $this->editora->deletar($id);

        $this->redirecionar('/index.php?pagina=editoras&acao=index');
    }

    private function renderForm($dados, $msg_erro, $form_action)
    {
        $id_editora = $dados['id_editora'];
        $nome       = $dados['nome'];

        require __DIR__ . '/../../views/editoras/form.php';
    }

    private function redirecionar($destino)
    {
        header('Location: ' . $destino);
        exit;
    }
}
