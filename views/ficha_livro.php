<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ficha do Livro</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white min-h-screen">
  <?php 
  require_once '../classes/Livro.php';
  require_once '../classes/Exemplar.php';

  $livro = new Livro();
  $exemplar = new Exemplar();
  $qntExemplar = 0;
  $exemplares  = [];
  $id_livro    = '';
  
  if(isset($_GET['id']) && is_numeric($_GET['id'])){
    
    $get_id_livro = htmlspecialchars($_GET['id']);
    
    $livro = $livro->obter_id($get_id_livro);
    if(!empty($livro)){
    
    $exemplares = $exemplar->obter_exemplar_livro($get_id_livro);

    $qntExemplar = count($exemplares);

    // echo '<pre>';
    //  print_r($exemplares);
    // echo '</pre>';
    extract($livro);
     }else{
       header('Location: ../index.php');
       exit;
     }
  }else{
    header('Location: ../index.php');
    exit;
  }
  ?>
  <?php
  require_once 'menu.php';
  ?>
  <!-- Conteúdo principal -->
  <main class="p-4 max-w-5xl mx-auto mt-6 bg-gray-800 rounded-lg shadow-lg relative">

    <!-- Botões no topo da ficha -->
    <div class="flex justify-between mb-4">
      <a href="lista_livros.php" class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-1 px-4 rounded text-sm">
        ← Voltar
      </a>
      <div class="flex gap-2">
        <a href="cadastro_livro.php?id=<?= $id_livro ?? '' ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-1 px-4 rounded text-sm">
          Alterar
        </a>
        <a href="excluir_livro.php?id=<?= $id_livro ?? '' ?>" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-1 px-4 rounded text-sm">
          Excluir
        </a>
      </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-6">
      
      <!-- Imagem do livro -->
      <div class="flex-shrink-0">
        <img src="../imagens/<?= $imagem ?? '' ?>" alt="../imagens/<?= $imagem ?? '' ?>" class="w-full lg:w-60 h-auto rounded-lg shadow-md" />
      </div>
<div class="flex-1">
        <h2 class="text-3xl font-bold mb-2"><?= $titulo ?? '' ?></h2>
        <p class="text-gray-300 mb-4">
          <?= $descricao ?? '' ?>
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
          <div>
            <span class="text-gray-400">Autor:</span>
            <p class="text-white font-medium"><?= $nome_autor ?? '' ?></p>
          </div>
          <div>
            <span class="text-gray-400">Editora:</span>
            <p class="text-white font-medium"><?= $nome_editora ?? '' ?></p>
          </div>
          <div>
            <span class="text-gray-400">Data de Cadastro:</span>
            <p class="text-white font-medium"><?= $data_cadastro ?? '' ?></p>
          </div>
          <div>
            <span class="text-gray-400">Categoria:</span>
            <p class="text-white font-medium"><?= $categoria ?? '' ?></p>
          </div>
          <?php 
          if(!empty($ISBN)){
          ?>
            <div>
              <span class="text-gray-400">ISBN:</span>
                <p class="text-white font-medium"><?= $ISBN ?? '' ?></p>
              </div>
            <div>
            <?php 
            }
            ?>
            <span class="text-gray-400">Status:</span>
            <p class="text-white font-medium"><?= $status_desc ?? '' ?></p>
          </div>
          <div>
            <span class="text-gray-400">Ano de Publicação:</span>
            <p class="text-white font-medium"><?= $ano_publicacao ?? '' ?></p>
          </div>
          <div>
            <span class="text-gray-400">Exemplares Disponíveis:</span>
            <p class="text-white font-medium"><?= $qntExemplar ?> unidades</p>
          </div>
        </div>
      </div>
    </div>
    

    <!-- Lista de Exemplares -->
    <section class="mt-6 bg-gray-700 p-4 rounded-lg">
      <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-semibold">Exemplares Disponíveis</h3>
        <!-- Botão para Adicionar Novo Exemplar no canto superior direito -->
        <a href="cadastro_exemplar.php?id_livro=<?= $id_livro ?? '' ?>" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded">
          Novo
        </a>
      </div>
      <?php 
        if(!empty($exemplares)){
      ?>
      <table class="min-w-full table-auto text-sm">
        <thead>
          <tr>
            <th class="py-2 px-4 text-left text-sm font-semibold">ID</th>
            <th class="py-2 px-4 text-left text-sm font-semibold">Data Cadastro</th>
            <th class="py-2 px-4 text-left text-sm font-semibold">Status</th>
            <th class="py-2 px-4 text-left text-sm font-semibold"></th>
          </tr>
        </thead>
        <tbody>
          <?php
              foreach($exemplares as $exe){
            ?>
          <tr class="hover:bg-gray-600">
            <td class="py-2 px-4"><?= $exe['codigo'] ?></td>
            <td class="py-2 px-4"><?= $exe['data_cadastro'] ?></td>
            <td class="py-2 px-4"><?= $exe['status_locacao'] ?></td>
            <td class="py-2 px-4">
              <a href="excluir_exemplar.php?id=<?=$exe['id_exemplar']?>" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-1 px-4 rounded">Excluir</a>
            </td>
          </tr>
           <?php 
         }
      ?>
        </tbody>
      </table>
     <?php 
        }else{ 
          echo '<p class="text-center"> Nenhum exemplar cadastrado para este livro.</p>'; 
        }
      ?>
      
      
      
    </section>
  </main>

</body>
</html>
