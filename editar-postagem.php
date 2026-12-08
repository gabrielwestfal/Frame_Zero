<?php
include 'config.php';

if (empty($_SESSION['logado']) || $_SESSION['logado'] != 1) {
    definirMensagem('erro', 'Você precisa estar logado');
    header('Location: login.php');
    exit();
}

$idUsuario = intval($_SESSION['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    if ($id <= 0 || $titulo === '' || $descricao === '') {
        definirMensagem('erro', 'Preencha todos os campos');
        header('Location: editar-postagem.php?id=' . $id);
        exit();
    }

    $tituloSeguro = mysqli_real_escape_string($conn, $titulo);
    $descricaoSegura = mysqli_real_escape_string($conn, $descricao);
    $sql = "UPDATE noticias
            SET titulo = '$tituloSeguro', descricao = '$descricaoSegura'
            WHERE id = $id AND id_usuario = $idUsuario";

    if (mysqli_query($conn, $sql) && mysqli_affected_rows($conn) >= 0) {
        definirMensagem('sucesso', 'Notícia atualizada com sucesso');
        header('Location: posts.php');
    } else {
        definirMensagem('erro', 'Não foi possível atualizar esta notícia');
        header('Location: editar-postagem.php?id=' . $id);
    }
    exit();
}

$id = intval($_GET['id'] ?? 0);
$sql = "SELECT id, titulo, descricao
        FROM noticias
        WHERE id = $id AND id_usuario = $idUsuario";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) !== 1) {
    definirMensagem('erro', 'Notícia não encontrada ou acesso negado');
    header('Location: posts.php');
    exit();
}

$dados = mysqli_fetch_assoc($result);
criarTopo('Editar notícia');
?>

<main class="container page-content editor-layout">
    <section class="page-heading">
        <div>
            <span class="eyebrow">PAINEL DO EDITOR / EDITAR PUBLICAÇÃO</span>
            <h1>Editar notícia</h1>
        </div>
        <a class="button button-secondary" href="posts.php">Voltar às notícias</a>
    </section>

    <form class="form-panel editor-form" action="editar-postagem.php" method="post">
        <input type="hidden" name="id" value="<?php echo intval($dados['id']); ?>">
        <div class="site-form">
            <label for="titulo">Título da notícia</label>
            <input id="titulo" name="titulo" type="text" value="<?php echo htmlspecialchars($dados['titulo']); ?>" maxlength="120" required>

            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" rows="5" maxlength="220" required><?php echo htmlspecialchars($dados['descricao']); ?></textarea>

            <div class="editor-actions">
                <a class="button button-secondary" href="posts.php">Cancelar</a>
                <button class="button button-primary" type="submit">Salvar alterações</button>
            </div>
        </div>
    </form>
</main>

<?php echo $rodape; ?>
