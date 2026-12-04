<?php 

require_once 'Conexao.php';

class Usuario{
    private $con;

    public function __construct(){
        
        $this->con = Conexao::getConexao();
    }

    public function obter(){
        try{
            $sql = "SELECT * FROM usuario";

            $stm = $this->con->prepare($sql);

            $stm->execute();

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




}