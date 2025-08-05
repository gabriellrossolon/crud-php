<?php
$server = 'localhost';
$port = 3307;
$user = "root";
$pass = "";
$db = "crud_php";

$conexao = mysqli_connect($server, $user, $pass, $db, $port) 
or die ('Não foi possivel conectar');
?>