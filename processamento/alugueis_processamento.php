<?php
require_once '../classes/Locacao.php';
require_once '../classes/Usuario.php';

$locacao = new Locacao();
$usu = new Usuario();

$status_locacao = null;

$status_classe = [
    1 => ['bg' => 'bg-green-500/20', 'text' => 'text-green-300'],
    2 => ['bg' => 'bg-red-500/20', 'text' => 'text-red-300'],
    3 => ['bg' => 'bg-indigo-500/20', 'text' => 'text-indigo-300']
];


if(isset($_POST['usuario']))
{
  $usuario        = htmlspecialchars($_POST['usuario']);
  $titulo         = htmlspecialchars($_POST['titulo']);
  $status_locacao = htmlspecialchars($_POST['status']);

  $locacoes = $locacao->obter($usuario, $titulo, $status_locacao);

}else{
    $locacoes = $locacao->obter();
}

if(isset($_GET['id_usuario']) && is_numeric($_GET['id_usuario']))
{
    $id_usuario = htmlspecialchars($_GET['id_usuario']);
    $locacoes = $locacao->obter(null, null, null, $id_usuario);

    $dados_usuario = $usu->obter_id($id_usuario);

    if(!empty($dados_usuario)){
      $usuario = $dados_usuario['nome'];
    }
}

foreach($locacoes as &$locacao){
    $locacao['status_classe'] = $status_classe[$locacao['id_status_locacao']];
}



