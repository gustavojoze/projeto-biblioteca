<?php 

require_once '../classes/Exemplar.php';
require_once '../classes/Livro.php';

$exemplar = new Exemplar();
$livro = new Livro();
if(isset($_GET['id_livro'])){
   
    if(empty($_GET['id_livro']) || !is_numeric($_GET['id_livro'])){
        header("Location: ../index.php");
        exit;

    }
    
    $getIdLivro = htmlspecialchars($_GET['id_livro']);
    
    $ObjLivro = $livro->obter_id($getIdLivro);
     
    if(empty($ObjLivro)){

        header("Location: ../index.php");
        exit;
    }
    
    extract($ObjLivro);
    
   
}else{
    header("Location: ../index.php");
    exit;
}

if(!empty($_POST['codigo_exemplar'])){
     $codigo_exemplar = htmlspecialchars($_POST['codigo_exemplar']);

    if($exemplar->inserir($codigo_exemplar,$id_livro)){
        header("Location: ../views/ficha_livro.php?id=". $id_livro);
        exit;
    }
    else{   
        $msg_erro="Não foi possivel inserir $codigo_exemplar";
        if($exemplar->vrf_exemplar_existe($codigo_exemplar)){
            $msg_erro="Codigo existente no banco, tente com outro.";
        }
    }
}