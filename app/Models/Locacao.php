<?php
namespace App\Models;

use App\Core\Conexao;
use Exception;
use PDO;
use PDOException;

class Locacao{

    private $con;

    public function __construct()
    {
        $this->con = Conexao::getConexao();
    }

    public function obter_id_usuario($id_usuario){
         try{
            $sql = $this->con->prepare("SELECT DATE_FORMAT(l.data_locacao, '%d/%m/%Y') AS data_locacao,
                                                   DATE_FORMAT(l.data_devolucao, '%d/%m/%Y') AS data_devolucao,
                                                   l.id_status_locacao,
                                                   li.imagem,
                                                   li.titulo
                                              FROM locacao l
                                              JOIN exemplar e ON l.id_exemplar = e.id_exemplar
                                              JOIN livro li   ON e.id_livro = li.id_livro
                                             WHERE l.id_usuario = :id_usuario");

            $sql->bindValue(':id_usuario', $id_usuario);
            $sql->execute();              
            $dados = $sql->fetchAll(PDO::FETCH_ASSOC);   

            return $dados;
        }catch(PDOException $e)
        {
            return array();
        }catch(Exception $e)
        {
            return array();
        }
    }

    public function obter($usuario = null, $titulo = null, $id_status_locacao = null, $id_usuario = null){
         try{
            $params = [];

            $sql = "SELECT l.id_locacao,
                           DATE_FORMAT(l.data_devolucao, '%d/%m/%Y') AS data_devolucao,
                           DATE_FORMAT(l.data_devolucao_prevista, '%d/%m/%Y') AS data_devolucao_prevista,
                           DATE_FORMAT(l.data_locacao, '%d/%m/%Y') AS data_locacao,
                           s.descricao AS status_locacao_desc,
                           u.nome AS usuario,
                           v.titulo AS livro,
                           v.imagem,
                           l.id_status_locacao
                      FROM locacao l
                      JOIN exemplar e       ON l.id_exemplar = e.id_exemplar
                      JOIN livro v          ON e.id_livro = v.id_livro
                      JOIN status_locacao s ON l.id_status_locacao = s.id_status_locacao
                      JOIN usuario u        ON l.id_usuario = u.id_usuario
                     WHERE 1=1";

            if (!empty($usuario)) {
                $sql .= " AND UPPER(u.nome) LIKE UPPER(:usuario)";
                $params[':usuario'] = "%$usuario%";
            }
            if (!empty($titulo)) {
                $sql .= " AND UPPER(v.titulo) LIKE UPPER(:titulo)";
                $params[':titulo'] = "%$titulo%";
            }
            if (!empty($id_status_locacao)) {
                $sql .= " AND l.id_status_locacao = :id_status_locacao";
                $params[':id_status_locacao'] = $id_status_locacao;
            }

            if(!empty($id_usuario)){
                $sql .= " AND u.id_usuario = :id_usuario";
                $params[':id_usuario'] = $id_usuario;
            }

            $sql .= " ORDER BY l.data_locacao DESC LIMIT 100";
            
            $stmt = $this->con->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        }catch(PDOException $e)
        {
            return array();
        }catch(Exception $e)
        {
            return array();
        }
    }

    public function obter_id($id_locacao){
        try{
            $sql = $this->con->prepare("SELECT l.id_locacao,
                                                   DATE_FORMAT(l.data_devolucao, '%d/%m/%Y') AS data_devolucao,
                                                   DATE_FORMAT(l.data_devolucao_prevista, '%d/%m/%Y') AS data_devolucao_prevista,
                                                   DATE_FORMAT(l.data_locacao, '%d/%m/%Y') AS data_locacao,
                                                   u.id_usuario,
                                                   u.nome,
                                                   li.id_livro,
                                                   li.titulo,
                                                   l.id_status_locacao,
                                                   sl.descricao AS status_desc
                                              FROM locacao l
                                              JOIN exemplar e ON l.id_exemplar = e.id_exemplar
                                              JOIN livro li   ON e.id_livro = li.id_livro
                                              JOIN usuario u  ON l.id_usuario = u.id_usuario
                                              JOIN status_locacao sl ON l.id_status_locacao = sl.id_status_locacao
                                             WHERE l.id_locacao = :id_locacao");

            $sql->bindValue(':id_locacao', $id_locacao);
            $sql->execute();              
            $dados = $sql->fetch(PDO::FETCH_ASSOC);   

            return $dados;
        }catch(PDOException $e)
        {
            return array();
        }catch(Exception $e)
        {
            return array();
        }
    }

    public function incluir($id_usuario, $id_livro, $data_devolucao_prevista){
        try{
            $id_exemplar = $this->obter_id_exemplar_livro_disponivel($id_livro);

            $sql = $this->con->prepare("INSERT INTO locacao
                                            (
                                            id_exemplar,
                                            id_usuario,
                                            data_devolucao_prevista
                                            )
                                            VALUES (
                                            :id_exemplar,
                                            :id_usuario,
                                            :data_devolucao_prevista
                                            )");

            $sql->bindValue(':id_exemplar', $id_exemplar);
            $sql->bindValue(':id_usuario', $id_usuario);
            $sql->bindValue(':data_devolucao_prevista', $data_devolucao_prevista);
            $sql->execute();   
            return $this->con->lastInsertId();           
        }catch(PDOException $e)
        {
           return null;  
        }catch(Exception $e)
        {
           return null;
        }
    }

    private function obter_id_exemplar_livro_disponivel($id_livro){
        try{
            $sql = $this->con->prepare("SELECT exe.id_exemplar
                                              FROM exemplar exe
                                             WHERE exe.id_livro = :id_livro
                                               AND NOT EXISTS (SELECT 1 
                                                                 FROM locacao lo
                                                                WHERE lo.id_exemplar = exe.id_exemplar
                                                                  AND lo.id_status_locacao IN(1, 2))");

            $sql->bindValue(':id_livro', $id_livro);
            $sql->execute();              
            $dados = $sql->fetch(PDO::FETCH_ASSOC);   

            if(isset($dados['id_exemplar'])){
                return $dados['id_exemplar'];
            }
            return null;
        }catch(PDOException $e)
        {
            return null;
        }catch(Exception $e)
        {
            return null;
        }
    }

    public function devolver_aluguel($id_locacao){
        try{
            $sql = $this->con->prepare("UPDATE locacao
                                               SET id_status_locacao = 3,
                                                   data_devolucao = now()
                                              WHERE id_locacao = :id_locacao");

            $sql->bindValue(':id_locacao', $id_locacao);
            $sql->execute();              
        }catch(PDOException $e)
        {
            return null;
        }catch(Exception $e)
        {
            return null;
        }
    }

   public function excluir_devolvido($id_locacao){
        try{
            $sql = $this->con->prepare("DELETE FROM locacao WHERE id_locacao = :id_locacao");

            $sql->bindValue(':id_locacao', $id_locacao);
            $sql->execute();              
        }catch(PDOException $e)
        {
            return null;
        }catch(Exception $e)
        {
            return null;
        }
    }
}
