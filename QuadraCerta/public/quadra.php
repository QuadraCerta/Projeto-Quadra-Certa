<?php
// ==========================================
// Gabriel - Partes 7, 8 e 9: Página da quadra
// Parte 7: detalhes da quadra.
// Parte 8: botões de editar e excluir (só para o dono).
// Parte 9: agenda de horários e jogos da quadra.
// ==========================================
require_once __DIR__ . '/../src/config/config.php';
require_once __DIR__ . '/../src/controllers/quadra.php';

$id = (int) pegarGet('id');
$quadra = buscarQuadraPorId($id);

if (!$quadra) {
    mensagem('erro', 'Quadra não encontrada.');
    redirecionar('index.php');
}

$visual = visualEsporte($quadra['esporte']);
$foto = urlFoto($quadra['foto_url']);
$linkMapa = 'https://www.google.com/maps/search/?api=1&query='
    . urlencode($quadra['endereco'] . ', ' . $quadra['bairro'] . ', ' . $quadra['cidade']);

// ===== Parte 8 (Gabriel): quem é o dono da quadra =====
$ehDono = ehDonoDaQuadra($quadra);
// ===== Fim da Parte 8 =====

$titulo = $quadra['nome'];
$pagina = 'quadra';
require __DIR__ . '/topo.php';
?>

<div class="pagina-detalhe">

    <!-- coluna da esquerda: detalhes da quadra (Parte 7) -->
    <section>
        <div class="hero <?= e($visual['classe']) ?>">
            <?php if ($foto !== ''): ?>
                <img src="<?= e($foto) ?>" alt="Foto de <?= e($quadra['nome']) ?>">
            <?php else: ?>
                <span class="hero-emoji"><?= $visual['emoji'] ?></span>
            <?php endif; ?>
        </div>

        <h1 class="titulo-detalhe"><?= e($quadra['nome']) ?></h1>

        <div class="chips-info">
            <span class="chip-info"><?= $visual['emoji'] ?> <?= e($quadra['esporte']) ?></span>
            <span class="chip-info">🎟️ <?= e($quadra['tipo_acesso']) ?></span>
            <span class="chip-info">🕒 <?= e(formatarHora($quadra['horario_abertura'])) ?> às <?= e(formatarHora($quadra['horario_fechamento'])) ?></span>
        </div>

        <!-- ===== Parte 8 (Gabriel): botões de editar e excluir ===== -->
        <?php if ($ehDono): ?>
            <div class="acoes-dono">
                <a class="btn btn-claro" href="<?= url('quadra_editar.php?id=' . $quadra['id']) ?>">✏️ Editar quadra</a>
                <form action="<?= url('acao.php?r=quadras') ?>" method="post"
                      data-confirmar="Excluir esta quadra? Isso apaga também os horários e jogos dela.">
                    <input type="hidden" name="acao" value="excluir">
                    <input type="hidden" name="id" value="<?= (int) $quadra['id'] ?>">
                    <button class="btn btn-perigo" type="submit">🗑️ Excluir</button>
                </form>
            </div>
        <?php endif; ?>
        <!-- ===== Fim da Parte 8 ===== -->

        <div class="caixa-descricao">
            <p><strong>📍 <?= e($quadra['endereco']) ?></strong></p>
            <p class="texto-suave"><?= e($quadra['bairro']) ?> · <?= e($quadra['cidade']) ?>
                · <a href="<?= e($linkMapa) ?>" target="_blank" rel="noopener">Ver no mapa</a></p>
            <?php if (!empty($quadra['descricao'])): ?>
                <p><?= nl2br(e($quadra['descricao'])) ?></p>
            <?php endif; ?>
        </div>
    </section>

</div>

<?php require __DIR__ . '/rodape.php'; ?>
