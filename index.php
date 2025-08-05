<?php
session_start();
require 'conexao.php';

$sql = 'SELECT * FROM leads';
$result = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CRUD - Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>

</head>

<body>
  <header class="flex items-center justify-between bg-gray-200 rounded-full m-4 py-2 px-6">
    <h2 class="font-bold text-gray-900 text-xl">Usuário(s)</h2>
    <a class="bg-blue-500 text-white px-4 py-1 rounded-full font-semibold text-xl" href="register.php">Adicionar</a>
  </header>
  <section class="flex items-center justify-center">
    <table class="border border-gray-200">
      <thead class="bg-gray-300">
        <tr>
          <th class="border px-4 py-2">ID</th>
          <th class="border px-4 py-2">Nome</th>
          <th class="border px-4 py-2">Email</th>
          <th class="border px-4 py-2">Telefone</th>
          <th class="border px-4 py-2">Ações</th>

        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td class="border px-4 py-2"><?= htmlspecialchars(($row['id'])) ?></td>
            <td class="border px-4 py-2"><?= htmlspecialchars(($row['nome'])) ?></td>
            <td class="border px-4 py-2"><?= htmlspecialchars(($row['email'])) ?></td>
            <td class="border px-4 py-2"><?= htmlspecialchars(($row['telefone'])) ?></td>
            <td class="">
              <div class="flex justify-center items-center gap-2">
                <a href="#" class="bg-blue-500 rounded-full px-2 py-1 font-bold">Visualizar</a>
                <a href="#" class="bg-blue-500 rounded-full px-2 py-1 font-bold">Editar</a>
                <a href="services/delete_script.php?id=<?= $row['id']?>" class="bg-red-500 rounded-full px-2 py-1 font-bold">Excluir</a>
              </div>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </section>
</body>

</html>