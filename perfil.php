<?php
include 'config.php';
if($_SESSION['logado'] == 0){
    definirMensagem('erro', 'Você precisa estar logado para acessar o perfil');
    header("Location: login.php");
    exit();
}
criarTopo('Perfil');
?>

<main class="container page-content profile-layout">
    <section class="page-heading">
        <div>
            <span class="eyebrow">SUA CONTA / PERFIL</span>
            <h1>Meu perfil</h1>
            <p>Gerencie suas informações e preferências.</p>
        </div>
        <span class="profile-status"><span class="status-dot"></span> MEMBRO FRAMEZERO</span>
    </section>

    <div class="profile-grid">
        <aside class="profile-card">
            <div class="profile-avatar" aria-hidden="true">G</div>
            <p class="profile-email"><?php echo $_SESSION['email']; ?></p>
            <span class="profile-since">Membro desde novembro de 2026</span>
            <div class="profile-divider"></div>
            <a class="profile-menu-item is-selected" href="#dados"><ion-icon name="person-outline"></ion-icon> Dados pessoais</a>
            <a class="profile-menu-item" href="#preferencias"><ion-icon name="options-outline"></ion-icon> Preferências</a>
        </aside>

        <section class="form-panel profile-form-panel" id="dados">
            <div class="form-heading">
                <span class="eyebrow">INFORMAÇÕES DA CONTA</span>
                <h2>Dados pessoais</h2>
                <p>Atualize as informações associadas ao seu perfil.</p>
            </div>
            <form class="site-form" action="atualizarPerfil.php" method="post">
                <label for="perfil-email">E-mail</label>
                <input id="perfil-email" name="email" type="email" value="<?php echo $_SESSION['email']; ?>" autocomplete="email">

                <div class="form-heading preferences-heading" id="preferencias">
                    <h2>Preferências</h2>
                    <p>Escolha os assuntos sobre os quais gostaria de acompanhar novidades.</p>
                </div>
                <div class="preference-options">
                    <label class="checkbox-row"><input type="checkbox" name="preferencias[]" value="pc" checked> <span>PC &amp; Consoles</span></label>
                    <label class="checkbox-row"><input type="checkbox" name="preferencias[]" value="hardware"> <span>Hardware</span></label>
                    <label class="checkbox-row"><input type="checkbox" name="preferencias[]" value="esports"> <span>E-sports</span></label>
                </div>
                
                <div class="editor-actions">
                    <button class="button button-primary" type="submit">Salvar alterações <ion-icon name="checkmark-outline"></ion-icon></button>
                </div>
                <p class="demo-note">Interface demonstrativa: as alterações não são salvas.</p>
            </form>
            <form class="site-form" action="deletarUsuario.php" method="post" onsubmit="return confirm('Excluir sua conta e suas notícias?')">
                <button class="button button-secondary" type="submit">Excluir minha conta <ion-icon name="trash-outline"></ion-icon></button>
            </form>
        </section>
    </div>
</main>

<?php echo $rodape; ?>
