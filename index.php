<?php
include 'config.php';
criarTopo('Gaming News');
?>

<main class="container">
    <?php
        if (isset($_SESSION['mensagem']) && $_SESSION['mensagem'] != '') {
            echo $_SESSION['mensagem'];
            $_SESSION['mensagem'] = '';
        }
    ?>

    <!-- Destaques Principais -->
    <section class="hero-grid" aria-label="Destaques principais">
        <article class="hero-card hero-main">
            <div class="hero-overlay">
                <span class="badge badge-live">URGENTE</span>
                <h1>Novo RPG de mundo aberto revela 30 minutos de gameplay rodando em 4K a 60 FPS</h1>
                <p>Estúdio detalha sistema de combate dinâmico, escolhas com impacto no mapa e requisitos oficiais para PC.</p>
                <div class="meta">
                    <span>Por Redação FrameZero</span>
                    <span>•</span>
                    <time>Há 12 min</time>
                </div>
            </div>
        </article>

        <div class="hero-side">
            <article class="hero-card hero-sub">
                <div class="hero-overlay">
                    <span class="badge badge-cyan">HARDWARE</span>
                    <h2>Comparativo: novas GPUs intermediárias entregam salto real em Ray Tracing?</h2>
                    <div class="meta">
                        <time>Há 45 min</time>
                    </div>
                </div>
            </article>

            <article class="hero-card hero-sub sub-alt">
                <div class="hero-overlay">
                    <span class="badge badge-cyan">E-SPORTS</span>
                    <h2>Final do campeonato internacional bate recorde de audiência simultânea</h2>
                    <div class="meta">
                        <time>Há 2 horas</time>
                    </div>
                </div>
            </article>
        </div>
    </section>

    <!-- Últimas Notícias -->
    <section id="noticias" class="section">
        <div class="section-header">
            <h2>Últimas Notícias</h2>
            <a href="posts.php" class="see-all">Ver todas →</a>
        </div>

        <div class="news-grid">
            <article class="news-card">
                <img class="card-thumb thumb-1" src="https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1145360/header.jpg" alt="Capa de Hades">
                <div class="card-body">
                    <div class="card-top">
                        <span class="badge badge-cyan">PC &amp; CONSOLES</span>
                        <time class="card-time">14:30</time>
                    </div>
                    <h3>Atualização gratuita adiciona modo cooperativo e novos chefes ao sucesso indie</h3>
                    <p>O patch já está disponível para download e traz melhorias de desempenho no Steam Deck.</p>
                </div>
            </article>

            <article class="news-card">
                <img class="card-thumb thumb-2" src="https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1091500/header.jpg" alt="Capa de Cyberpunk 2077">
                <div class="card-body">
                    <div class="card-top">
                        <span class="badge badge-cyan">INDÚSTRIA</span>
                        <time class="card-time">13:15</time>
                    </div>
                    <h3>Evento de verão confirma mais de 40 anúncios inéditos e demos jogáveis</h3>
                    <p>Transmissão terá cobertura completa em tempo real aqui no FrameZero.</p>
                </div>
            </article>

            <article class="news-card">
                <img class="card-thumb thumb-3" src="https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1245620/header.jpg" alt="Capa de Elden Ring">
                <div class="card-body">
                    <div class="card-top">
                        <span class="badge badge-cyan">GUIAS</span>
                        <time class="card-time">11:50</time>
                    </div>
                    <h3>Melhores configurações gráficas para ganhar FPS sem perder qualidade visual</h3>
                    <p>Testamos cada opção do menu para equilibrar nitidez e fluidez em placas de entrada.</p>
                </div>
            </article>
        </div>
    </section>

    <!-- Reviews Recentes -->
    <section id="reviews" class="section">
        <div class="section-header">
            <h2>Reviews Recentes</h2>
            <a href="posts.php" class="see-all">Todas as análises →</a>
        </div>

        <div class="reviews-grid">
            <article class="review-card">
                <div class="review-score">9.5</div>
                <div class="review-info">
                    <span class="review-platform">PC • PS5 • XBOX</span>
                    <h3>Chrono Eclipse</h3>
                    <p>Combate impecável e direção de arte memorável do início ao fim.</p>
                </div>
            </article>

            <article class="review-card">
                <div class="review-score">8.8</div>
                <div class="review-info">
                    <span class="review-platform">PC • SWITCH</span>
                    <h3>Neon Drift Zero</h3>
                    <p>Velocidade pura com trilha sonora viciante, peca apenas na campanha curta.</p>
                </div>
            </article>

            <article class="review-card">
                <div class="review-score">9.0</div>
                <div class="review-info">
                    <span class="review-platform">PC</span>
                    <h3>Starbound Protocol</h3>
                    <p>Estratégia profunda que recompensa criatividade e planejamento.</p>
                </div>
            </article>
        </div>
    </section>
</main>

<?php
echo $rodape;
?>