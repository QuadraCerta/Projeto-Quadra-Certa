<?php
// ==========================================
// Gabriel - Partes 7, 8 e 9: Página da quadra
// Parte 7: detalhes da quadra.
// Parte 8: botões de editar e excluir (só para o dono).
// Parte 9: agenda de horários e jogos da quadra.
// ==========================================
require_once __DIR__ . '/../src/config/config.php';
require_once __DIR__ . '/../src/controllers/quadra.php';
// ===== Parte 9 (Gabriel): carregar as funções da agenda =====
require_once __DIR__ . '/../src/controllers/horario.php';
// ===== Fim da Parte 9 =====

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

// ===== Parte 9 (Gabriel): dados da agenda =====
$horarios = listarHorariosDaQuadra($id);
$jogos = listarJogosDaQuadra($id);
$coresStatus = ['Livre' => 'verde', 'Reservado' => 'amarelo', 'Manutenção' => 'vermelho'];
// ===== Fim da Parte 9 =====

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

    <!-- ===== Parte 9 (Gabriel): agenda da quadra ===== -->
    <aside class="coluna-lateral">

        <section class="painel">
            <h2>📅 Agenda de horários</h2>

            <?php if (count($horarios) === 0): ?>
                <p class="texto-suave">Ainda não há horários cadastrados nessa quadra.</p>
            <?php else: ?>
                <?php $diaAtual = ''; ?>
                <?php foreach ($horarios as $horario): ?>
                    <?php if ($horario['dia_semana'] !== $diaAtual): ?>
                        <?php $diaAtual = $horario['dia_semana']; ?>
                        <h3 class="agenda-dia"><?= e($diaAtual) ?></h3>
                    <?php endif; ?>

                    <div class="slot">
                        <div class="slot-info">
                            <strong><?= e(formatarHora($horario['hora_inicio'])) ?> - <?= e(formatarHora($horario['hora_fim'])) ?></strong>
                            <span class="status status-<?= e($coresStatus[$horario['status']] ?? 'verde') ?>"><?= e($horario['status']) ?></span>
                            <?php if (!empty($horario['observacao'])): ?>
                                <span class="texto-suave"><?= e($horario['observacao']) ?></span>
                            <?php endif; ?>
                        </div>

                        <?php if ($ehDono): ?>
                            <div class="slot-acoes">
                                <form class="form-linha" action="<?= url('acao.php?r=horarios') ?>" method="post">
                                    <input type="hidden" name="acao" value="status">
                                    <input type="hidden" name="horario_id" value="<?= (int) $horario['id'] ?>">
                                    <select name="status" aria-label="Status do horário">
                                        <?php foreach (listaStatusHorario() as $status): ?>
                                            <option value="<?= e($status) ?>"<?= $horario['status'] === $status ? ' selected' : '' ?>><?= e($status) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button class="btn btn-claro btn-pequeno" type="submit">OK</button>
                                </form>
                                <form action="<?= url('acao.php?r=horarios') ?>" method="post" data-confirmar="Remover este horário da agenda?">
                                    <input type="hidden" name="acao" value="remover">
                                    <input type="hidden" name="horario_id" value="<?= (int) $horario['id'] ?>">
                                    <button class="btn btn-perigo btn-pequeno" type="submit" aria-label="Remover horário">✕</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if ($ehDono): ?>
                <form class="formulario form-agenda" action="<?= url('acao.php?r=horarios') ?>" method="post">
                    <h3>Adicionar horário</h3>
                    <input type="hidden" name="acao" value="adicionar">
                    <input type="hidden" name="quadra_id" value="<?= (int) $quadra['id'] ?>">

                    <div class="campo">
                        <label for="dia_semana">Dia</label>
                        <select id="dia_semana" name="dia_semana">
                            <?php foreach (listaDias() as $dia): ?>
                                <option value="<?= e($dia) ?>"><?= e($dia) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="campo-duplo">
                        <div class="campo">
                            <label for="hora_inicio">Início</label>
                            <input type="time" id="hora_inicio" name="hora_inicio" required>
                        </div>
                        <div class="campo">
                            <label for="hora_fim">Fim</label>
                            <input type="time" id="hora_fim" name="hora_fim" required>
                        </div>
                    </div>

                    <div class="campo">
                        <label for="status_novo">Status</label>
                        <select id="status_novo" name="status">
                            <?php foreach (listaStatusHorario() as $status): ?>
                                <option value="<?= e($status) ?>"><?= e($status) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="campo">
                        <label for="observacao">Observação (opcional)</label>
                        <input type="text" id="observacao" name="observacao" maxlength="150" placeholder="Ex: rachão aberto 5x5">
                    </div>

                    <button class="btn" type="submit">Adicionar</button>
                </form>
            <?php endif; ?>
        </section>

        <section class="painel">
            <h2>🎯 Jogos marcados aqui</h2>

            <?php if (count($jogos) === 0): ?>
                <p class="texto-suave">Nenhum jogo marcado nessa quadra por enquanto.</p>
            <?php else: ?>
                <?php foreach ($jogos as $jogo): ?>
                    <a class="item-lista" href="<?= url('jogo.php?id=' . $jogo['id']) ?>">
                        <strong><?= e($jogo['titulo']) ?></strong>
                        <span class="texto-suave">
                            <?= e(dataCurta($jogo['data_jogo'])) ?> · <?= e(formatarHora($jogo['hora_inicio'])) ?> às <?= e(formatarHora($jogo['hora_fim'])) ?>
                            · <?= (int) $jogo['confirmados'] ?>/<?= (int) $jogo['vagas_totais'] ?> vagas
                        </span>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>

            <a class="btn btn-largo" href="<?= url('jogo_novo.php?quadra=' . $quadra['id']) ?>">Criar jogo nessa quadra</a>
        </section>

    </aside>
    <!-- ===== Fim da Parte 9 ===== -->

</div>

<?php require __DIR__ . '/rodape.php'; ?>
