<?php
include 'config.php';

if (empty($_SESSION['logado']) || $_SESSION['logado'] != 1) {
    definirMensagem('erro', 'Você precisa estar logado');
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: posts.php');
    exit();
}

$id = intval($_POST['id'] ?? 0);
$idUsuario = intval($_SESSION['id']);

if ($id <= 0) {
    definirMensagem('erro', 'Notícia inválida');
    header('Location: posts.php');
    exit();
}

$sql = "DELETE FROM noticias WHERE id = $id AND id_usuario = $idUsuario";

if (mysqli_query($conn, $sql) && mysqli_affected_rows($conn) > 0) {
    definirMensagem('sucesso', 'Notícia excluída com sucesso');
} else {
    definirMensagem('erro', 'Não foi possível excluir esta notícia');
}

header('Location: posts.php');
exit();
