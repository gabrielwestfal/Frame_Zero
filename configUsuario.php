<?php
include 'config.php';
function criarUsuario($conn, $senha, $email){
    
$senha = $_POST['senha'];
$email = $_POST['email'];

$sql = "INSERT INTO usuarios (email, senha)
        VALUES ('$email','$senha')";

if (mysqli_query($conn, $sql)) {
    definirMensagem('sucesso', 'Usuário inserido com sucesso');
    $_SESSION['email'] = $email;
    $_SESSION['logado'] = 1;
} else {
    definirMensagem('erro', 'Erro ao inserir usuário: ' . mysqli_error($conn));
    $_SESSION['logado'] = 0;
}
header("Location: index.php");

mysqli_close($conn);

}

function sairUsuario($conn){
    $_SESSION = [];
    session_regenerate_id(true);

    definirMensagem('sucesso', 'Você saiu com sucesso');
    header("Location: index.php");
}
function buscarLogin($email, $senha, $conn) {
    $dados = "";

    $sql = "SELECT * FROM `usuarios`
            WHERE `email` = '$email'
            AND `senha` = '$senha'";

    $resultado = mysqli_query($conn, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        $dados = mysqli_fetch_assoc($resultado);
    }

    return $dados;
}
?>