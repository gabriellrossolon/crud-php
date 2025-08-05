  <?php
  include '../conexao.php';

  $nome = $_POST['nome'];
  $email = $_POST['email'];
  $telefone = $_POST['telefone'];

  $sql = "INSERT INTO `leads`(`nome`, `email`, `telefone`) 
  VALUES ('$nome','$email','$telefone')";

  if (mysqli_query($conexao, $sql)) {
    $mensagem = "$nome foi cadastrado com sucesso";
  } else $mensagem = "Erro ao cadastrar $nome";
  ?>

  <!DOCTYPE html>
  <html lang="pt-BR">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Document</title>
  </head>

  <body>
    <div class="flex flex-col items-center justify-center h-screen gap-2">
      <p class="bg-gray-200 font-bold p-2 rounded-md"><?= $mensagem ?></p>
      <a class="bg-blue-500 text-white font-bold py-2 px-6 rounded-full" href="../index.php">Voltar</a>
    </div>
  </body>

  </html>