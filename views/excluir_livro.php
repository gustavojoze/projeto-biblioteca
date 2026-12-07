<?php 

require_once '../classes/Livro.php';

$livro = new Livro();

if(isset($_GET['id'])){
    
    $id_livro = htmlspecialchars($_GET['id']);
    
    if(empty($_GET['id']) || !is_numeric($_GET['id'])){
        header("Location: ../index.php");
        exit;
    }

    if($livro->excluir($id_livro)){
        header("Location: lista_livros.php");
    }else{
          header("Location: ../index.php");
          exit;
    }
}else{
    header("Location: ../index.php");
    exit;
}