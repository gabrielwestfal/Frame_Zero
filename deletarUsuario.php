<?php
include 'configUsuario.php';
if (empty($_SESSION['logado'])) {
    definirMensagem('erro', 'Você precisa estar logado para excluir a conta');
    header("Location: login.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: perfil.php");
    exit();
}
excluirUsuario($conn, $_SESSION['id']);
?>
