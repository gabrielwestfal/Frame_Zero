<?php
include 'config.php';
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
        <form class="form-panel editor-form" action="#" method="post">
            <div class="site-form">
                <label for="titulo">Título da notícia</label>
                <input id="titulo" name="titulo" type="text" placeholder="Escreva um título claro e interessante" maxlength="120" required>
                <span class="field-hint">Um bom título ajuda os leitores a entender o assunto.</span>

                <label for="resumo">Resumo</label>
                <textarea id="resumo" name="resumo" rows="3" maxlength="220" placeholder="Conte em poucas palavras o que o leitor vai encontrar..." required></textarea>

                <div class="form-row">
                    <div>
                        <label for="categoria">Categoria</label>
                        <select id="categoria" name="categoria" required>
                            <option value="">Selecione uma categoria</option>
                            <option>PC &amp; Consoles</option>
                            <option>Hardware</option>
                            <option>E-sports</option>
                            <option>Indústria</option>
                            <option>Guias</option>
                        </select>
                    </div>
                    <div>
                        <label for="autor">Autor</label>
                        <input id="autor" name="autor" type="text" placeholder="Nome do autor" required>
                    </div>
                </div>

                <label for="imagem">Imagem de capa</label>
                <input id="imagem" name="imagem" type="url" placeholder="https://exemplo.com/imagem.jpg">
                <span class="field-hint">Cole o endereço de uma imagem para ilustrar a publicação.</span>

                <label for="conteudo">Conteúdo</label>
                <textarea id="conteudo" name="conteudo" rows="12" placeholder="Escreva o conteúdo completo da notícia..." required></textarea>

                <div class="editor-actions">
                    <button class="button button-secondary" type="reset">Limpar campos</button>
                    <button class="button button-primary" type="submit">Publicar notícia <ion-icon name="arrow-forward-outline"></ion-icon></button>
                </div>
                <p class="demo-note">Interface demonstrativa: as notícias não são salvas nem publicadas.</p>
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
