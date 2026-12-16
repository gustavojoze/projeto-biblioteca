<?php

namespace App\Models;

use App\Core\Conexao;
use Exception;
use PDO;
use PDOException;

class Categoria{

    private $con;

    public function __construct()
    {
        $this->con = Conexao::getConexao();
    }

    public function obter_id($id_categoria){
        try{
            $sql = "SELECT * FROM categoria WHERE id_categoria = :id_categoria";

            $stm = $this->con->prepare($sql);

            $stm->bindValue(":id_categoria", $id_categoria);

            $stm->execute();

            $dados = $stm->fetch(PDO::FETCH_ASSOC);

            return $dados;
        }
        catch(PDOException $e){
            return array();
        }
        catch(Exception $e){
            return array();
        }
    }

    public function obter($descricao_categoria = null){
        try{
            $params = [];

            $sql = "SELECT a.id_categoria,
                           a.descricao,
                           COUNT(l.id_livro) AS total_livros
                           FROM categoria a
                           LEFT JOIN livro l ON a.id_categoria = l.id_categoria";

            if(!empty($descricao_categoria)){
                $sql .= " WHERE UPPER(a.descricao) LIKE UPPER(?)";

                $params[] = "%$descricao_categoria%";
            }

            $sql .= " GROUP BY a.id_categoria, a.descricao";

            $stm = $this->con->prepare($sql);

            $stm->execute($params);

            $dados = $stm->fetchAll(PDO::FETCH_ASSOC);

            return $dados;
        }
        catch(PDOException $e){
            return array();
        }
        catch(Exception $e){
            return array();
        }
    }

    public function inserir($descricao){
        try{
            $sql = "INSERT INTO categoria (descricao) VALUES(?)";

            $stm = $this->con->prepare($sql);

            $stm->execute([$descricao]);

            return true;
        }
        catch(PDOException $e){
            return false;
        }
        catch(Exception $e){
            return false;
        }
    }

    public function alterar($id_categoria, $descricao){
        try{
            $sql = "UPDATE categoria SET descricao = ? WHERE id_categoria = ?";

            $stm = $this->con->prepare($sql);

            $stm->execute([$descricao, $id_categoria]);

            return true;
        }
        catch(PDOException $e){
            return false;
        }
        catch(Exception $e){
            return false;
        }
    }

    public function deletar($id_categoria){
        try{
            // As FKs livro -> categoria, exemplar -> livro e locacao -> exemplar
            // sao ON DELETE CASCADE, entao o banco remove os dependentes sozinho.
            $sql = "DELETE FROM categoria WHERE id_categoria = ?";

            $stm = $this->con->prepare($sql);

            $stm->execute([$id_categoria]);

            return true;
        }
        catch(PDOException $e){
            return false;
        }
        catch(Exception $e){
            return false;
        }
    }

       public function obter_total(){
        try{
            $sql = $this->con->query(" SELECT COUNT(1) AS total
                                            FROM categoria
                                            ");

            $dados = $sql->fetch(PDO::FETCH_ASSOC);

            if(isset($dados['total'])){
                return $dados['total'];
            }
    
        }catch(PDOException | Exception $e)
        {
            return array();
        }
    }
}
