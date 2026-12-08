<?php
include 'config.php';
criarTopo('Notícias');
?>

<main class="container page-content">
    <section class="page-heading">
        <div>
            <span class="eyebrow">FRAMEZERO / COBERTURA</span>
            <h1>Todas as notícias</h1>
            <p>As novidades mais recentes do universo dos games, em um só lugar.</p>
        </div>
        <span class="heading-count">EDIÇÃO 2026</span>
    </section>

    <?php
    $sql = "SELECT noticias.id, noticias.titulo, noticias.descricao,
                   noticias.id_usuario, usuarios.email
            FROM noticias
            INNER JOIN usuarios ON usuarios.id = noticias.id_usuario
            ORDER BY noticias.id DESC";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo '<section class="news-grid listing-grid" aria-label="Lista de notícias">';

        while ($dados = mysqli_fetch_assoc($result)) {
            $titulo = htmlspecialchars($dados['titulo']);
            $descricao = htmlspecialchars($dados['descricao']);
            $email = htmlspecialchars($dados['email']);

            echo '<article class="news-card">
                <div class="card-body">
                    <div class="card-top">
                        <span class="badge badge-cyan">NOTÍCIA</span>
                        <time class="card-time">' . $email . '</time>
                    </div>
                    <h2>' . $titulo . '</h2>
                    <p>' . $descricao . '</p>';

            if (!empty($_SESSION['logado']) && intval($_SESSION['id']) === intval($dados['id_usuario'])) {
                echo '<div class="news-card-actions">
                    <a class="button button-secondary" href="editar-postagem.php?id=' . intval($dados['id']) . '">Editar</a>
                    <form action="deletar-postagem.php" method="post" onsubmit="return confirm(\'Excluir esta notícia?\')">
                        <input type="hidden" name="id" value="' . intval($dados['id']) . '">
                        <button class="button button-danger" type="submit">Excluir</button>
                    </form>
                </div>';
            }

            echo '
                </div>
            </article>';
        }

        echo '</section>';
    } else {
        echo '<p>Nenhuma notícia encontrada</p>';
    }
    ?>

</main>

<?php echo $rodape; ?>