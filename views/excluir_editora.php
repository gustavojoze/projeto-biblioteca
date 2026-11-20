<?php

require_once "../classes/Editora.php";

$editora = new Editora();


if(isset($_GET['id'])){

    if(!is_numeric($_GET['id'])){
        header("Location: lista_editora.php");
    }
    
    $id_editora = htmlspecialchars($_GET['id']);

    $editora->deletar($id_editora);
    header("Location: lista_editoras.php");
}else{
    header("Location: lista_editoras.php");
}