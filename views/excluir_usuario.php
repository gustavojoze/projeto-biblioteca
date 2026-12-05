<?php

require_once '../classes/Usuario.php';
$usuario = new Usuario();

if(isset($_GET['id']) && is_numeric($_GET['id']))
{
    $id = htmlspecialchars($_GET['id']);
    $usuario->excluir($id);

}

header("Location: lista_usuarios.php");