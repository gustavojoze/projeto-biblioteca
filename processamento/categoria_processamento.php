<?php

require_once '../classes/Categoria.php';

$categoria = new Categoria();
$msg_erro = '';

// Validação de segurança
if(!empty($_GET['id']) && !is_numeric($_GET['id'])){
    redirecionar_pagina();
}

// Página de alteração: recupera o registro para preencher o formulário
if(isset($_GET['id'])){

    $id_categoria = htmlspecialchars($_GET['id']);

    $dados_categoria = $categoria->obter_id($id_categoria);

    if(empty($dados_categoria)){
        redirecionar_pagina();
    }

    extract($dados_categoria);
}

// Página de cadastro/alteração: salva o que foi digitado
if(isset($_POST['nome_categoria'])){

    $descricao = htmlspecialchars($_POST['nome_categoria']);

    if(empty($id_categoria)){

        if(!$categoria->inserir($descricao)){
            $msg_erro = "Não foi possível inserir";
        }
    }else{

        if(!$categoria->alterar($id_categoria, $descricao)){
            $msg_erro = "Não foi possível alterar o $id_categoria";
        }
    }

    if(empty($msg_erro)){
        redirecionar_pagina();
    }
}

function redirecionar_pagina(){
    header("Location: lista_categorias.php");
    exit;
}
