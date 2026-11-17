<?php 
class Conexao{
    private static $con;

    public static function getConexao(){
        if(!isset(self::$con))
        {            
            try{
                self::$con = new PDO("mysql:host=localhost;dbname=projeto_biblioteca;port=3306",'root','root');
                self::$con->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
                
            }
            catch(PDOException $e){
                die('Erro ao conectar ao banco de dados: ' . $e->getMessage());
            }
            catch(Exception $e){
                die('Outros erros não estabelecidos: '. $e->getMessage());
            }
            return self::$con;
        }    
    }
}