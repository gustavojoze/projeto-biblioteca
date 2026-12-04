<?php 
require_once "../classes/Locacao.php";
require_once "../classes/Livro.php";
require_once "../classes/Usuario.php";

$locacao = new Locacao();
$livro = new Livro();
$usuario = new Usuario();

$livros = $livro->obter();
$usuarios = $usuario->obter();

$msg_erro = '';

if(!empty($_GET['id']) && !is_numeric($_GET['id'])){
    redirecionar_pagina();
}

// pagina alteração
if(isset($_GET['id'])){
    
    $id_locacao = htmlspecialchars($_GET['id']);

    $ObjlocacaoId = $locacao->obter_id($id_locacao);
    
    if(empty($ObjlocacaoId)){
       redirecionar_pagina(); 
    }

    extract($ObjlocacaoId);
}    
 


// pagina cadastro
if(isset($_POST['usuario'])){
    
   $id_locacao = htmlspecialchars($_POST['locacao']);
   $id_usuario = htmlspecialchars($_POST['usuario']);
   $data_locacao = htmlspecialchars($_POST['data_locacao']);
   $data_devolucao_prevista = htmlspecialchars($_POST['data_devolucao_prevista']);
   $data_devolucao = htmlspecialchars($_POST['data_devolucao']);
   $id_status_locacao = htmlspecialchars($_POST['situacao']);
    
    if(empty($id_locacao)){

        if(!$locacao->inserir($id_locacao,
                            $id_usuario,
                            $data_locacao,
                            $data_devolucao_prevista,
                            $data_devolucao,
                            $id_status_locacao,)){
            $msg_erro = "Não foi possivel inserir";
        }

    }else{

        if(!$locacao->alterar($id_locacao,
                            $id_usuario,
                            $data_locacao,
                            $data_devolucao_prevista,
                            $data_devolucao,
                            $id_status_locacao)){
            $msg_erro = "Não foi possivel alterar o $id_locacao";
        } 

    }
    
}

