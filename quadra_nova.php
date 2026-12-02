<?php
// ==========================================
// Gabriel - Parte 7: Tela de cadastrar quadra
// ==========================================
require_once __DIR__ . '/../src/config/config.php';
require_once __DIR__ . '/../src/middlewares/auth.php';  // Parte 6 (Rian)
exigirLogin();                                           // Parte 6 (Rian)

$antigo = pegarAntigo();

$titulo = 'Cadastrar quadra';
$pagina = 'quadra_nova';
require __DIR__ . '/topo.php';
?>

<div class="caixa-form caixa-larga">
    <h1>Cadastrar quadra</h1>
    <p class="texto-suave">Conhece uma quadra que ainda não está no site? Cadastre para a galera encontrar.</p>

    <form class="formulario" action="<?= url('acao.php?r=quadras') ?>" method="post" enctype="multipart/form-data">
        <input type="hidden" name="acao" value="cadastrar">

        <div class="campo">
            <label for="nome">Nome da quadra</label>
            <input type="text" id="nome" name="nome" value="<?= e($antigo['nome'] ?? '') ?>" required>
        </div>

        <div class="campo">
            <label for="esporte">Esporte</label>
            <input type="text" id="esporte" name="esporte" list="lista-esportes" value="<?= e($antigo['esporte'] ?? '') ?>" required>
            <datalist id="lista-esportes">
                <?php foreach (listaEsportes() as $esporte): ?>
                    <option value="<?= e($esporte) ?>">
                <?php endforeach; ?>
            </datalist>
        </div>

        <div class="campo">
            <label for="endereco">Endereço</label>
            <input type="text" id="endereco" name="endereco" value="<?= e($antigo['endereco'] ?? '') ?>" required>
        </div>

        <div class="campo-duplo">
            <div class="campo">
                <label for="bairro">Bairro</label>
                <input type="text" id="bairro" name="bairro" value="<?= e($antigo['bairro'] ?? '') ?>" required>
            </div>
            <div class="campo">
                <label for="cidade">Cidade</label>
                <input type="text" id="cidade" name="cidade" value="<?= e($antigo['cidade'] ?? 'São Paulo') ?>" required>
            </div>
        </div>

        <div class="campo">
            <label for="tipo_acesso">Tipo de acesso</label>
            <select id="tipo_acesso" name="tipo_acesso">
                <?php foreach (listaAcessos() as $acesso): ?>
                    <option value="<?= e($acesso) ?>"<?= ($antigo['tipo_acesso'] ?? '') === $acesso ? ' selected' : '' ?>><?= e($acesso) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="campo-duplo">
            <div class="campo">
                <label for="horario_abertura">Abre às</label>
                <input type="time" id="horario_abertura" name="horario_abertura" value="<?= e($antigo['horario_abertura'] ?? '06:00') ?>" required>
            </div>
            <div class="campo">
                <label for="horario_fechamento">Fecha às</label>
                <input type="time" id="horario_fechamento" name="horario_fechamento" value="<?= e($antigo['horario_fechamento'] ?? '22:00') ?>" required>
            </div>
        </div>

        <div class="campo">
            <label for="descricao">Descrição (opcional)</label>
            <textarea id="descricao" name="descricao" rows="4"><?= e($antigo['descricao'] ?? '') ?></textarea>
        </div>

        <div class="campo">
            <label for="foto">Foto (opcional, JPG/PNG/WEBP até 2 MB)</label>
            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
        </div>

        <button class="btn btn-largo" type="submit">Cadastrar quadra</button>
    </form>
</div>

<?php require __DIR__ . '/rodape.php'; ?>
