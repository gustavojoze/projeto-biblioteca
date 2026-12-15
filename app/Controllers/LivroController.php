<?php

namespace App\Controllers;

use App\Models\Autor;
use App\Models\Categoria;
use App\Models\Editora;
use App\Models\Exemplar;
use App\Models\Imagem;
use App\Models\Livro;

class LivroController
{
    private $livro;
    private $autor;
    private $categoria;
    private $editora;
    private $exemplar;
    private $imagem;

    public function __construct()
    {
        $this->livro     = new Livro();
        $this->autor     = new Autor();
        $this->categoria = new Categoria();
        $this->editora   = new Editora();
        $this->exemplar  = new Exemplar();
        $this->imagem    = new Imagem();
    }


    public function index()
    {
        $categorias = $this->categoria->obter();

        if (isset($_POST['titulo'])) {
            $nome_livro   = $_POST['titulo'] ?? '';
            $nome_autor   = $_POST['autor'] ?? '';
            $id_categoria = $_POST['categoria'] ?? '';
            $nome_editora = $_POST['editora'] ?? '';

            $livros = $this->livro->obter($nome_livro, $nome_autor, $id_categoria, $nome_editora);
        } else {
            $livros = $this->livro->obter();
        }

        foreach ($livros as $i => $li) {
            $livros[$i]['disponivel'] = $this->livro->vrf_livro_disponivel($li['id_livro']);
            $livros[$i]['imagem']     = $this->imagem->nome_arquivo($li['imagem']);
        }

        require __DIR__ . '/../../views/livros/index.php';
    }


    public function create()
    {
        $this->renderForm(
            $this->dadosDoLivro(),
            '',
            '/index.php?pagina=livros&acao=store'
        );
    }


    public function edit()
    {
        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=livros&acao=index');
        }

        $registro = $this->livro->obter_id($id);

        if (empty($registro)) {
            $this->redirecionar('/index.php?pagina=livros&acao=index');
        }

