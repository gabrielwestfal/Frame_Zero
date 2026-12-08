<?php
session_start();
require("conn.php");

function criarTopo($titulo) {
    $topo = '<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FrameZero - '.$titulo.'</title>
    <link rel="icon" type="image/png" href="./assets/logo-editor.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="topbar">
        <div class="topbar-container">
            <a href="index.php" class="brand dflex-center">
                <img src="./assets/logo.jpg" alt="Logo FrameZero" class="brand-icon">
                <span class="brand-name">FRAME<span class="highlight">ZERO</span></span>
            </a>
            '.criarMenu(@$_SESSION["logado"]).'
        </div>
    </header>';

    echo $topo;
    exibirMensagem();
}

function criarMenu($logado) {
    $menu = "";
    if ($logado == 1) {
        $menu = '<nav class="nav-menu">
                    '.criarLinkMenu("index.php", 'home-outline', "Início").'
                    '.criarLinkMenu("posts.php", 'newspaper-outline', "Notícias").'
                    '.criarLinkMenu("inserir-postagem.php", 'add-outline', "Nova Notícia").'
                    '.criarLinkMenu("perfil.php", 'person-outline', "Perfil").'
                    '.criarLinkMenu("sairUsuario.php", 'exit-outline', "Sair").'
                 </nav>';
    } else {
        $menu = '<nav class="nav-menu">
                    '.criarLinkMenu("index.php", 'home-outline', "Início").'
                    '.criarLinkMenu("posts.php", 'newspaper-outline', "Notícias").'
                    '.criarLinkMenu("login.php", 'lock-closed-outline', "Acessar").'
                    '.criarLinkMenu("cadastroFront.php", 'person-add-outline', "Cadastrar").'
                 </nav>';
    }
    return $menu;
}

$rodape = '<footer class="footer dflex-center">
    <div class="container footer-content">
        <div class="footer-brand">
            <span class="brand-name">FRAME<span class="highlight">ZERO</span></span>
            <p>&copy; 2026 FrameZero Gaming News. Todos os direitos reservados.</p>
        </div>
        <div class="footer-links">
            <a href="index.php">Início</a>
            <a href="posts.php">Notícias</a>
            <a href="login.php">Acessar</a>
        </div>
    </div>
</footer>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>';

function linkAtivo($pagina) {
    $link = basename($_SERVER['PHP_SELF']);
    $paginaAtiva = "";
    if ($link == $pagina) {
        $paginaAtiva = "active";
    } else {
        $paginaAtiva = "";
    }
    return $paginaAtiva;
}

function criarLinkMenu($pagina, $icon, $nome) {
    $html = '<a class="btn nav-link '.linkAtivo($pagina).'" href="'.$pagina.'"><ion-icon name="'.$icon.'"></ion-icon> '.$nome.'</a>';
    return $html;
}
function definirMensagem($tipo, $texto) {
    // $tipo: "sucesso" ou "erro"
    $_SESSION['mensagem'] = ['tipo' => $tipo, 'texto' => $texto];
}

function exibirMensagem() {
    if (isset($_SESSION['mensagem'])) {
        $tipo  = $_SESSION['mensagem']['tipo'] === 'erro' ? 'erro' : 'sucesso';
        $texto = htmlspecialchars($_SESSION['mensagem']['texto']);
        $icone = $tipo === 'erro' ? 'close-circle-outline' : 'checkmark-circle-outline';

        echo '<div id="toast" class="toast toast-' . $tipo . '">
                <ion-icon name="' . $icone . '"></ion-icon>
                <span>' . $texto . '</span>
              </div>
              <script>
                setTimeout(function () {
                    var t = document.getElementById("toast");
                    if (t) {
                        t.classList.add("toast-sumir");
                        setTimeout(function () { t.remove(); }, 500);
                    }
                }, 4000);
              </script>';
        unset($_SESSION['mensagem']);
    }
}
?>