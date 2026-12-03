<?php
// ==========================================
// Rian - Parte 4: Tela de cadastro de usuário
// ==========================================
require_once __DIR__ . '/../src/config/config.php';

// quem já está logado não precisa criar conta
if (isset($_SESSION['usuario_id'])) {
    redirecionar('index.php');
}

$antigo = pegarAntigo();

$titulo = 'Criar conta';
$pagina = 'cadastro';
require __DIR__ . '/topo.php';
?>

<div class="caixa-form">
    <h1>Criar conta</h1>
    <p class="texto-suave">Com uma conta você cadastra quadras, cria jogos e confirma presença.</p>

    <form class="formulario" action="<?= url('acao.php?r=cadastro') ?>" method="post">
        <div class="campo">
            <label for="nome">Nome completo</label>
            <input type="text" id="nome" name="nome" value="<?= e($antigo['nome'] ?? '') ?>" required>
        </div>

        <div class="campo">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= e($antigo['email'] ?? '') ?>" required>
        </div>

        <div class="campo">
            <label for="telefone">Telefone (opcional)</label>
            <input type="text" id="telefone" name="telefone" placeholder="(11) 99999-9999" value="<?= e($antigo['telefone'] ?? '') ?>">
        </div>

        <div class="campo">
            <label for="bairro_preferido">Bairro preferido (opcional)</label>
            <input type="text" id="bairro_preferido" name="bairro_preferido" value="<?= e($antigo['bairro_preferido'] ?? '') ?>">
        </div>

        <div class="campo">
            <label for="esporte_favorito">Esporte favorito (opcional)</label>
            <select id="esporte_favorito" name="esporte_favorito">
                <option value="">Escolha...</option>
                <?php foreach (listaEsportes() as $esporte): ?>
                    <option value="<?= e($esporte) ?>"<?= ($antigo['esporte_favorito'] ?? '') === $esporte ? ' selected' : '' ?>><?= e($esporte) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="campo">
            <label for="senha">Senha (mínimo 6 caracteres)</label>
            <input type="password" id="senha" name="senha" required>
        </div>

        <div class="campo">
            <label for="confirmar_senha">Confirmar senha</label>
            <input type="password" id="confirmar_senha" name="confirmar_senha" required>
        </div>

        <button class="btn btn-largo" type="submit">Criar conta</button>
    </form>

    <p class="texto-suave centro">Já tem conta? <a href="<?= url('login.php') ?>">Entrar</a></p>
</div>

<?php require __DIR__ . '/rodape.php'; ?>
