<?php

require_once '../classes/Livro.php';

$livro = new Livro();
$msg_erro = '';

// Validação de segurança: se veio um id, ele precisa ser numérico
if(!empty($_GET['id']) && !is_numeric($_GET['id'])){
    redirecionar_pagina();
}

// Página de alteração: busca o livro para preencher o formulário
if(isset($_GET['id'])){

    $id_livro = htmlspecialchars($_GET['id']);

    $ObjLivro = $livro->obter_id($id_livro);

    if(empty($ObjLivro)){
        redirecionar_pagina();
    }

    extract($ObjLivro);
}

// Salvando o que foi digitado no formulário
if(isset($_POST['titulo']) && !empty($id_livro)){

    $titulo         = htmlspecialchars($_POST['titulo'] ?? '');
    $descricao      = htmlspecialchars($_POST['descricao'] ?? '');
    $id_autor       = htmlspecialchars($_POST['autor'] ?? '');
    $ano_publicacao = htmlspecialchars($_POST['ano_publicacao'] ?? '');
    $id_editora     = htmlspecialchars($_POST['editora'] ?? '');
    $id_categoria   = htmlspecialchars($_POST['categoria'] ?? '');
    $isbn           = htmlspecialchars($_POST['isbn'] ?? '');
    $status         = htmlspecialchars($_POST['status'] ?? '');
    $imagem         = $imagem ?? '';

    if($livro->alterar($id_livro, $titulo, $descricao, $id_autor,
                       $ano_publicacao, $id_editora, $id_categoria, $isbn,
                       $status, $imagem)){
        redirecionar_pagina('ficha_livro.php?id=' . $id_livro);
    }

    $msg_erro = 'Não foi possível alterar o livro';
}

function redirecionar_pagina($destino = '../index.php'){
    header("Location: " . $destino);
    exit;
}
