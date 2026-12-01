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

    <form class="filter-bar" action="#" method="get">
        <label class="search-field">
            <span class="visually-hidden">Buscar notícias</span>
            <ion-icon name="search-outline"></ion-icon>
            <input type="search" name="busca" placeholder="Buscar notícias...">
        </label>
        <label class="select-field">
            <span class="visually-hidden">Filtrar por categoria</span>
            <select name="categoria">
                <option value="">Todas as categorias</option>
                <option>PC &amp; Consoles</option>
                <option>Hardware</option>
                <option>E-sports</option>
                <option>Indústria</option>
                <option>Guias</option>
            </select>
        </label>
        <button class="button button-secondary" type="submit">Buscar</button>
    </form>

    <section class="news-grid listing-grid" aria-label="Lista de notícias">
        <article class="news-card">
            <div class="card-thumb thumb-1"></div>
            <div class="card-body">
                <div class="card-top"><span class="badge badge-cyan">PC &amp; CONSOLES</span><time class="card-time">14:30</time></div>
                <h2>Atualização gratuita adiciona modo cooperativo e novos chefes ao sucesso indie</h2>
                <p>O patch já está disponível para download e traz melhorias de desempenho no Steam Deck.</p>
                <div class="article-byline">Por Redação FrameZero <span>•</span> 24 nov, 2026</div>
            </div>
        </article>
        <article class="news-card">
            <div class="card-thumb thumb-2"></div>
            <div class="card-body">
                <div class="card-top"><span class="badge badge-cyan">INDÚSTRIA</span><time class="card-time">13:15</time></div>
                <h2>Evento de verão confirma mais de 40 anúncios inéditos e demos jogáveis</h2>
                <p>Transmissão terá cobertura completa em tempo real aqui no FrameZero.</p>
                <div class="article-byline">Por Marina Costa <span>•</span> 24 nov, 2026</div>
            </div>
        </article>
        <article class="news-card">
            <div class="card-thumb thumb-3"></div>
            <div class="card-body">
                <div class="card-top"><span class="badge badge-cyan">GUIAS</span><time class="card-time">11:50</time></div>
                <h2>Melhores configurações gráficas para ganhar FPS sem perder qualidade visual</h2>
                <p>Testamos cada opção do menu para equilibrar nitidez e fluidez em placas de entrada.</p>
                <div class="article-byline">Por Lucas Martins <span>•</span> 24 nov, 2026</div>
            </div>
        </article>
        <article class="news-card">
            <div class="card-thumb thumb-2"></div>
            <div class="card-body">
                <div class="card-top"><span class="badge badge-cyan">HARDWARE</span><time class="card-time">10:20</time></div>
                <h2>Nova geração de placas promete mais desempenho em jogos com ray tracing</h2>
                <p>Fabricantes apresentam recursos e modelos que chegam ao mercado ainda este ano.</p>
                <div class="article-byline">Por Redação FrameZero <span>•</span> 24 nov, 2026</div>
            </div>
        </article>
        <article class="news-card">
            <div class="card-thumb thumb-3"></div>
            <div class="card-body">
                <div class="card-top"><span class="badge badge-cyan">E-SPORTS</span><time class="card-time">09:45</time></div>
                <h2>Final internacional reúne as principais equipes da temporada</h2>
                <p>Competição terá transmissão ao vivo e premiação recorde para os finalistas.</p>
                <div class="article-byline">Por Marina Costa <span>•</span> 23 nov, 2026</div>
            </div>
        </article>
        <article class="news-card">
            <div class="card-thumb thumb-1"></div>
            <div class="card-body">
                <div class="card-top"><span class="badge badge-cyan">PC &amp; CONSOLES</span><time class="card-time">Ontem</time></div>
                <h2>Estúdio independente revela seu próximo RPG de ficção científica</h2>
                <p>O primeiro trailer apresenta um novo universo e escolhas que afetam a história.</p>
                <div class="article-byline">Por Lucas Martins <span>•</span> 23 nov, 2026</div>
            </div>
        </article>
    </section>

    <nav class="pagination" aria-label="Paginação">
        <a class="pagination-link is-current" href="#" aria-current="page">1</a>
        <a class="pagination-link" href="#">2</a>
        <a class="pagination-link" href="#">3</a>
        <a class="pagination-link" href="#" aria-label="Próxima página"><ion-icon name="arrow-forward-outline"></ion-icon></a>
    </nav>
</main>

<?php echo $rodape; ?>
