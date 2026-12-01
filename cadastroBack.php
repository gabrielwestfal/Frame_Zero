<?php
session_start();
require("conn.php");
require("configUsuario.php");

$email = $_POST['email'];
$senha = $_POST['senha'];

criarUsuario($conn, $senha, $email);

?>