<?php
include 'config.php';
function criarUsuario($conn, $senha, $email){
    $dados = buscarLogin($email, $senha, $conn);
    if ($dados) {
        definirMensagem('erro', 'Usuário já cadastrado');
        header("Location: index.php");
        exit();
    }
    $senha = $_POST['senha'];
    $email = $_POST['email'];

$sql = "INSERT INTO usuarios (email, senha)
        VALUES ('$email','$senha')";

if (mysqli_query($conn, $sql)) {
    definirMensagem('sucesso', 'Usuário inserido com sucesso');
    $_SESSION['email'] = $email;
    $_SESSION['senha'] = $senha;
    $_SESSION['id'] = mysqli_insert_id($conn);
    $_SESSION['logado'] = 1;
} else {
    definirMensagem('erro', 'Erro ao inserir usuário: ' . mysqli_error($conn));
    $_SESSION['logado'] = 0;
}
header("Location: index.php");

mysqli_close($conn);

}

function excluirUsuario($conn, $id){
    $id = (int) $id;

    // apaga primeiro as notícias do usuário, depois o usuário
    if (mysqli_query($conn, "DELETE FROM `postagens` WHERE `idUsuario` = $id")
        && mysqli_query($conn, "DELETE FROM `usuarios` WHERE `id` = $id")) {
        $_SESSION = [];
        session_regenerate_id(true);
        definirMensagem('sucesso', 'Usuário excluído com sucesso');
        header("Location: index.php");
    } else {
        definirMensagem('erro', 'Erro ao excluir usuário: ' . mysqli_error($conn));
        header("Location: perfil.php");
    }
    exit();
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

function atualizarPerfil($conn, $email, $id) {
    $sql = "UPDATE `usuarios`
            SET `email` = '$email'
            WHERE `id` = '$id'";

    if (mysqli_query($conn, $sql)) {
        definirMensagem('sucesso', 'Perfil atualizado com sucesso');
        $_SESSION['email'] = $email;
    } else {
        definirMensagem('erro', 'Erro ao atualizar perfil: ' . mysqli_error($conn));
    }
}
?>