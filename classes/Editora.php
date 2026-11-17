<?php
require_once 'Conexao.php';
 
class Editora{

private $con;

  public function __construct() {
    $this->con = Conexao::getConexao();
 }

 public function obter_id($id=null){
    try {
        $sql = 'SELECT * FROM editora';
        $stm = $this->con->query($sql);
        if(isset($id)){
            $sql.= ' WHERE id_editora = ?';
            $stm = $this->con->prepare($sql);
            $stm->execute([$id]);
        }
        $editora = $stm->fetchAll(PDO::FETCH_ASSOC);
        return $editora;    
    }
    catch(Exception $e){
        return array();
    }
    catch(PDOException $e){
        return array();
    }
    
 }

 public function obter_id3($id=null){
        $this->con = Conexao::getConexao();
        $sql = 'SELECT id_editora, nome, data_cadastro FROM editora';
     if(!isset($id)){
        $sql .= 'WHERE id_editora = ?';
     }
     $sql .= '';    
 }
}