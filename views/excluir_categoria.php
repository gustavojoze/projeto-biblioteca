<?php

require_once '../classes/Categoria.php';

$categoria = new Categoria();

if(isset($_GET['id'])){

    $id = htmlspecialchars($_GET['id']);

    // Confere no banco antes de excluir, igual ao fluxo de autores
    $dados_categoria = $categoria->obter_id($id);

    if(empty($dados_categoria)){
        redirecionar_pagina();
    }

    $categoria->deletar($id);
    redirecionar_pagina();
}

redirecionar_pagina();

function redirecionar_pagina(){
    header("Location: lista_categorias.php");
    exit;
}
