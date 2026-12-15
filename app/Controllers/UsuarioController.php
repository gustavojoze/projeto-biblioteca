<?php

namespace App\Controllers;

use App\Models\Imagem;
use App\Models\Locacao;
use App\Models\Usuario;

class UsuarioController
{
    private $usuario;
    private $locacao;
    private $imagem;

    public function __construct()
    {
        $this->usuario = new Usuario();
        $this->locacao = new Locacao();
        $this->imagem  = new Imagem();
    }

    public function index()
    {
        if (isset($_POST['cpf'])) {
            $nome_usuario = htmlspecialchars($_POST['nome_usuario']);
            $cpf          = htmlspecialchars($_POST['cpf']);

            $dados_usuario = $this->usuario->obter(null, $cpf, $nome_usuario);
        } else {
            $dados_usuario = $this->usuario->obter();
        }

        require __DIR__ . '/../../views/usuarios/index.php';
    }

    public function create()
    {
        $this->renderForm(
            '',
            [
                'cpf_formatado' => '',
                'nome'          => '',
                'email'         => '',
                'telefone'      => '',
                'endereco'      => '',
                'status'        => '',
                'data_cadastro' => '',
            ],
            '',
            '/index.php?pagina=usuarios&acao=store'
        );
    }

    public function edit()
    {
        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=usuarios&acao=index');
        }

        $registro = $this->usuario->obter_id($id);

        if (empty($registro)) {
            $this->redirecionar('/index.php?pagina=usuarios&acao=index');
        }

        $this->renderForm(
            $registro['id_usuario'],
            [
                'cpf_formatado' => $registro['cpf_formatado'],
                'nome'          => $registro['nome'],
                'email'         => $registro['email'],
                'telefone'      => $registro['telefone'],
                'endereco'      => $registro['endereco'],
                'status'        => $registro['status'],
                'data_cadastro' => $registro['data_cadastro'],
            ],
            '',
            '/index.php?pagina=usuarios&acao=update&id=' . $registro['id_usuario']
        );
    }

    public function show()
    {
        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=usuarios&acao=index');
        }

        $registro = $this->usuario->obter_id($id);

        if (empty($registro)) {
            $this->redirecionar('/index.php?pagina=usuarios&acao=index');
        }

        $id_usuario    = $registro['id_usuario'];
        $cpf_formatado = $registro['cpf_formatado'];
        $nome          = $registro['nome'];
        $email         = $registro['email'];
        $telefone      = $registro['telefone'];
        $endereco      = $registro['endereco'];
        $data_cadastro = $registro['data_cadastro'];
        $status_desc   = $registro['status_desc'];

        $dados_locacao = $this->locacao->obter_id_usuario($id_usuario);

        foreach ($dados_locacao as $i => $loc) {
            $dados_locacao[$i]['imagem'] = $this->imagem->nome_arquivo($loc['imagem']);
        }

        require __DIR__ . '/../../views/usuarios/show.php';
    }
 
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('/index.php?pagina=usuarios&acao=index');
        }

        $dados = $this->dadosDoPost();

        $msg_erro = $this->usuario->validar_usuario($dados, null);

        if (empty($msg_erro)) {
            $novo_id = $this->usuario->incluir($dados);

            if (!empty($novo_id)) {
                $this->redirecionar('/index.php?pagina=usuarios&acao=show&id=' . $novo_id);
            }

            $msg_erro = 'Falha no cadastro de usuário.';
        }

        $this->renderForm(
            '',
            $this->dadosDaView($dados),
            $msg_erro,
            '/index.php?pagina=usuarios&acao=store'
        );
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('/index.php?pagina=usuarios&acao=index');
        }

        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=usuarios&acao=index');
        }

        $registro = $this->usuario->obter_id($id);

        if (empty($registro)) {
            $this->redirecionar('/index.php?pagina=usuarios&acao=index');
        }

        $dados = $this->dadosDoPost();

        $msg_erro = $this->usuario->validar_usuario($dados, $id);

        if (empty($msg_erro)) {
            $dados['id_usuario'] = $id;

            if ($this->usuario->alterar($dados)) {
                $this->redirecionar('/index.php?pagina=usuarios&acao=show&id=' . $id);
            }

            $msg_erro = 'Falha no cadastro de usuário.';
        }

        $dados['data_cadastro'] = $registro['data_cadastro'];

        $this->renderForm(
            $id,
            $this->dadosDaView($dados),
            $msg_erro,
            '/index.php?pagina=usuarios&acao=update&id=' . $id
        );
    }

    public function destroy()
    {
        $id = $_GET['id'] ?? '';

        if (is_numeric($id)) {
            $this->usuario->excluir($id);
        }

        $this->redirecionar('/index.php?pagina=usuarios&acao=index');
    }

    private function dadosDoPost()
    {
        return [
            'cpf'      => htmlspecialchars($_POST['cpf'] ?? ''),
            'nome'     => htmlspecialchars($_POST['nome'] ?? ''),
            'email'    => htmlspecialchars($_POST['email'] ?? ''),
            'telefone' => htmlspecialchars($_POST['telefone'] ?? ''),
            'endereco' => htmlspecialchars($_POST['endereco'] ?? ''),
            'status'   => htmlspecialchars($_POST['status'] ?? ''),
        ];
    }

    private function dadosDaView($dados)
    {
        return [
            'cpf_formatado' => $dados['cpf'],
            'nome'          => $dados['nome'],
            'email'         => $dados['email'],
            'telefone'      => $dados['telefone'],
            'endereco'      => $dados['endereco'],
            'status'        => $dados['status'],
            'data_cadastro' => $dados['data_cadastro'] ?? '',
        ];
    }

    private function renderForm($id, $dados, $msg_erro, $form_action)
    {
        $cpf_formatado = $dados['cpf_formatado'];
        $nome          = $dados['nome'];
        $email         = $dados['email'];
        $telefone      = $dados['telefone'];
        $endereco      = $dados['endereco'];
        $status        = $dados['status'];
        $data_cadastro = $dados['data_cadastro'];

        require __DIR__ . '/../../views/usuarios/form.php';
    }

    private function redirecionar($destino)
    {
        header('Location: ' . $destino);
        exit;
    }
}
