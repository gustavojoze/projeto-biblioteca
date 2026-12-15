<?php
namespace App\Models;

use App\Core\Conexao;
use Exception;
use PDO;
use PDOException;

class Usuario{

    private $conexao;

    public function __construct()
    {
        $this->conexao = Conexao::getConexao();
    }

    public function obter($status = null, $cpf = null, $nome = null)
    {
        try{
            $sql = "SELECT id_usuario,
                           nome,
                           data_cadastro,
                           email,
                           telefone,
                           endereco,
                           cpf,
                           status,
                           CASE status WHEN 1 THEN 'Ativo' ELSE 'Inativo' END AS status_desc
                      FROM usuario
                     WHERE 1=1";

            $params = [];

            if (!empty($cpf)) {
                $sql .= " AND cpf = :cpf";
                $params[':cpf'] = preg_replace('/\D/', '', $cpf);
            }

            if (!empty($nome))
            {
                $sql .= " AND UPPER(nome) LIKE UPPER(:nome)";
                $params[':nome'] = "%$nome%";
            }

            if (!empty($status)) {
                $sql .= " AND status = :status";
                $params[':status'] = $status;
            }
            

            $stmt = $this->conexao->prepare($sql);
            $stmt->execute($params);
            $dados =  $stmt->fetchAll(PDO::FETCH_ASSOC);

            
            foreach ($dados as &$usuario) {
                $usuario['telefone'] = $this->formatar_telefone($usuario['telefone']);
                $usuario['cpf_formatado'] = $this->formatar_cpf($usuario['cpf']);
            }
            return $dados;
        } catch (PDOException $e) {
            return array();
        } catch (Exception $e) {
            return array();
        }
    }

    public function obter_id($id_usuario)
    {
        try{
            $sql = $this->conexao->prepare("SELECT id_usuario,
                                                   nome,
                                                   DATE_FORMAT(data_cadastro, '%d/%m/%Y') AS data_cadastro,
                                                   email,
                                                   telefone,
                                                   endereco,
                                                   cpf,
                                                   status,
                                                   CASE status WHEN 1 THEN 'Ativo' ELSE 'Inativo' END AS status_desc
                                               FROM usuario
                                              WHERE id_usuario = :id_usuario");
            $sql->bindValue(':id_usuario', $id_usuario);
            $sql->execute();              
            $dados = $sql->fetch(PDO::FETCH_ASSOC);   

            if (!$dados) {
                return array();
            }

            $dados['telefone'] = $this->formatar_telefone($dados['telefone']);
            $dados['cpf_formatado'] = $this->formatar_cpf($dados['cpf']);

            return $dados;
        }catch(PDOException $e)
        {
            return array();
        }catch(Exception $e)
        {
            return array();
        }
        
    }

    private function formatar_telefone($telefone)
    {
        $telefone_formatado = $telefone;

        if (preg_match('/^\d{11}$/', $telefone))
        {
            $telefone_formatado = preg_replace('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3', $telefone);
        }

        return $telefone_formatado;
    }

    private function formatar_cpf($cpf)
    {
        $cpf_formatado = $cpf;

        if (preg_match('/^\d{11}$/', $cpf))
        {
            $cpf_formatado = preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $cpf);
        }

        return $cpf_formatado;
    }

    public function excluir($id_usuario){
        try{
            $sql = $this->conexao->prepare("DELETE FROM usuario WHERE id_usuario = :id_usuario");

            $sql->bindValue(':id_usuario', $id_usuario);
            $sql->execute();

        }catch(PDOException $e)
        {
            null;
        }catch(Exception $e)
        {
            null;
        }
    }

    public function incluir($dados)
    {
        try{
            $cpf = preg_replace('/[^0-9]/', '', $dados['cpf']);

            $sql = $this->conexao->prepare("INSERT INTO usuario (
                                            nome,
                                            cpf,
                                            email,
                                            telefone,
                                            endereco,
                                            status)
                                            VALUES(
                                            :nome,
                                            :cpf,
                                            LOWER(:email),
                                            :telefone,
                                            LOWER(:endereco),
                                            :status)");

            $sql->bindValue(':nome',     ucwords(strtolower($dados['nome'])));
            $sql->bindValue(':cpf',      $cpf);
            $sql->bindValue(':email',    $dados['email']);
            $sql->bindValue(':telefone', $dados['telefone']);
            $sql->bindValue(':endereco', $dados['endereco']);
            $sql->bindValue(':status',   $dados['status']);
            $sql->execute();

            return $this->conexao->lastInsertId();

        }catch(PDOException $e)
        {
            return null;
        }catch(Exception $e)
        {
            return null;
        }
    }

