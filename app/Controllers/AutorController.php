<?php

namespace App\Controllers;

use App\Models\Autor;

class AutorController
{
    private $autor;

    public function __construct()
    {
        $this->autor = new Autor();
    }

    public function index()
    {
        $autores = $this->autor->obter();

        if (isset($_POST['nome_autor'])) {
            $nome    = htmlspecialchars($_POST['nome_autor']);
            $autores = $this->autor->obter($nome);
        }

        require __DIR__ . '/../../views/autores/index.php';
    }

    public function create()
    {
        $this->renderForm(
            ['id_autor' => '', 'nome' => ''],
            '',
            '/index.php?pagina=autores&acao=store'
        );
    }


    public function edit()
    {
        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=autores&acao=index');
        }

        $registro = $this->autor->obter_id($id);

        if (empty($registro)) {
            $this->redirecionar('/index.php?pagina=autores&acao=index');
        }

        $this->renderForm(
            $registro,
            '',
            '/index.php?pagina=autores&acao=update&id=' . $registro['id_autor']
        );
    }


    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('/index.php?pagina=autores&acao=index');
        }

        $nome = htmlspecialchars($_POST['nome_autor'] ?? '');

        if ($this->autor->inserir($nome)) {
            $this->redirecionar('/index.php?pagina=autores&acao=index');
        }

        $this->renderForm(
            ['id_autor' => '', 'nome' => $nome],
            'erro ao inserir o autor',
            '/index.php?pagina=autores&acao=store'
        );
    }


    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('/index.php?pagina=autores&acao=index');
        }

        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=autores&acao=index');
        }

        $registro = $this->autor->obter_id($id);

        if (empty($registro)) {
            $this->redirecionar('/index.php?pagina=autores&acao=index');
        }

        $nome = htmlspecialchars($_POST['nome_autor'] ?? '');

        if ($this->autor->alterar($id, $nome)) {
            $this->redirecionar('/index.php?pagina=autores&acao=index');
        }

        $this->renderForm(
            ['id_autor' => $id, 'nome' => $nome],
            'erro ao alterar o autor ' . $id,
            '/index.php?pagina=autores&acao=update&id=' . $id
        );
    }

    public function destroy()
    {
        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=autores&acao=index');
        }

        $registro = $this->autor->obter_id($id);

        if (empty($registro)) {
            $this->redirecionar('/index.php?pagina=autores&acao=index');
        }

        $this->autor->deletar($id);

        $this->redirecionar('/index.php?pagina=autores&acao=index');
    }

    private function renderForm($dados, $msg_erro, $form_action)
    {
        $id_autor = $dados['id_autor'];
        $nome     = $dados['nome'];

        require __DIR__ . '/../../views/autores/form.php';
    }

    private function redirecionar($destino)
    {
        header('Location: ' . $destino);
        exit;
    }
}
