<?php
session_start();
require 'conexao.php';

?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CRUD - Registro</title>
  <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="">
  <header class="flex items-center justify-between bg-gray-200 rounded-full m-4 py-2 px-6">
    <h2 class="font-bold text-gray-900 text-xl">Registro de Lead</h2>
    <a class="bg-blue-500 text-white px-4 py-1 rounded-full font-semibold text-xl" href="index.php">Voltar</a>
  </header>
  <section class="flex items-center justify-center">

    <form action="services/cadastro_script.php" method="post" class="flex flex-col items-center justify-between gap-2">
      <input type="text" name="nome" placeholder="Nome" class="w-full border border-gray-500 rounded-md p-1" required>
      <div class="flex items-center justify-between gap-2">
        <input type="text" name="email" placeholder="Email" class="border border-gray-500 rounded-md p-1 w-full" required>
        <input type="text" name="telefone" placeholder="Telefone" class="border border-gray-500 rounded-md p-1 w-full" required>
      </div>
      <button type="submit" class="bg-blue-500 text-white font-bold p-2 rounded-xl w-full">Cadastrar</button>
    </form>

  </section>
</body>

</html>