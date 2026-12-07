<?php

require_once '../classes/Autor.php';
require_once '../classes/Categoria.php';
require_once '../classes/Editora.php';
require_once '../classes/Imagem.php';
require_once '../classes/Livro.php';

$autor = new Autor();
$categoria = new Categoria();
$editora = new Editora();
$livro = new Livro();
$imagemObj = new Imagem();



//Obtem os dados

$autores = $autor->obter();
$categorias = $categoria->obter();
$editoras = $editora->obter();

// Validação de segurança: se veio um id, ele precisa ser numérico
if(!empty($_GET['id']) && !is_numeric($_GET['id'])){
    redirecionar_pagina();
}

$tem_img_salva = false;
$caminho_imagem = '#';
$imagem = '';
$id_livro = '';

// Página de alteração: busca o livro para preencher o formulário
if(isset($_GET['id'])){

    $id_livro = htmlspecialchars($_GET['id']);

    $ObjLivro = $livro->obter_id($id_livro);

    if(empty($ObjLivro)){
        redirecionar_pagina();
    }

    extract($ObjLivro);
    
    $tem_img_salva = !empty($imagem);
    $caminho_imagem = $tem_img_salva ? '../imagens/'. $imagem : '#';
}

// Salvando o que foi digitado no formulário
if(isset($_POST['titulo'])){

    $titulo         = htmlspecialchars($_POST['titulo'] ?? '');
    $descricao      = htmlspecialchars($_POST['descricao'] ?? '');
    $id_autor       = htmlspecialchars($_POST['autor'] ?? '');
    $ano_publicacao = htmlspecialchars($_POST['ano_publicacao'] ?? '');
    $id_editora     = htmlspecialchars($_POST['editora'] ?? '');
    $id_categoria   = htmlspecialchars($_POST['categoria'] ?? '');
    $isbn           = htmlspecialchars($_POST['isbn'] ?? '');
    $status         = htmlspecialchars($_POST['status'] ?? '');
    
    $dados = [
        'titulo'=>$titulo,
        'descricao'=>$descricao,
        'id_autor'=>$id_autor,
        'ano_publicacao'=>$ano_publicacao,
        'id_editora'=>$id_editora,
        'id_categoria'=>$id_categoria,
        'isbn'=>$isbn,
        'status'=>$status,
    ];

    $msg_erro = $livro->validar_forms($dados);

    if(empty($msg_erro)){
        $retorno  = $imagemObj->salvar_imagem($id_livro);
        
        if(empty($retorno['erro'])){
            $dados['imagem'] = $retorno['imagem_retorno'];
        }else{
            $msg_erro = $retorno['erro'];
        }
    }

    if(empty($msg_erro)){
        if(!empty($id_livro)){
        if($livro->alterar($id_livro, $titulo, $descricao, $id_autor,
                        $ano_publicacao, $id_editora, $id_categoria, $isbn,
                        $status, $dados['imagem']) && empty($msg_erro)){
            redirecionar_pagina('ficha_livro.php?id=' . $id_livro);
        }
        }else{
             $novo_id = $livro->inserir($titulo, $descricao, $id_autor,
                    $ano_publicacao, $id_editora, $id_categoria, $isbn,
                    $status, $dados['imagem']);

            if(!empty($novo_id)){
                header("Location: ficha_livro.php?id=" . $novo_id);
                exit;
            }

            $msg_erro = "Não foi possivel inserir";
        }
        

}
}

// if(isset($_POST['titulo']) && empty($id_livro)){

//     $titulo         = htmlspecialchars($_POST['titulo'] ?? '');
//     $descricao      = htmlspecialchars($_POST['descricao'] ?? '');
//     $id_autor       = htmlspecialchars($_POST['autor'] ?? '');
//     $ano_publicacao = htmlspecialchars($_POST['ano_publicacao'] ?? '');
//     $id_editora     = htmlspecialchars($_POST['editora'] ?? '');
//     $id_categoria   = htmlspecialchars($_POST['categoria'] ?? '');
//     $isbn           = htmlspecialchars($_POST['isbn'] ?? '');
//     $status         = htmlspecialchars($_POST['status'] ?? '');

//     $dados = [
//         'titulo'=>$titulo,
//         'descricao'=>$descricao,
//         'id_autor'=>$id_autor,
//         'ano_publicacao'=>$ano_publicacao,
//         'id_editora'=>$id_editora,
//         'id_categoria'=>$id_categoria,
//         'isbn'=>$isbn,
//         'status'=>$status,
//     ];
    
//     $msg_erro = $livro->validar_forms($dados);

//     if(empty($msg_erro)){

//         $retorno  = $imagemObj->salvar_imagem($id_livro);
        
//         if(empty($retorno['erro'])){
//             $dados['imagem'] = $retorno['imagem_retorno'];
//         }else{
//             $msg_erro = $retorno['erro'];
//         }

//     if(empty($msg_erro)){
//     $novo_id = $livro->inserir($titulo, $descricao, $id_autor,
//                     $ano_publicacao, $id_editora, $id_categoria, $isbn,
//                     $status, $dados['imagem']);

//     if(!empty($novo_id)){
//         header("Location: ficha_livro.php?id=" . $novo_id);
//         exit;
//     }

//     $msg_erro = "Não foi possivel inserir";
// }
//     }

// }

function redirecionar_pagina($destino = '../index.php'){
    header("Location: " . $destino);
    exit;
}