    public function alterar($dados){
        try{

            $cpf = preg_replace('/[^0-9]/', '', $dados['cpf']);

            $sql = $this->conexao->prepare("UPDATE usuario
                                               SET nome = :nome,
                                                   email = LOWER(:email),
                                                   telefone = :telefone,
                                                   endereco = LOWER(:endereco),
                                                   status = :status,
                                                   cpf    = :cpf
                                             WHERE id_usuario = :id_usuario");

            $sql->bindValue(':nome', ucwords(strtolower($dados['nome'])));
            $sql->bindValue(':email', $dados['email']);
            $sql->bindValue(':telefone', $dados['telefone']);
            $sql->bindValue(':endereco', $dados['endereco']);
            $sql->bindValue(':status', $dados['status']);
            $sql->bindValue(':id_usuario', $dados['id_usuario']);
            $sql->bindValue(':cpf', $cpf);
            $sql->execute();
            return true;
        } catch (PDOException $e) {
            return false;
        } catch (Exception $e) {
            return false;
        }
    }

    public function validar_usuario($dados, $id_usuario = null){

        if(!$this->validar_cpf($dados['cpf'])){
            return 'CPF inválido!';
        }

        if($this->vrf_cpf_cadastrado($dados['cpf'], $id_usuario)){
            return 'CPF já cadastrado!';
        }

        if(!$this->validar_email($dados['email'])){
            return 'Email inválido!';
        }

        $telefone = $dados['telefone'];

        $telefone = preg_replace('/[^0-9]/', '', $dados['telefone']);
        
        if(!is_numeric($telefone)){
            return 'Telefone inválido!';
        }

        if(!in_array($dados['status'], [0, 1])){
            return 'Status inválido!';
        }

        if(strlen($dados['nome']) > 100){
            return 'Nome deve conter até 100 caracteres!';
        }

        if(strlen($dados['endereco']) > 1000){
            return 'Endereço deve conter até 1000 caracteres!';
        }

    }

    private function validar_cpf($cpf){
        // Remove caracteres não numéricos
        
        $cpf = preg_replace('/[^0-9]/', '', $cpf);

        // Verifica se tem 11 dígitos
        if (strlen($cpf) !== 11) return false;

        // Verifica se todos os dígitos são iguais (ex: 111.111.111-11)
        if (preg_match('/(\d)\1{10}/', $cpf)) return false;

        // Validação do primeiro dígito verificador
        for ($t = 9; $t < 11; $t++) {
            $soma = 0;
            for ($i = 0; $i < $t; $i++) {
                $soma += $cpf[$i] * (($t + 1) - $i);
            }
            $digito = (10 * $soma) % 11;
            $digito = ($digito == 10) ? 0 : $digito;
            if ($cpf[$t] != $digito) return false;
        }

        return true;
    }

    private function vrf_cpf_cadastrado($cpf, $id_usuario){
                try{
            $sql = $this->conexao->prepare("SELECT id_usuario
                                              FROM usuario 
                                             WHERE cpf = :cpf
                                               AND (:id_usuario IS NULL OR id_usuario <> :id_usuario)");

            $sql->bindValue(':cpf', $cpf);
            $sql->bindValue(':id_usuario', $id_usuario);
            $sql->execute();
            
            $dados = $sql->fetch(PDO::FETCH_ASSOC);
            if(!empty($dados['id_usuario'])){
                return true;
            }
            return false;
        } catch (PDOException $e) {
            return false;
        } catch (Exception $e) {
            return false;
        }
    }

    private function validar_email($email){
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public function obter_total(){
        try{
            $sql = $this->conexao->query(" SELECT COUNT(1) AS total
                                             FROM usuario");

            $dados = $sql->fetch(PDO::FETCH_ASSOC);

            if(isset($dados['total'])){
                return $dados['total'];
            }
        }catch(PDOException | Exception $e)
        {
            return 0;
        }
    }
    

}