<?php 
require_once "Conexao.php";

class Locacao{

private $con;

public function __construct() {
    $this->con = Conexao::getConexao();
}

public function obter_id($id_locacao){
        try{
            $sql = "SELECT  l.id_locacao,
                            l.id_exemplar,
                            l.id_usuario,
                            DATE_FORMAT(l.data_locacao, '%d/%m/%Y') AS data_locacao,
                            DATE_FORMAT(l.data_devolucao_prevista, '%d/%m/%Y') AS data_devolucao_prevista,
                            DATE_FORMAT(l.data_devolucao, '%d/%m/%Y') AS data_devolucao,
                            l.id_status_locacao,
                            u.nome AS nome_usuario,
                            li.titulo AS titulo_livro,
                            li.id_livro AS id_livro,
                            li.imagem AS imagem_livro,
                            s.descricao AS status_locacao_desc
                    FROM   locacao  l
                    JOIN  usuario u ON l.id_usuario = u.id_usuario
                    JOIN  status_locacao s  ON l.id_status_locacao = s.id_status_locacao
                    JOIN  exemplar e ON e.id_exemplar = l.id_exemplar
                    JOIN  livro li ON e.id_livro  = li.id_livro 
                    WHERE l.id_locacao = :id_locacao";

            $stm = $this->con->prepare($sql);

            $stm->bindValue(":id_locacao",$id_locacao);

            $stm->execute();

            $dado = $stm->fetch(PDO::FETCH_ASSOC);

            return $dado;
        }catch(PDOException $e){
            return array();
        }
        catch(Exception $e){
            return array();
        }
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

    public function obter($nome_usuario=null, $titulo_livro=null,  $id_status_locacao=null){
        try{
            $params = [];
            $sql = "SELECT  l.id_locacao,
                            l.id_exemplar,
                            l.id_usuario,
                            DATE_FORMAT(l.data_locacao, '%d/%m/%Y') AS data_locacao,
                            DATE_FORMAT(l.data_devolucao_prevista, '%d/%m/%Y') AS data_devolucao_prevista,
                            DATE_FORMAT(l.data_devolucao, '%d/%m/%Y') AS data_devolucao,
                            l.id_status_locacao,
                            u.nome AS nome_usuario,
                            li.titulo AS titulo_livro,
                            li.imagem AS imagem_livro,
                            li.id_livro AS id_livro,
                            s.descricao AS status_locacao_desc
                    FROM   locacao  l
                    JOIN  usuario u ON l.id_usuario = u.id_usuario
                    JOIN  status_locacao s  ON l.id_status_locacao = s.id_status_locacao
                    JOIN  exemplar e ON e.id_exemplar = l.id_exemplar
                    JOIN  livro li ON e.id_livro  = li.id_livro 
                    WHERE 1=1 ";
                
                if (!empty($nome_usuario)) {
                    $sql .= " AND UPPER(u.nome) LIKE UPPER(?)";
                    $params[] = "%$nome_usuario%";
                }
                
                if (!empty($titulo_livro)) {
                    $sql .= " AND UPPER(li.titulo) LIKE UPPER(?)";
                    $params[] = "%$titulo_livro%";
                }

                if (!empty($id_status_locacao)) {
                    $sql .= " AND l.id_status_locacao = ?";
                    $params[] = "$id_status_locacao";
                }
                
              
                
                $smt = $this->con->prepare($sql);
                $smt->execute($params);

                $dados = $smt->fetchAll(PDO::FETCH_ASSOC);

                return $dados;
            }catch(PDOException $e){
                echo $e->getMessage();
                return array();
            }
            catch(Exception $e){
                echo $e->getMessage();
                return array();
            }
    }


    public function alterar( $id_locacao,
                            $id_usuario,
                            $data_locacao,
                            $data_devolucao_prevista,
                            $data_devolucao,
                            $id_status_locacao,
                            ){
    try{
        $params = [];
        $sql = "UPDATE locacao 
                SET id_usuario = :id_usuario,
                    data_locacao = :data_locacao,
                    data_devolucao_prevista = :data_devolucao_prevista,       
                    data_devolucao = :data_devolucao,
                    id_status_locacao = :id_status_locacao
                WHERE id_locacao = :id_locacao";

        $smt = $this->con->prepare($sql);
        
        $params = [
                    ":id_usuario"=>$id_usuario,
                    ":id_locacao"=>$id_locacao,
                    ":data_locacao"=>$data_locacao,
                    ":data_devolucao"=>$data_devolucao,
                    ":data_devolucao_prevista"=>$data_devolucao_prevista,
                    ":id_status_locacao"=>$id_status_locacao  
        ];

        $smt->execute($params);

        return true;
    }catch(PDOException $e){
        return false;
    }
    catch(Exception $e){
        return false;
    }
    }


       public function obter_exemplar_livro($id_livro){
            $stm = $this->con->prepare("SELECT id_exemplar 
                                        FROM exemplar exe
                                        WHERE id_livro = :id_livro 
                                        AND NOT EXISTS(
                                        SELECT 1 FROM locacao lo 
                                        WHERE lo.id_exemplar = exe.id_exemplar
                                        AND lo.id_status_locacao IN(1, 2))");
            
            $stm->execute([":id_livro"=>$id_livro]);
            
            $dado = $stm->fetch(PDO::FETCH_ASSOC);
            
            if(empty($dado['id_exemplar'])){
                return null;
            }
            
            return $dado['id_exemplar']; 
        }


    public function inserir( 
                            $id_usuario,
                            $id_exemplar,
                            $data_devolucao_prevista
                            ){
        try{
            $params = [];
            $sql = "INSERT INTO locacao( 
                    id_usuario,
                    id_exemplar,
                    data_devolucao_prevista 
                    )
                    VALUES(
                        :id_usuario,
                        :id_exemplar,
                        :data_devolucao_prevista
                        )";

            $smt = $this->con->prepare($sql);
            
            $params = [
                    ":id_usuario"=>$id_usuario,
                    ":id_exemplar"=>$id_exemplar,
                    ":data_devolucao_prevista"=>$data_devolucao_prevista
            ];
            var_dump($params);
            $smt->execute($params);

            return true;
        }catch(PDOException $e){
            echo $e->getCode();
            return false;
        }
        catch(Exception $e){
            return false;
        }
        }


    public function excluir($id_locacao){
        try{
            $this->con->beginTransaction();
            $sql = "DELETE FROM locacao WHERE id_locacao = :id_locacao";

            $stm = $this->con->prepare($sql);

            $stm->bindValue(":id_locacao",$id_locacao);

            $stm->execute();

            $this->con->commit();   
            return true;
        }catch(PDOException $e){
            $this->con->rollback();   
            return false;
        }
        catch(Exception $e){
            $this->con->rollback();   
            return false;
        }
    }
}