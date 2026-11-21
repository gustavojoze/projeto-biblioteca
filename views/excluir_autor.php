<?php

require_once '../classes/Autor.php';
$autor = new Autor;

if(isset($_GET['id'])){
    $id = htmlspecialchars($_GET['id']);
    $ObjAutor = $autor->obter_id($id);
    if(empty($ObjAutor)){
       redirecionar_pagina(); 
    }
    extract($ObjAutor);
}
if(isset($_GET['id'])){
    $id = htmlspecialchars($_GET['id']);
    $autor->deletar($id);
    redirecionar_pagina(); 
}

function redirecionar_pagina(){
    header("Location: http://localhost/cursoUdemy/projeto-biblioteca/projetoInicioBiblioteca/projeto_biblioteca_apenas_html/index.php");
    exit;
 }