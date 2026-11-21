<?php
require_once('../classes/Autor.php');

$autor = new Autor();

if(isset($_GET['id']) && !is_numeric($_GET['id'])){
    redirecionarPagina();
}

if(isset($_GET['id'])){
    $getId = $_GET['id'];
    $id_autor = htmlspecialchars($getId);

    $ObjAutor = $autor->obter_id($id_autor);

    if(empty($ObjAutor)){
        redirecionarPagina();
    }
    extract($ObjAutor);
  
}

if(isset($_POST['nome_autor'])){
    $nome_autor = htmlspecialchars($_POST['nome_autor']);
 
if(isset($_GET['id'])){
         

    if(!$autor->alterar($id_autor, $nome_autor)){
        $msg_erro = "erro ao alterar o autor $id_autor";
    }
    else{
        redirecionarPagina();
    }
}else{
    
    if(!$autor->inserir($nome_autor)){
        $msg_erro = "erro ao alterar o autor $id_autor";
    }
    else{
        redirecionarPagina();
    }
}
}
function redirecionarPagina(){
    header('Location: http://localhost/cursoUdemy/projeto-biblioteca/projetoInicioBiblioteca/projeto_biblioteca_apenas_html/index.php');
    exit;
    }