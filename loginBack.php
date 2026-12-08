<?php
include_once 'conn.php';
include_once 'configUsuario.php';


$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';
$usuario = buscarLogin($email, $senha, $conn);

if ($usuario != 1 && $usuario !='') {
    $_SESSION["logado"] = 1;
    $_SESSION["id"] = $usuario['id'];
    $_SESSION['email'] = $email;
    
    definirMensagem('sucesso', 'Login realizado com sucesso');
    header("Location: perfil.php");
    
} else {
    $_SESSION["logado"] = 0;
    definirMensagem('erro', 'E-mail ou senha incorretos');

    header("Location: login.php");
}
?>