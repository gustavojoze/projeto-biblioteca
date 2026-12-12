<?php

require_once '../classes/Livro.php';
require_once '../classes/Usuario.php';
require_once '../classes/Locacao.php';

$livro    = new Livro();
$usuario  = new Usuario();
$locacao  = new Locacao();

//Alteração
if(isset($_GET['id']))
{
  $id_locacao = htmlspecialchars($_GET['id']);

  if(!is_numeric($id_locacao)){
    header('Location: lista_alugueis.php');
    exit;
  }

  $dados_locacao = $locacao->obter_id($id_locacao);

  if(empty($dados_locacao)){
    header('Location: lista_alugueis.php');
    exit;
  }

  extract($dados_locacao);

}else{
    $lista_usuarios = $usuario->obter(1);
    $lista_livros   = $livro->obter_livros_disponiveis();
}

if(isset($_POST['devolver'])){
    $locacao->devolver_aluguel($id_locacao);

    header('Location: cadastro_aluguel.php?id='.$id_locacao);
    exit;
}

if(isset($_POST['salvar'])){

    $id_usuario              = htmlspecialchars($_POST['usuario']);
    $id_livro                = htmlspecialchars($_POST['livro']);
    $data_devolucao_prevista = htmlspecialchars($_POST['data_devolucao_prevista']);

    if(!is_numeric($id_livro) || !is_numeric($id_usuario)){
        header('Location: lista_alugueis.php');
        exit;
    }

    if(strtotime($data_devolucao_prevista) < strtotime(date('Y-m-d'))){
        $msg_erro = 'Data prevista para devolução deve ser maior ou igual a data de hoje.';
    }

    if(empty($msg_erro)){
        $id_locacao = $locacao->incluir($id_usuario, $id_livro, $data_devolucao_prevista);
            
        if(empty($id_locacao)){
            $msg_erro = 'Falha no cadastro do aluguel';
        }else{
            header('Location: cadastro_aluguel.php?id='.$id_locacao);
            exit;
        }
    }
}

