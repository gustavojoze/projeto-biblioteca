<?php 

require_once 'Conexao.php';

class Livro{
    
    private $con;

    public function __construct()
    {
        $this->con = Conexao::getConexao();    
    }

    public function obter_id($id_livro){
        try{
            $sql = "SELECT l.id_livro,
                        l.titulo, 
                        l.descricao,
                        l.id_autor,
                        l.id_editora,
                        l.id_categoria,
                        DATE_FORMAT(l.data_cadastro, '%d/%m/%Y') AS data_cadastro,
                        l.ISBN, 
                        CASE l.status WHEN 1 THEN 'Ativo' ELSE 'Inativo' END AS status_desc,
                        l.ano_publicacao,
                        l.imagem,
                        a.nome AS nome_autor,
                        e.nome AS nome_editora,
                        c.descricao AS categoria 
                    FROM livro l 
                    JOIN autor a ON l.id_autor = a.id_autor
                    JOIN categoria c ON l.id_categoria = c.id_categoria
                    LEFT JOIN editora e ON l.id_editora = e.id_editora
                    WHERE l.id_livro = :id_livro";

            $stm = $this->con->prepare($sql);

            $stm->bindValue(":id_livro",$id_livro);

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

    public function obter($nome_livro=null, $nome_autor=null,  $id_categoria=null, $nome_editora=null){
        try{
            $params = [];
            $sql = "SELECT l.id_livro,
                            l.titulo, 
                            l.descricao,
                            l.id_autor,
                            l.id_editora,
                            l.id_categoria,
                            DATE_FORMAT(l.data_cadastro, '%d/%m/%Y') AS data_cadastro,
                            l.ISBN, 
                            CASE l.status WHEN 1 THEN 'Ativo' ELSE 'Inativo' END AS status_desc,
                            l.ano_publicacao,
                            l.imagem,
                            a.nome AS nome_autor,
                            e.nome AS nome_editora,
                            c.descricao AS categoria 
                    FROM livro l 
                    JOIN autor a ON l.id_autor = a.id_autor
                    JOIN categoria c ON l.id_categoria = c.id_categoria
                    LEFT JOIN editora e ON l.id_editora = e.id_editora
                    WHERE 1=1 ";
                
                if (!empty($nome_livro)) {
                    $sql .= " AND UPPER(l.titulo) LIKE UPPER(?)";
                    $params[] = "%$nome_livro%";
                }
                
                if (!empty($nome_autor)) {
                    $sql .= " AND UPPER(a.nome) LIKE UPPER(?)";
                    $params[] = "%$nome_autor%";
                }

                if (!empty($id_categoria)) {
                    $sql .= " AND c.id_categoria = ?";
                    $params[] = "$id_categoria";
                }
                
                if (!empty($nome_editora)) {
                    $sql .= " AND UPPER(e.nome) LIKE UPPER(?)";
                    $params[] = "%$nome_editora%";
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

    public function alterar($id_livro, $nome_livro, $descricao_livro, $id_autor, 
                            $anoPublicacao_livro, $id_editora, $id_categoria, $isbn_livro, 
                            $id_status, $img,){
    try{
        $params = [];
        $sql = "UPDATE livro 
                SET titulo = :nome_livro,
                    descricao = :descricao_livro,
                    id_autor = :id_autor,
                    ano_publicacao = :anoPublicacao_livro,
                    id_editora = :id_editora,
                    id_categoria = :id_categoria,
                    ISBN = :isbn_livro, 
                    status = :id_status,
                    imagem = :img
                WHERE id_livro = :id_livro";

        $smt = $this->con->prepare($sql);
        
        $params = [
            ":nome_livro"=>$nome_livro,
            ":descricao_livro"=>$descricao_livro,
            ":id_autor"=>$id_autor,
            ":anoPublicacao_livro"=>$anoPublicacao_livro,
            ":id_editora"=>$id_editora,
            ":id_categoria"=>$id_categoria,
            ":isbn_livro"=>$isbn_livro,
            ":id_status"=>$id_status,
            ":img"=>$img,
            ":id_livro"=>$id_livro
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


}