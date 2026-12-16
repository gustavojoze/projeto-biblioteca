<?php
namespace App\Models;

use Exception;

Class Imagem{

    const DIRETORIO_IMAGEM = __DIR__ . '/../../imagens/';
    
    private $livro;

    public function __construct(){
        $this->livro = new Livro();
    }

    public function salvar_imagem($id_livro = null)
    {
        $erro            = '';
        $imagem_retorno  = '';
        $imagem_antiga   = '';

        $alteracao       = !empty($id_livro);

        //Alteração
        if($alteracao)
        {
            $imagem_antiga = $this->livro->obter_id($id_livro)['imagem'];
        }
        

        //Cadastro ou alteração de nova imagem
        if (!empty($_FILES['imagem']['name']))
        {
            $retorno = $this->gravar_imagem_fisica();

            if(!empty($retorno['erro']))
            {
                $erro           = $retorno['erro'];
                $imagem_retorno = '';
            }else
            {
                $imagem_retorno = $retorno['imagem'];
            }

            if($alteracao && empty($erro))
            {
                $this->remover_imagem(htmlspecialchars($imagem_antiga), $id_livro);
            }
        
        // Exclusão de imagem existente
        }elseif(isset($_POST['remover_imagem']) && $_POST['remover_imagem'] == '1')
        {
            $this->remover_imagem($imagem_antiga, $id_livro);
            $imagem_retorno = '';
        }else
        {
            $imagem_retorno = $imagem_antiga;
        }
        
        $resposta = [
            "erro"           => $erro,
            "imagem_retorno" => $imagem_retorno
        ];

        return $resposta;
    }

    public function remover_imagem($nome_imagem, $id_livro = null)
    {
        if(!empty($id_livro))
        {
            $this->livro->remover_imagem_banco($id_livro);
        }

        if($nome_imagem != 'livro.png'){
            $this->remover_imagem_fisica($nome_imagem);
        }
        
    }

    public function gravar_imagem_fisica()
    {
        try{
            $retorno = [
                "erro" => "",
                "imagem" => ""
            ];

            // Verifica se o campo "imagem" está presente e sem erro
            if ($_FILES['imagem']['error'] !== UPLOAD_ERR_OK)
            {
                $retorno['erro'] = 'Falha no cadastro de imagem, tente mais tarde!';

                return $retorno; // Nenhuma imagem enviada ou erro no envio
            }

            $imagem_temporaria = $_FILES['imagem']['tmp_name'];
            $nome_original     = $_FILES['imagem']['name'];

            $tipo_arquivo_mime = mime_content_type($imagem_temporaria);

            // Verifica se é uma imagem válida
            if (strpos($tipo_arquivo_mime, 'image/') === false)
            {
                $retorno['erro'] = "O arquivo enviado não é uma imagem válida.";
                return $retorno;
            }

            // Gera nome único preservando a extensão original
            $extensao  = pathinfo($nome_original, PATHINFO_EXTENSION);
            $nome_unico = uniqid('img_', true) . '.' . strtolower($extensao);

            $caminho_destino = self::DIRETORIO_IMAGEM.$nome_unico;

            // Cria pasta se não existir
            if (!is_dir(self::DIRETORIO_IMAGEM))
            {
                mkdir(self::DIRETORIO_IMAGEM, 0777, true);
            }

            // Move o arquivo para a pasta de destino
            if (!move_uploaded_file($imagem_temporaria, $caminho_destino))
            {
                $retorno['erro'] = "Erro ao salvar a imagem.";
                return $retorno;
            }

            $retorno['imagem'] = $nome_unico;
   
            return $retorno;
        } catch (Exception $e)
        {
            $retorno['erro'] = 'Falha ao cadastrar imagem, tente novamente mais tarde!';
            return $retorno;
        }
    }

    public function remover_imagem_fisica($nome_imagem)
    {
        // Caminho completo da imagem
        $caminho = self::DIRETORIO_IMAGEM.$nome_imagem;

        // Verifica se o nome foi passado e o arquivo existe
        if (!empty($nome_imagem) && file_exists($caminho))
        {
            @unlink($caminho);
        }
    }

    /**
     * Devolve o nome do arquivo que a view deve exibir.
     * Se a capa cadastrada não existir em disco (caso do seed), usa a padrão.
     */
    public function nome_arquivo($nome_imagem)
    {
        if (empty($nome_imagem))
        {
            return 'livro.png';
        }

        if (!file_exists(self::DIRETORIO_IMAGEM.$nome_imagem))
        {
            return 'livro.png';
        }

        return $nome_imagem;
    }

}
?>