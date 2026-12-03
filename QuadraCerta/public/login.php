<?php
// ==========================================
// Rian - Parte 5: Tela de login
// ==========================================
require_once __DIR__ . '/../src/config/config.php';

if (isset($_SESSION['usuario_id'])) {
    redirecionar('index.php');
}

$antigo = pegarAntigo();

$titulo = 'Entrar';
$pagina = 'login';
require __DIR__ . '/topo.php';
?>

<div class="caixa-form">
    <h1>Entrar</h1>
    <p class="texto-suave">Use o e-mail e a senha da sua conta.</p>

    <form class="formulario" action="<?= url('acao.php?r=login') ?>" method="post">
        <input type="hidden" name="acao" value="login">

        <div class="campo">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= e($antigo['email'] ?? '') ?>" required>
        </div>

        <div class="campo">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required>
        </div>

        <button class="btn btn-largo" type="submit">Entrar</button>
    </form>

    <p class="texto-suave centro">Ainda não tem conta? <a href="<?= url('cadastro.php') ?>">Criar conta</a></p>
</div>

<?php require __DIR__ . '/rodape.php'; ?>
