<?php
require_once '../classes/Usuario.php';
$usuario = new Usuario();

$id = '';

if(isset($_GET['id'])){

    $id = htmlspecialchars($_GET['id']);

    $dados_usuario = $usuario->obter_id($id);

    if(empty($dados_usuario)){
        header('Location: lista_usuarios.php');
    }

    extract($dados_usuario);
}

if(isset($_POST['nome']))
{
  $cpf_formatado = htmlspecialchars($_POST['cpf']);
  $nome          = htmlspecialchars($_POST['nome']);
  $email         = htmlspecialchars($_POST['email']);
  $telefone      = htmlspecialchars($_POST['telefone']);
  $endereco      = htmlspecialchars($_POST['endereco']);
  $status        = htmlspecialchars($_POST['status']);

  $dados = [
    'cpf'       => $cpf_formatado,
    'nome'      => $nome,
    'email'     => $email,
    'telefone'  => $telefone,
    'endereco'  => $endereco,
    'status'    => $status
  ];

  $msg_erro = $usuario->validar_usuario($dados, $id);

  if(empty($msg_erro)){
    if(empty($id))
    {
      $id = $usuario->incluir($dados);

      $res = !empty($id);

    }else{
      $dados['id_usuario'] = $id;
      $res = $usuario->alterar($dados);
    }

    if($res){
      header('Location: ficha_usuario.php?id='.$id);
      exit;
    }

    $msg_erro = 'Falha no cadastro de usuário.';
  }

}