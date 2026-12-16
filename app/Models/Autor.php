<?php
namespace App\Models;

use App\Core\Conexao;
use Exception;
use PDO;
use PDOException;

class Autor{

    private $con; 

    public function __construct()
    {
        $this->con = Conexao::getConexao();
    }

    public function obter_id($id_autor){
        try{
            $stm = $this->con->prepare("SELECT id_autor, nome, data_cadastro FROM autor WHERE id_autor = :id_autor");
            $stm->bindValue(":id_autor",$id_autor);
            $stm->execute();
            return $stm->fetch(PDO::FETCH_ASSOC);
        }
        catch(PDOException $e){
            return array();
        }
        catch(Exception $e){
            return array();
        }
    }

    public function obter($nome=null){
   
            $params = [];
            $sql= "SELECT a.id_autor,
                            a.nome,
                          DATE_FORMAT(a.data_cadastro, '%d/%m/%Y') AS data_cadastro,
                            COUNT(l.id_livro) as total_livro 
                            FROM autor a
                            LEFT JOIN livro l ON a.id_autor = l.id_autor";

                            if(isset($nome)){
                                $sql.= " WHERE UPPER(a.nome) LIKE UPPER(?)";
                                $params[] = "%$nome%";                
                            }

                            $sql.=" GROUP BY a.id_autor, a.nome, a.data_cadastro"; 

            $stm = $this->con->prepare($sql);

            $stm->execute($params);

            $dados = $stm->fetchAll(PDO::FETCH_ASSOC);
            return $dados;
    }

    public function alterar($id_autor,$nome_autor){
        try {
            $sql = "UPDATE autor SET nome = ? WHERE id_autor = ?";

            $stm = $this->con->prepare($sql);

            $stm->execute([$nome_autor,$id_autor]);
            
            return true;
        }    
           catch(Exception $e)
        {
            return false;
        }
        catch(PDOException $e)
        {
            return false;
        }
    }

    public function inserir($nome_autor){
        try {
            $sql = "INSERT INTO autor(nome) VALUES (:nome_autor)";

            $stm = $this->con->prepare($sql);

            $stm->bindValue(':nome_autor',$nome_autor);
            
            $stm->execute();
            
            return true;
        }    
        catch(Exception $e)
        {
            return false;
        }
        catch(PDOException $e)
        {
            return false;
        }
        }
    
    public function deletar($id_autor){
        try{
            $this->con->beginTransaction();
            //$sql = "DELETE FROM autor WHERE id_autor = $id_autor";
            // Se fizermos com a variavel direto na query, ela consegue enteder = 1 OR 1=1 que sempre é verdade,
            // por motivo de segurança devemos usar o bindValue();
            $sql = "DELETE FROM autor WHERE id_autor = :id_autor";
            $stm =$this->con->prepare($sql);
            $stm->bindValue(":id_autor",$id_autor);
            $stm->execute();

            $this->con->commit();
        }
        catch(PDOException $e){
            $this->con->rollback();
        }
        catch(Exception $e){
            $this->con->rollback();
        }
    }
    

   public function obter_total(){
        try{
            $sql = $this->con->query(" SELECT COUNT(1) AS total
                                            FROM autor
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