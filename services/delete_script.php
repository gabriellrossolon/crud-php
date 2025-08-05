<?php
require '../conexao.php';

if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $sql = "DELETE FROM leads WHERE id = $id";

  if (mysqli_query($conexao, $sql)) {
    header('Location: ../index.php');
    exit;
  } else {
    echo "Erro ao deletar registro.";
  }
} else {
  echo "ID não informado;";
}
