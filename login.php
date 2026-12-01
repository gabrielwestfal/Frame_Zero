<?php
include 'config.php';
criarTopo('Acessar');
?>

<main class="container page-content auth-layout">
    <section class="auth-aside">
        <span class="eyebrow">SUA CENTRAL GAMER</span>
        <h1>Entre para continuar<br>no <span class="highlight">FrameZero.</span></h1>
        <p>Acompanhe as notícias, descubra análises e faça parte da nossa comunidade.</p>
        <div class="auth-aside-mark" aria-hidden="true">FZ<span>_</span></div>
    </section>

    <section class="form-panel">
        <div class="form-heading">
            <span class="eyebrow">BEM-VINDO DE VOLTA</span>
            <h2>Acessar sua conta</h2>
            <p>Preencha seus dados para entrar.</p>
        </div>
        <form class="site-form" action="loginBack.php" method="post">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" placeholder="voce@exemplo.com" autocomplete="email" required>

            <div class="label-row">
                <label for="senha">Senha</label>
                <a class="text-link" href="#">Esqueceu a senha?</a>
            </div>
            <input id="senha" name="senha" type="password" placeholder="Sua senha" autocomplete="current-password" required>

            <label class="checkbox-row"><input type="checkbox" name="lembrar"> <span>Manter conectado</span></label>
            <button class="button button-primary button-full" type="submit">Entrar na conta <ion-icon name="arrow-forward-outline"></ion-icon></button>
        </form>
        <p class="form-switch">Ainda não tem uma conta? <a class="text-link" href="cadastro.php">Cadastre-se</a></p>
        <p class="demo-note">Interface demonstrativa: o acesso à conta ainda não está conectado.</p>
    </section>
</main>

<?php echo $rodape; ?>
