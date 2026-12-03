<?php
// ==========================================
// Luan - Parte 10: Tela de criar jogo aberto
// ==========================================
require_once __DIR__ . '/../src/config/config.php';
require_once __DIR__ . '/../src/middlewares/auth.php';  // Parte 6 (Rian)
exigirLogin();                                           // Parte 6 (Rian)
require_once __DIR__ . '/../src/controllers/jogo.php';

$antigo = pegarAntigo();
$quadras = listarQuadrasParaSelect();

// quando vem de uma página de quadra (jogo_novo.php?quadra=5), já escolhe ela
$quadraEscolhida = (int) ($antigo['quadra_id'] ?? pegarGet('quadra'));
$esportePadrao = $antigo['esporte'] ?? '';

if ($esportePadrao === '' && $quadraEscolhida > 0) {
    $quadraPre = buscarQuadraPorId($quadraEscolhida);
    if ($quadraPre) {
        $esportePadrao = $quadraPre['esporte'];
    }
}

$titulo = 'Criar jogo';
$pagina = 'jogo_novo';
require __DIR__ . '/topo.php';
?>

<div class="caixa-form caixa-larga">
    <h1>Criar jogo aberto</h1>
    <p class="texto-suave">Divulgue a partida e deixe a galera confirmar presença.</p>

    <form class="formulario" action="<?= url('acao.php?r=jogos') ?>" method="post">
        <input type="hidden" name="acao" value="criar">

        <div class="campo">
            <label for="quadra_id">Quadra</label>
            <select id="quadra_id" name="quadra_id" required>
                <option value="">Escolha a quadra...</option>
                <?php foreach ($quadras as $quadra): ?>
                    <option value="<?= (int) $quadra['id'] ?>"<?= $quadraEscolhida === (int) $quadra['id'] ? ' selected' : '' ?>>
                        <?= e($quadra['nome']) ?> - <?= e($quadra['bairro']) ?> (<?= e($quadra['cidade']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="campo">
            <label for="titulo">Título do jogo</label>
            <input type="text" id="titulo" name="titulo" maxlength="120" placeholder="Ex: Rachão 5x5 de sábado" value="<?= e($antigo['titulo'] ?? '') ?>" required>
        </div>

        <div class="campo">
            <label for="esporte">Esporte</label>
            <input type="text" id="esporte" name="esporte" list="lista-esportes" value="<?= e($esportePadrao) ?>" required>
            <datalist id="lista-esportes">
                <?php foreach (listaEsportes() as $esporte): ?>
                    <option value="<?= e($esporte) ?>">
                <?php endforeach; ?>
            </datalist>
        </div>

        <div class="campo">
            <label for="data_jogo">Data</label>
            <input type="date" id="data_jogo" name="data_jogo" min="<?= date('Y-m-d') ?>" value="<?= e($antigo['data_jogo'] ?? '') ?>" required>
        </div>

        <div class="campo-duplo">
            <div class="campo">
                <label for="hora_inicio">Começa às</label>
                <input type="time" id="hora_inicio" name="hora_inicio" value="<?= e($antigo['hora_inicio'] ?? '') ?>" required>
            </div>
            <div class="campo">
                <label for="hora_fim">Termina às</label>
                <input type="time" id="hora_fim" name="hora_fim" value="<?= e($antigo['hora_fim'] ?? '') ?>" required>
            </div>
        </div>

        <div class="campo-duplo">
            <div class="campo">
                <label for="vagas_totais">Vagas</label>
                <input type="number" id="vagas_totais" name="vagas_totais" min="2" max="100" value="<?= e($antigo['vagas_totais'] ?? '10') ?>" required>
            </div>
            <div class="campo">
                <label for="nivel">Nível</label>
                <select id="nivel" name="nivel">
                    <?php foreach (listaNiveis() as $nivel): ?>
                        <option value="<?= e($nivel) ?>"<?= ($antigo['nivel'] ?? 'Todos') === $nivel ? ' selected' : '' ?>><?= e($nivel) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="campo">
            <label for="descricao">Descrição (opcional)</label>
            <textarea id="descricao" name="descricao" rows="4" placeholder="Ex: levar camisa clara e escura"><?= e($antigo['descricao'] ?? '') ?></textarea>
        </div>

        <button class="btn btn-largo" type="submit">Criar jogo</button>
    </form>
</div>

<?php require __DIR__ . '/rodape.php'; ?>
