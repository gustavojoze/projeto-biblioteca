<?php 
namespace App\Core;

use Exception;
use PDO;
use PDOException;

class Rotinas{

    private $con;

    public function __construct()
    {
        $this->con = Conexao::getConexao();
    }
    
    public function verifica_execucao($rotina){
      try{
            $sql = $this->con->prepare("SELECT ultima_execucao 
                                              FROM controle_rotinas
                                             WHERE rotina = :rotina");

            $sql->bindValue(':rotina', $rotina);
            $sql->execute();              
            $dados = $sql->fetch(PDO::FETCH_ASSOC);   

            if(isset($dados['ultima_execucao'])){
                return $dados['ultima_execucao'] == date('Y-m-d');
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
    
   private function atualizar_atrasos(){
        try{
            $sql = $this->con->query("UPDATE locacao
                                             SET id_status_locacao = 2
                                           WHERE id_status_locacao = 1
                                             AND data_devolucao_prevista < CURDATE()");            
        }catch(PDOException $e)
        {
            null;
        }catch(Exception $e)
        {
            null;
        }
    }

    private function set_ultima_execucao($rotina){
        try{
            $sql = $this->con->prepare("UPDATE controle_rotinas
                                               SET ultima_execucao = now()
                                             WHERE rotina = :rotina");

            $sql->bindValue(':rotina', $rotina);
            $sql->execute();              
        }catch(PDOException $e)
        {
            null;
        }catch(Exception $e)
        {
            null;
        }
    }

    public function executar_rotina($rotina){

        if(!$this->verifica_execucao($rotina))
        {
            $this->atualizar_atrasos();
            $this->set_ultima_execucao($rotina);
        }
    }

} 
    