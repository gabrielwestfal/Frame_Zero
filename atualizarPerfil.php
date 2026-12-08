<?php 
include 'conn.php';
include 'configUsuario.php';
if($_SESSION['logado'] == 0){
    definirMensagem('erro', 'Você precisa estar logado para acessar o perfil');
    header("Location: login.php");
    exit();
}

$id = $_SESSION['id'];
$email = $_POST['email'];

if (empty($email)) {
    definirMensagem('erro', 'O campo de e-mail não pode estar vazio');
    header("Location: perfil.php");
    exit();
}

if ($email !== $_SESSION['email']) {
    atualizarPerfil($conn, $email, $id);
    definirMensagem('sucesso', 'Perfil atualizado com sucesso');
    header("Location: perfil.php");
    exit();
}else {
    definirMensagem('erro', 'Nenhum dado foi alterado');
    header("Location: perfil.php");
    exit();
}




?>