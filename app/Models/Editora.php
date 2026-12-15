<?php


namespace App\Models;

use App\Core\Conexao;
use Exception;
use PDO;
use PDOException;

class Editora
{

    private $con;

    public function __construct()
    {
        $this->con = Conexao::getConexao();
    }

    public function obter_id($id = null)
    {
        try {
            $sql = 'SELECT * FROM editora';
            $stm = $this->con->query($sql);
            if (isset($id)) {
                $sql .= ' WHERE id_editora = ?';
                $stm = $this->con->prepare($sql);
                $stm->execute([$id]);
            }
            $editora = $stm->fetch(PDO::FETCH_ASSOC);
            return $editora;
        } 
        catch (PDOException $e) {
            return array();
        }
        catch (Exception $e) {
            return array();
        } 
    }

    public function obter($nome = null)
    {
        try{
        $params = [];

        $this->con = Conexao::getConexao();

        $sql = "SELECT e.id_editora, 
                               e.nome,
                               e.data_cadastro,
                               COUNT(l.id_livro) as total_livros
                        FROM editora e
                        LEFT JOIN livro l ON l.id_editora=e.id_editora
                        ";

        if (isset($nome)) {
            $sql .= " WHERE UPPER(e.nome) LIKE UPPER(?)";
            $params[] = "%$nome%";
        }
        $sql .= 'GROUP BY e.id_editora, e.nome, e.data_cadastro';

        $stm = $this->con->prepare($sql);
        $stm->execute($params);

        $dados = $stm->fetchAll(PDO::FETCH_ASSOC);

        return $dados;
        }
         catch (PDOException $e) {
            return array();
        }
        catch (Exception $e) {
            return array();
         }
    }

    public function alterar($id_editora, $nome)
    {
        try {

            $sql = "UPDATE editora SET nome =:nome WHERE id_editora = :id_editora";

            $stm = $this->con->prepare($sql);

            $stm->bindValue(":nome", $nome);

            $stm->bindValue(":id_editora", $id_editora);

            $stm->execute();

            return true;
        } 
        catch (PDOException $e) {
            return false;
        }
        catch (Exception $e) {
            return false;
         }
    }

    public function inserir($nome)
    {
        try {

            $sql = "INSERT INTO editora (nome) VALUES(:nome)";

            $stm = $this->con->prepare($sql);

            $stm->bindValue(":nome", $nome);

            $stm->execute();

            return true;
        }
        catch (PDOException $e) {
            return false;
        } 
        catch (Exception $e) {
            return false;
        } 
    }

    public function deletar($id_editora)
    {

        try {

            $this->con->beginTransaction();

            $this->deletarLocacao($id_editora);
            $this->deletarExemplar($id_editora);
            $this->deletarLivro($id_editora);
            $this->deletarEditora($id_editora);

            $this->con->commit();
        }
        catch (PDOException $e) {

            $this->con->rollback();
            return false;
        } 
        catch (Exception $e) {

            $this->con->rollback();
            return false;
        } 
    }

   private function deletarLivro($id_editora)
    {

        $sql = "DELETE FROM livro WHERE id_editora = :id_editora";

        $stm = $this->con->prepare($sql);

        $stm->bindValue(":id_editora", $id_editora);

        $stm->execute();
    }
   private function deletarExemplar($id_editora)
    {


        $sql = "DELETE FROM exemplar WHERE id_livro IN(SELECT id_livro FROM livro WHERE id_editora = :id_editora)";

        $stm = $this->con->prepare($sql);

        $stm->bindValue(":id_editora", $id_editora);
        
        $stm->execute();
    }

     private function deletarLocacao($id_editora)
    {


        $sql = "DELETE FROM locacao WHERE id_exemplar IN
                (SELECT e.id_exemplar 
                FROM exemplar e 
                JOIN livro l ON l.id_livro= e.id_livro
                WHERE l.id_editora = :id_editora)";

        $stm = $this->con->prepare($sql);

        $stm->bindValue(":id_editora", $id_editora);

        $stm->execute();
    }

    private function deletarEditora($id_editora)
    {


        $sql = "DELETE FROM editora WHERE id_editora = :id_editora";

        $stm = $this->con->prepare($sql);

        $stm->bindValue(":id_editora", $id_editora);
        
        $stm->execute();
    }
}
