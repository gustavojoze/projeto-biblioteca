<?php 

namespace App\Models;

use App\Core\Conexao;
use Exception;
use PDO;
use PDOException;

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
                return array();
            }
            catch(Exception $e){
                return array();
            }
    }

    public function alterar($id_livro, $nome_livro, $descricao_livro, $id_autor, 
                            $anoPublicacao_livro, $id_editora, $id_categoria, $isbn_livro, 
                            $id_status, $img){
    try{
        $params = [];
        if(empty($img)){
                $img = 'livro.png';
            }
            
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
        if($isbn_livro === ''){
            $isbn_livro = null;
        }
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

    public function inserir($nome_livro, $descricao_livro, $id_autor, 
                                $anoPublicacao_livro, $id_editora, $id_categoria, $isbn_livro, 
                                $id_status, $img){
        try{
            $params = [];
            if(empty($img)){
                $img = 'livro.png';
            }
            $sql = "INSERT INTO livro(  titulo,
                                        descricao,
                                        id_autor,
                                        id_editora,
                                        id_categoria,
                                        ISBN,
                                        status,
                                        ano_publicacao,
                                        imagem)
                    VALUES(
                        :nome_livro,
                        :descricao_livro,
                        :id_autor,
                        :id_editora,
                        :id_categoria,
                        :isbn_livro, 
                        :id_status,
                        :anoPublicacao_livro,
                        :img
                        )";

            $smt = $this->con->prepare($sql);
           
            if($isbn_livro === ''){
                $isbn_livro = null;
            }
           
            $params = [
                ":nome_livro"=>$nome_livro,
                ":descricao_livro"=>$descricao_livro,
                ":id_autor"=>$id_autor,
                ":anoPublicacao_livro"=>$anoPublicacao_livro,
                ":id_editora"=>$id_editora,
                ":id_categoria"=>$id_categoria,
                ":isbn_livro"=>$isbn_livro,
                ":id_status"=>$id_status,
                ":img"=>$img
            ];

            $smt->execute($params);

            return $this->con->lastInsertId();
        }catch(PDOException $e){
            return false;
        }
        catch(Exception $e){
            return false;
        }
        }


    public function excluir($id_livro){
        try{
            $this->con->beginTransaction();
            $sql = "DELETE FROM livro WHERE id_livro = :id_livro";

            $stm = $this->con->prepare($sql);

            $stm->bindValue(":id_livro",$id_livro);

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
    /**
     * Valida os dados do formulário.
     *
     * $isbn_original é o ISBN já gravado no banco, usado na alteração.
     * Se o ISBN não mudou, o checksum não é revalidado: registros antigos
     * podem ter sido cadastrados fora do padrão e precisam continuar editáveis.
     */
    public function validar_forms($dados, $isbn_original = null){
        if(!$this->validar_ano_publicao($dados['ano_publicacao'])){
            return 'Ano de publicação invalido';
        }
        if(!in_array($dados['status'],[0,1])){
            return 'Status invalido';
        }
        if(!is_numeric($dados['id_autor'])){
            return 'Autor invalido';
        }
         if(!is_numeric($dados['id_editora'])){
            return 'Editor invalido';
        }
         if(!is_numeric($dados['id_categoria'])){
            return 'Categoria invalido';
        }
        if(strlen($dados['titulo'])>200){
            return 'Titulo maior que 200 caracteres';
        }
        if(strlen($dados['descricao'])>1000){
            return 'Descrição maior que 1000 caracteres';
        }
        if($dados['isbn'] !== $isbn_original && !$this->validar_isbn($dados['isbn'])){
            return 'ISBN invalido';
        }
    }

    private function validar_ano_publicao($ano){
        $ano = trim($ano);
        
        $ano_atual = date('Y');
        
        return ctype_digit($ano) && $ano >= 1000 && $ano <= $ano_atual;
    }

   
        private function validar_isbn($isbn){
        if (empty($isbn)) return true;

        // Remove hífens e espaços
        $isbn = str_replace(['-', ' '], '', $isbn);

        // Valida ISBN-10
        if (strlen($isbn) === 10) {
            if (!preg_match('/^\d{9}[\dXx]$/', $isbn)) return false;

            $soma = 0;
            for ($i = 0; $i < 9; $i++) {
                $soma += (int)$isbn[$i] * (10 - $i);
            }

            $digitoVerificador = strtoupper($isbn[9]);
            $soma += ($digitoVerificador === 'X') ? 10 : (int)$digitoVerificador;

            return $soma % 11 === 0;
        }

        // Valida ISBN-13
        if (strlen($isbn) === 13 && preg_match('/^\d{13}$/', $isbn)) {
            $soma = 0;
            for ($i = 0; $i < 12; $i++) {
                $soma += (int)$isbn[$i] * ($i % 2 === 0 ? 1 : 3);
            }
            $digitoVerificador = (10 - ($soma % 10)) % 10;
            return $digitoVerificador === (int)$isbn[12];
        }

        return false;
    }

    /**
     * Verifica se o ISBN já pertence a outro livro.
     * $id_ignorar é usado na alteração para não comparar o livro com ele mesmo.
     */
    public function isbn_em_uso($isbn, $id_ignorar = null){
        try{
            $sql = "SELECT COUNT(1) AS total FROM livro WHERE ISBN = :isbn";

            if(!empty($id_ignorar)){
                $sql .= " AND id_livro <> :id_livro";
            }

            $stm = $this->con->prepare($sql);
            $stm->bindValue(":isbn", $isbn);

            if(!empty($id_ignorar)){
                $stm->bindValue(":id_livro", $id_ignorar);
            }

            $stm->execute();

            $dado = $stm->fetch(PDO::FETCH_ASSOC);

            return isset($dado['total']) && $dado['total'] > 0;
        }catch(PDOException $e){
            return false;
        }
        catch(Exception $e){
            return false;
        }
    }

    public function vrf_livro_disponivel($id_livro)
    {
        try{
            $sql = $this->con->prepare("SELECT l.id_livro
                                              FROM livro l
                                              JOIN exemplar e ON l.id_livro = e.id_livro
                                             WHERE l.id_livro = :id_livro
                                              AND NOT EXISTS (SELECT 1
                                                                FROM locacao lo
                                                               WHERE lo.id_exemplar = e.id_exemplar
                                                                 AND lo.id_status_locacao IN(1, 2))");
            $sql->bindValue(':id_livro', $id_livro);
            $sql->execute();
            $dados = $sql->fetch(PDO::FETCH_ASSOC);
            if(isset($dados['id_livro'])){
                return true;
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

     public function obter_livros_disponiveis(){
        try{
            $sql = $this->con->query(" SELECT DISTINCT l.id_livro,
                                                  l.titulo
                                              FROM livro l
                                              JOIN exemplar exe ON l.id_livro = exe.id_livro
                                              WHERE NOT EXISTS (SELECT 1 
                                                                  FROM locacao lo
                                                                 WHERE lo.id_exemplar = exe.id_exemplar
                                                                   AND lo.id_status_locacao IN(1, 2))");

            $dados = $sql->fetchAll(PDO::FETCH_ASSOC);
            return $dados;
        }catch(PDOException | Exception $e)
        {
            return array();
        }
    }
    public function obter_total(){
        try{
            $sql = $this->con->query(" SELECT COUNT(1) AS total
                                            FROM livro l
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

    
    public function remover_imagem_banco($id_livro){
        try{
            $this->con->beginTransaction();
            $sql = "UPDATE livro SET imagem = null WHERE id_livro = :id_livro";

            $stm = $this->con->prepare($sql);

            $stm->bindValue(":id_livro",$id_livro);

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