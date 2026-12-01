<?php
include 'config.php';
criarTopo('Cadastro');
?>

<main class="container page-content auth-layout">
    <section class="auth-aside">
        <span class="eyebrow">FAÇA PARTE DA COMUNIDADE</span>
        <h1>Seu próximo<br>checkpoint é<br>o <span class="highlight">FrameZero.</span></h1>
        <p>Crie sua conta e fique por dentro de tudo que acontece no mundo dos games.</p>
        <div class="auth-aside-mark" aria-hidden="true">FZ<span>_</span></div>
    </section>

    <section class="form-panel">
        <div class="form-heading">
            <span class="eyebrow">É RÁPIDO E GRATUITO</span>
            <h2>Criar uma conta</h2>
            <p>Informe seus dados para começar.</p>
        </div>
        <form class="site-form" action="#" method="post">
            <label for="nome">Nome</label>
            <input id="nome" name="nome" type="text" placeholder="Como podemos te chamar?" autocomplete="name" required>

            <label for="cadastro-email">E-mail</label>
            <input id="cadastro-email" name="email" type="email" placeholder="voce@exemplo.com" autocomplete="email" required>

            <label for="cadastro-senha">Senha</label>
            <input id="cadastro-senha" name="senha" type="password" placeholder="Mínimo de 8 caracteres" autocomplete="new-password" minlength="8" required>

            <label for="confirmar-senha">Confirmar senha</label>
            <input id="confirmar-senha" name="confirmar_senha" type="password" placeholder="Digite sua senha novamente" autocomplete="new-password" minlength="8" required>

            <label class="checkbox-row"><input type="checkbox" name="termos" required> <span>Concordo com os termos de uso e a política de privacidade.</span></label>
            <button class="button button-primary button-full" type="submit">Criar minha conta <ion-icon name="arrow-forward-outline"></ion-icon></button>
        </form>
        <p class="form-switch">Já tem uma conta? <a class="text-link" href="login.php">Acessar</a></p>
        <p class="demo-note">Interface demonstrativa: o cadastro ainda não está conectado.</p>
    </section>
</main>

<?php echo $rodape; ?>