        $this->renderForm(
            $this->dadosDoLivro($registro),
            '',
            '/index.php?pagina=livros&acao=update&id=' . $registro['id_livro']
        );
    }

  
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('/index.php?pagina=livros&acao=index');
        }

        $dados = $this->dadosDoPost();

        $msg_erro = $this->livro->validar_forms($dados);
        $imagem   = '';

        if (empty($msg_erro) && !empty($dados['isbn']) && $this->livro->isbn_em_uso($dados['isbn'])) {
            $msg_erro = 'ISBN já cadastrado para outro livro.';
        }

        if (empty($msg_erro)) {
            $retorno = $this->imagem->salvar_imagem(null);

            if (empty($retorno['erro'])) {
                $imagem = $retorno['imagem_retorno'];
            } else {
                $msg_erro = $retorno['erro'];
            }
        }

        if (empty($msg_erro)) {
            $novo_id = $this->livro->inserir(
                $dados['titulo'],
                $dados['descricao'],
                $dados['id_autor'],
                $dados['ano_publicacao'],
                $dados['id_editora'],
                $dados['id_categoria'],
                $dados['isbn'],
                $dados['status'],
                $imagem
            );

            if (!empty($novo_id)) {
                $this->redirecionar('/index.php?pagina=livros&acao=show&id=' . $novo_id);
            }

            $msg_erro = 'Não foi possível inserir';

            if (!empty($imagem)) {
                $this->imagem->remover_imagem_fisica($imagem);
                $imagem = '';
            }
        }

        $dados['imagem'] = $imagem;

        $this->renderForm(
            $this->dadosDoLivro($dados),
            $msg_erro,
            '/index.php?pagina=livros&acao=store'
        );
    }

  
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('/index.php?pagina=livros&acao=index');
        }

        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=livros&acao=index');
        }

        $registro = $this->livro->obter_id($id);

        if (empty($registro)) {
            $this->redirecionar('/index.php?pagina=livros&acao=index');
        }

        $dados         = $this->dadosDoPost();
        $isbn_original = str_replace(['-', ' '], '', (string) $registro['ISBN']);
        $msg_erro      = $this->livro->validar_forms($dados, $isbn_original);
        $imagem        = $registro['imagem'];

        if (empty($msg_erro) && !empty($dados['isbn']) && $this->livro->isbn_em_uso($dados['isbn'], $id)) {
            $msg_erro = 'ISBN já cadastrado para outro livro.';
        }

        if (empty($msg_erro)) {
            $retorno = $this->imagem->salvar_imagem($id);

            if (empty($retorno['erro'])) {
                $imagem = $retorno['imagem_retorno'];
            } else {
                $msg_erro = $retorno['erro'];
            }
        }

        if (empty($msg_erro)) {
            $alterou = $this->livro->alterar(
                $id,
                $dados['titulo'],
                $dados['descricao'],
                $dados['id_autor'],
                $dados['ano_publicacao'],
                $dados['id_editora'],
                $dados['id_categoria'],
                $dados['isbn'],
                $dados['status'],
                $imagem
            );

            if ($alterou) {
                $this->redirecionar('/index.php?pagina=livros&acao=show&id=' . $id);
            }

            $msg_erro = 'Não foi possível alterar';
        }

        $dados['id_livro'] = $id;
        $dados['imagem']   = $imagem;

        $this->renderForm(
            $this->dadosDoLivro($dados),
            $msg_erro,
            '/index.php?pagina=livros&acao=update&id=' . $id
        );
    }

 
    public function show()
    {
        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=livros&acao=index');
        }

        $registro = $this->livro->obter_id($id);

        if (empty($registro)) {
            $this->redirecionar('/index.php?pagina=livros&acao=index');
        }

        $exemplares  = $this->exemplar->obter_exemplar_livro($id);

        $qntExemplar = $this->exemplar->obter_exemplar_disponivel_livro($exemplares);

        extract($registro);

        $imagem = $this->imagem->nome_arquivo($imagem ?? null);

        require __DIR__ . '/../../views/livros/show.php';
    }

  
    public function destroy()
    {
        $id = $_GET['id'] ?? '';

        if (!is_numeric($id)) {
            $this->redirecionar('/index.php?pagina=livros&acao=index');
        }

        $registro = $this->livro->obter_id($id);

        if (empty($registro)) {
            $this->redirecionar('/index.php?pagina=livros&acao=index');
        }

        if ($this->livro->excluir($id)) {
            if (!empty($registro['imagem']) && $registro['imagem'] !== 'livro.png') {
                $this->imagem->remover_imagem_fisica($registro['imagem']);
            }

            $this->redirecionar('/index.php?pagina=livros&acao=index');
        }

        $this->redirecionar('/index.php?pagina=livros&acao=show&id=' . $id);
    }


    public function exemplarForm()
    {
        $id_livro = $_GET['id_livro'] ?? '';

        if (!is_numeric($id_livro)) {
            $this->redirecionar('/index.php?pagina=livros&acao=index');
        }

        $registro = $this->livro->obter_id($id_livro);

        if (empty($registro)) {
            $this->redirecionar('/index.php?pagina=livros&acao=index');
        }

        $msg_erro = '';

        if (isset($_GET['erro']) && $_GET['erro'] == 1) {
            $msg_erro = 'Código exemplar já cadastrado.';
        }

        require __DIR__ . '/../../views/livros/exemplar_form.php';
    }


    public function exemplarStore()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('/index.php?pagina=livros&acao=index');
        }

        $id_livro = $_GET['id_livro'] ?? '';

        if (!is_numeric($id_livro)) {
            $this->redirecionar('/index.php?pagina=livros&acao=index');
        }

        $codigo_exemplar = htmlspecialchars($_POST['codigo_exemplar'] ?? '');

        if ($this->exemplar->vrf_exemplar_existe($codigo_exemplar)) {
            $this->redirecionar('/index.php?pagina=livros&acao=exemplar&id_livro=' . $id_livro . '&erro=1');
        }

        if ($this->exemplar->inserir($codigo_exemplar, $id_livro)) {
            $this->redirecionar('/index.php?pagina=livros&acao=show&id=' . $id_livro);
        }

        $msg_erro = 'Não foi possível inserir o exemplar.';

        require __DIR__ . '/../../views/livros/exemplar_form.php';
    }

    public function exemplarDestroy()
    {
        $id_exemplar = $_GET['id'] ?? '';

        if (!is_numeric($id_exemplar)) {
            $this->redirecionar('/index.php?pagina=livros&acao=index');
        }

        $id_livro = $this->exemplar->obter_id_livro($id_exemplar);

        if (empty($id_livro)) {
            $this->redirecionar('/index.php?pagina=livros&acao=index');
        }

        if ($this->exemplar->excluir($id_exemplar)) {
            $this->redirecionar('/index.php?pagina=livros&acao=show&id=' . $id_livro);
        }

        $this->redirecionar('/index.php?pagina=livros&acao=index');
    }

    private function dadosDoPost()
    {
        return [
            'titulo'         => htmlspecialchars($_POST['titulo'] ?? ''),
            'descricao'      => htmlspecialchars($_POST['descricao'] ?? ''),
            'id_autor'       => htmlspecialchars($_POST['autor'] ?? ''),
            'ano_publicacao' => htmlspecialchars($_POST['ano_publicacao'] ?? ''),
            'id_editora'     => htmlspecialchars($_POST['editora'] ?? ''),
            'id_categoria'   => htmlspecialchars($_POST['categoria'] ?? ''),
            'isbn'           => preg_replace('/[\s-]+/', '', htmlspecialchars($_POST['isbn'] ?? '')),
            'status'         => htmlspecialchars($_POST['status'] ?? ''),
        ];
    }

    private function dadosDoLivro($registro = [])
    {
        $status = $registro['status_desc'] ?? null;

        if ($status === null) {
            $status = (isset($registro['status']) && $registro['status'] == 1) ? 'Ativo' : 'Inativo';
        }

        return [
            'id_livro'       => $registro['id_livro'] ?? '',
            'titulo'         => $registro['titulo'] ?? '',
            'descricao'      => $registro['descricao'] ?? '',
            'id_autor'       => $registro['id_autor'] ?? '',
            'ano_publicacao' => $registro['ano_publicacao'] ?? '',
            'id_editora'     => $registro['id_editora'] ?? '',
            'id_categoria'   => $registro['id_categoria'] ?? '',
            'isbn'           => $registro['ISBN'] ?? ($registro['isbn'] ?? ''),
            'status'         => $status,
            'imagem'         => $registro['imagem'] ?? '',
        ];
    }
 
    private function renderForm($dados, $msg_erro, $form_action)
    {
        $autores    = $this->autor->obter();
        $categorias = $this->categoria->obter();
        $editoras   = $this->editora->obter();

        $id_livro       = $dados['id_livro'];
        $titulo         = $dados['titulo'];
        $descricao      = $dados['descricao'];
        $id_autor       = $dados['id_autor'];
        $ano_publicacao = $dados['ano_publicacao'];
        $id_editora     = $dados['id_editora'];
        $id_categoria   = $dados['id_categoria'];
        $ISBN           = $dados['isbn'];
        $status_desc    = $dados['status'];
        $imagem         = $this->imagem->nome_arquivo($dados['imagem']);
        $tem_img_salva  = !empty($dados['imagem']);

        require __DIR__ . '/../../views/livros/form.php';
    }

    private function redirecionar($destino)
    {
        header('Location: ' . $destino);
        exit;
    }
}
