<?php
require_once '../classes/Usuario.php';
require_once '../classes/Locacao.php';

$usuario = new Usuario();
$locacao = new Locacao();

if(isset($_GET['id']) && is_numeric($_GET['id']))
{
  $id = htmlspecialchars($_GET['id']);

  $dados_usuario = $usuario->obter_id($id);

  if(empty($dados_usuario)){
    header('Location: lista_usuarios.php');
    exit;
  }
  extract($dados_usuario);

  $dados_locacao = $locacao->obter_id_usuario($id_usuario);
  
}else{
  header('Location: lista_usuarios.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ficha do Usuário</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white min-h-screen">

<?php
require_once 'menu.php';
?>

  <!-- Ficha do usuário -->
  <main class="p-4 max-w-5xl mx-auto mt-6 bg-gray-800 rounded-lg shadow-lg relative">

    <!-- Botões no topo -->
    <div class="flex justify-between mb-4">
      <a href="lista_usuarios.php" class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-1 px-4 rounded text-sm">
        ← Voltar
      </a>
      <a href="cadastro_usuario.php?id=<?= $id_usuario ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-1 px-4 rounded text-sm">
        ✏️ Alterar
      </a>
    </div>

    <!-- Conteúdo da ficha -->
    <h2 class="text-3xl font-bold mb-4">Ficha do Usuário</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6 text-sm">
      <div>
        <span class="text-gray-400">CPF:</span>
        <p class="text-white font-medium break-words"><?= $cpf_formatado ?></p>
      </div>
      <div>
        <span class="text-gray-400">Nome Completo:</span>
        <p class="text-white font-medium break-words"><?= $nome ?></p>
      </div>
      <div>
        <span class="text-gray-400">E-mail:</span>
        <p class="text-white font-medium break-words"><?= $email ?></p>
      </div>
      <div>
        <span class="text-gray-400">Telefone:</span>
        <p class="text-white font-medium break-words"><?= $telefone ?></p>
      </div>
      <div>
        <span class="text-gray-400">Data de Cadastro:</span>
        <p class="text-white font-medium break-words"><?= $data_cadastro ?></p>
      </div>
      <div>
        <span class="text-gray-400">Endereço:</span>
        <p class="text-white font-medium break-words"><?= $endereco ?></p>
      </div>
      <div>
        <span class="text-gray-400">Status:</span>
        <p class="text-white font-medium"><?= $status_desc ?></p>
      </div>
    </div>

    <!-- Histórico de aluguéis -->
    <div>
      <h3 class="text-2xl font-semibold mb-4">Histórico de Aluguéis</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        
        <?php
        foreach($dados_locacao as $loc){
          ?>
          <div class="bg-gray-700 p-4 rounded-lg shadow-md hover:bg-gray-600">
            <div class="flex items-center">
              <img src="../imagens/<?= $loc['imagem'] ?>" alt="Capa do livro" class="w-16 h-20 object-cover rounded-md shadow border border-gray-600">
              <div class="ml-4">
                <h4 class="text-lg font-semibold"><?= $loc['titulo'] ?></h4>
                <p class="text-sm text-gray-300 break-words">Locado em: <?= $loc['data_locacao'] ?></p>
                <?php
                if(!empty($loc['data_devolucao'])){
                  ?>
                  <p class="text-sm text-gray-300 break-words">Devolvido em: <?= $loc['data_devolucao'] ?></p>
                  <?php
                }

                if($loc['id_status_locacao'] == 1 /** Alugado */){
                  ?>
                  <span class="bg-blue-500 text-white font-semibold py-1 px-2 rounded text-xs">Alugado</span>
                  <?php
                }

                if($loc['id_status_locacao'] == 2 /** Atrasado */){
                  ?>
                  <span class="bg-red-500 text-white font-semibold py-1 px-2 rounded text-xs">Atrasado</span>
                  <?php
                }

                if($loc['id_status_locacao'] == 3 /** Devolvida */){
                  ?>
                  <span class="bg-green-500 text-white font-semibold py-1 px-2 rounded text-xs">Devolvido</span>
                  <?php
                }
                 ?>
              
              </div>
            </div>
          </div>
          <?php
        } 
        if(empty($dados_locacao)){
          echo 'Nenhum aluguel realizado para este usuário.';
        }
        
        ?>
      </div>
    </div>

  </main>
</body>
</html>
