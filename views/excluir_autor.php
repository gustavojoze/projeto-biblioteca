<?php

require_once '../classes/Autor.php';
$autor = new Autor;

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    redirecionar_pagina();
}

$id = htmlspecialchars($_GET['id']);
$ObjAutor = $autor->obter_id($id);

if(empty($ObjAutor)){
    redirecionar_pagina();
}

$autor->deletar($id);
redirecionar_pagina();

function redirecionar_pagina(){
    header('Location: ../views/lista_autores.php');
    exit;
 }