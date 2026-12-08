<?php
include 'config.php';
if($_SESSION['logado'] == 0){
    definirMensagem('erro', 'Você precisa estar logado para acessar o perfil');
    header("Location: login.php");
    exit();
}

function criarPostagem($conn, $titulo, $descricao, $id_usuario){
    $titulo = mysqli_real_escape_string($conn, $titulo);
    $descricao = mysqli_real_escape_string($conn, $descricao);
    $id_usuario = (int) $id_usuario;

    $sql = "INSERT INTO `noticias` (`titulo`, `descricao`,`id_usuario`)
            VALUES ('$titulo', '$descricao', $id_usuario)";

    if (mysqli_query($conn, $sql)) {
        definirMensagem('sucesso', 'Notícia cadastrada com sucesso');
        header("Location: posts.php");
    } else {
        definirMensagem('erro', 'Erro ao cadastrar notícia: ' . mysqli_error($conn));
        header("Location: inserir-postagem.php");
    }
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    if ($titulo == '' || $descricao == '') {
        definirMensagem('erro', 'Preencha o título e a descrição');
        header("Location: inserir-postagem.php");
        exit();
    }
    criarPostagem($conn, $titulo, $descricao, $_SESSION['id']);
}
criarTopo('Nova notícia');
?>

<main class="container page-content editor-layout">
    <section class="page-heading">
        <div>
            <span class="eyebrow">PAINEL DO EDITOR / NOVA PUBLICAÇÃO</span>
            <h1>Escrever notícia</h1>
            <p>Prepare uma nova publicação para a comunidade FrameZero.</p>
        </div>
        <a class="button button-secondary" href="posts.php"><ion-icon name="arrow-back-outline"></ion-icon> Voltar às notícias</a>
    </section>

    <div class="editor-grid">
        <form class="form-panel editor-form" action="inserir-postagem.php" method="post">
            <div class="site-form">
                <label for="titulo">Título da notícia</label>
                <input id="titulo" name="titulo" type="text" placeholder="Escreva um título claro e interessante" maxlength="120" required>
                <span class="field-hint">Um bom título ajuda os leitores a entender o assunto.</span>

                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" rows="3" maxlength="220" placeholder="Conte em poucas palavras o que o leitor vai encontrar..." required></textarea>

                <div class="editor-actions">
                    <button class="button button-secondary" type="reset">Limpar campos</button>
                    <button class="button button-primary" type="submit">Publicar notícia <ion-icon name="arrow-forward-outline"></ion-icon></button>
                </div>
            </div>
        </form>

        <aside class="editor-tips">
            <span class="eyebrow">DICAS DE REDAÇÃO</span>
            <h2>Uma boa notícia começa com clareza.</h2>
            <ul>
                <li><ion-icon name="checkmark-circle-outline"></ion-icon><span>Prefira títulos diretos e informativos.</span></li>
                <li><ion-icon name="checkmark-circle-outline"></ion-icon><span>Resuma os pontos principais no primeiro parágrafo.</span></li>
                <li><ion-icon name="checkmark-circle-outline"></ion-icon><span>Revise nomes, datas e informações antes de publicar.</span></li>
            </ul>
        </aside>
    </div>
</main>

<?php echo $rodape; ?>
