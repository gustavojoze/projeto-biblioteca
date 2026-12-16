<?php

namespace App\Models;

use App\Core\Conexao;
use Exception;
use PDO;
use PDOException;

class Exemplar{

private $con;

public function __construct(){
    $this->con = Conexao::getConexao();
}

public function obter_exemplar_livro($id_livro){
   try{ 
        $sql = "SELECT id_exemplar,
                       codigo,
                       DATE_FORMAT(data_cadastro,'%d/%m/%Y') AS data_cadastro,
                       id_livro,
                       CASE WHEN (SELECT id_locacao FROM locacao l 
                       WHERE l.id_exemplar = e.id_exemplar 
                       AND l.id_status_locacao <> 3)  IS NOT NULL
                       THEN 'Indisponível'
                       ELSE 'Disponível' END AS status_locacao
                FROM exemplar e
                WHERE id_livro = :id_livro ";

        $stm = $this->con->prepare($sql);
        $stm->bindValue(":id_livro", $id_livro);
        $stm->execute();
        $dados = $stm->fetchAll(PDO::FETCH_ASSOC);
        return $dados;   
    }catch(PDOException $e){
        echo $e->getMessage();
        return array();
    }catch(Exception $e){
        return array();
    }
}

// Serve para pegar o id_livro e redirecionar para a pagina de livro ao deletar
public function obter_id_livro($id_exemplar){
 try{
        $stm = $this->con->prepare("SELECT id_livro FROM exemplar WHERE id_exemplar = :id_exemplar");
        $stm->bindValue(":id_exemplar",$id_exemplar);
        $stm->execute();
        $id_livro = $stm->fetch(PDO::FETCH_ASSOC);


        return $id_livro['id_livro']??null;
    }
    catch(PDOException $e){
        echo $e->getCode();
        return null;
    }
    catch(Exception $e){
        echo $e->getCode();
        return null;
    }
}

public function inserir($codigo_exemplar, $id_livro){
    try{
        $stm = $this->con->prepare("INSERT INTO exemplar(codigo, id_livro) VALUES (:codigo, :id_livro)");
        $stm->bindValue(":codigo",$codigo_exemplar);
        $stm->bindValue(":id_livro",$id_livro);
        $stm->execute();
        return true;
    }
    catch(PDOException $e){
        return false;
    }
    catch(Exception $e){
        return false;
    }
}

public function excluir($id_exemplar){
      try{
        $stm = $this->con->prepare("DELETE FROM exemplar WHERE id_exemplar = :id_exemplar");
        $stm->bindValue(":id_exemplar",$id_exemplar);
        $stm->execute();
        return true;
    }
    catch(PDOException $e){
        return false;
    }
    catch(Exception $e){
        return false;
    }
}
// Serve para verificar se o codigo é unico, porque o codigo é unico. 
public function vrf_exemplar_existe($codigo_exemplar)
    {
        try{
            $sql = $this->con->prepare("SELECT COUNT(1) as total
                                              FROM exemplar
                                             WHERE codigo = :codigo");
            $sql->bindValue(':codigo', $codigo_exemplar);
            $sql->execute();
            $dados = $sql->fetch(PDO::FETCH_ASSOC);
            if(isset($dados['total'])){
                return $dados['total'] > 0;
            }

            return false;
        }catch(PDOException $e)
        {
            return false;
        }catch(Exception $e)
        {
            return false;
        }
    }


   public function obter_exemplar_disponivel_livro($exemplares){
        $count = 0;
        foreach($exemplares as $exemplar){
             if( $exemplar['status_locacao'] == 'Disponível'){ 
               $count = ++$count;
            }
        }
        return $count;
    }
}