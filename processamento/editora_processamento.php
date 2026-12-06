<?php
 
require_once '../classes/Editora.php';

$editora = new Editora();
$msg_erro = '';

if(!empty($_GET['id']) && !is_numeric($_GET['id'])){
    redirecionar_pagina();
}

// pagina alteração
if(isset($_GET['id'])){
    
    $id_editora = htmlspecialchars($_GET['id']);

    $ObjEditoraId = $editora->obter_id($id_editora);
    
    if(empty($ObjEditoraId)){
       redirecionar_pagina(); 
    }

    extract($ObjEditoraId);

    }    
 


// pagina cadastro
if(isset($_POST['nome_editora'])){
    
    $nome_editora = htmlspecialchars($_POST['nome_editora']);

    if(empty($id_editora)){

        if(!$editora->inserir($nome_editora)){
            $msg_erro = "Não foi possivel inserir";
        }else{
            redirecionar_pagina();
        }

    }else{

        if(!$editora->alterar($id_editora,$nome_editora)){
            $msg_erro = "Não foi possivel alterar o $id_editora";
        } else{
        redirecionar_pagina();
        }
    }
    
}

 function redirecionar_pagina(){
    header("Location: ../views/lista_editoras.php");
    exit;
 }
