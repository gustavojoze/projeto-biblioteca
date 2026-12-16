<?php 
namespace App\Core;

use Exception;
use PDO;
use PDOException;

require_once __DIR__ . '/../../config/env.php';

class Conexao{
    private static $con;

    public static function getConexao(){
        if(!isset(self::$con))
        {            
            try{
                $host = getenv('DB_HOST');
                $port = getenv('DB_PORT');
                $name = getenv('DB_NAME');
                $user = getenv('DB_USER');
                $pass = getenv('DB_PASS');

                if($user === false || $pass === false){
                    die('Configuracao do banco de dados ausente. Verifique o arquivo .env.');
                }

                self::$con = new PDO(
                    "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4",
                    $user,
                    $pass
                );
                self::$con->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
                
            }
            catch(PDOException $e){
                die('Erro ao conectar ao banco de dados: ' . $e->getMessage());
            }
            catch(Exception $e){
                die('Outros erros não estabelecidos: '. $e->getMessage());
            }
        }    
        return self::$con;
    }
}