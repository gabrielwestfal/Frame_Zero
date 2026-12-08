<?php
require("conn.php");
require("configUsuario.php");
if($_SESSION['logado'] == 0){
    definirMensagem('erro', 'Você precisa estar logado para acessar o perfil');
    header("Location: login.php");
    exit();
}
sairUsuario($conn);

header("Location: index.php");
?>