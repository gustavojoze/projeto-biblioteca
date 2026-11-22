<?php

require_once '../classes/Exemplar.php';


$exemplar = new Exemplar();


if(isset($_GET['id'])){
    
    if(empty($_GET['id']) || !is_numeric($_GET['id'])){
        header("Location: ../index.php");
        exit;
    }
    
    $id_exemplar = htmlspecialchars($_GET['id']);
    
    $id_livro = $exemplar->obter_id_livro($id_exemplar);
    
    if(empty($id_exemplar) || empty($id_livro)){
        header("Location: ../index.php");
        exit;
    }

    if(!empty($id_livro) && !empty($id_exemplar) ){
        if($exemplar->excluir($id_exemplar)){
             header("Location: ../views/ficha_livro.php?id=". $id_livro);
             exit;
        }
    }
}else{
    header("Location: ../index.php");
    exit;
}
