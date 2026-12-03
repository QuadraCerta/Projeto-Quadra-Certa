<?php
// ==========================================
// Luan - Partes 10 e 11: Página do jogo
// Parte 10: detalhes do jogo, quem vai e cancelar jogo (criador).
// Parte 11: botões de confirmar / cancelar presença.
// ==========================================
require_once __DIR__ . '/../src/config/config.php';
require_once __DIR__ . '/../src/controllers/jogo.php';
// ===== Parte 11 (Luan): funções de presença =====
require_once __DIR__ . '/../src/controllers/presenca.php';
// ===== Fim da Parte 11 =====

$id = (int) pegarGet('id');
$jogo = buscarJogo($id);

if (!$jogo) {
    mensagem('erro', 'Jogo não encontrado.');
    redirecionar('jogos.php');
}

$visual = visualEsporte($jogo['esporte']);
$participantes = listarParticipantes($id);
$jaPassou = strtotime($jogo['data_jogo'] . ' ' . $jogo['hora_fim']) < time();
$ehCriador = isset($_SESSION['usuario_id']) && $_SESSION['usuario_id'] == $jogo['criador_id'];
$lotado = $jogo['confirmados'] >= $jogo['vagas_totais'];

// ===== Parte 11 (Luan): situação do usuário neste jogo =====
$minhaPresenca = isset($_SESSION['usuario_id']) ? buscarPresenca($id, $_SESSION['usuario_id']) : false;
$minhaSituacao = $minhaPresenca ? $minhaPresenca['status'] : '';
$aceitaConfirmacao = !$jaPassou && in_array($jogo['status'], ['Aberto', 'Lotado']);
// ===== Fim da Parte 11 =====

$titulo = $jogo['titulo'];
$pagina = 'jogos';
require __DIR__ . '/topo.php';
?>

<div class="pagina-detalhe">

    <!-- coluna da esquerda: detalhes do jogo (Parte 10) -->
    <section>
        <div class="hero <?= e($visual['classe']) ?>">
            <span class="hero-emoji"><?= $visual['emoji'] ?></span>
        </div>

        <h1 class="titulo-detalhe"><?= e($jogo['titulo']) ?></h1>

        <div class="chips-info">
            <span class="chip-info"><?= $visual['emoji'] ?> <?= e($jogo['esporte']) ?></span>
            <span class="chip-info">🎚️ <?= e($jogo['nivel']) ?></span>
            <?php
            $classeStatus = 'status-verde';
            if ($jogo['status'] === 'Lotado') {
                $classeStatus = 'status-amarelo';
            } elseif ($jogo['status'] === 'Cancelado' || $jogo['status'] === 'Encerrado') {
                $classeStatus = 'status-vermelho';
            }
            ?>
            <span class="status <?= $classeStatus ?>"><?= e($jogo['status']) ?></span>
            <?php if ($jaPassou && $jogo['status'] !== 'Cancelado'): ?>
                <span class="status status-vermelho">Já aconteceu</span>
            <?php endif; ?>
        </div>

        <div class="caixa-descricao">
            <p><strong>🗓️ <?= e(diaDaSemana($jogo['data_jogo'])) ?>, <?= e(formatarData($jogo['data_jogo'])) ?></strong>
                · <?= e(formatarHora($jogo['hora_inicio'])) ?> às <?= e(formatarHora($jogo['hora_fim'])) ?></p>
            <p>📍 <a href="<?= url('quadra.php?id=' . $jogo['quadra_id']) ?>"><?= e($jogo['quadra_nome']) ?></a>
                <span class="texto-suave">· <?= e($jogo['endereco']) ?> - <?= e($jogo['bairro']) ?>, <?= e($jogo['cidade']) ?></span></p>
            <p>👤 Organizado por <strong><?= e($jogo['criador_nome']) ?></strong></p>
            <?php if (!empty($jogo['descricao'])): ?>
                <p><?= nl2br(e($jogo['descricao'])) ?></p>
            <?php endif; ?>
        </div>

        <?php if ($ehCriador && $jogo['status'] !== 'Cancelado' && !$jaPassou): ?>
            <form class="acoes-dono" action="<?= url('acao.php?r=jogos') ?>" method="post"
                  data-confirmar="Cancelar este jogo? Todo mundo que confirmou vai ver que ele foi cancelado.">
                <input type="hidden" name="acao" value="cancelar">
                <input type="hidden" name="jogo_id" value="<?= (int) $jogo['id'] ?>">
                <button class="btn btn-perigo" type="submit">Cancelar jogo</button>
            </form>
        <?php endif; ?>
    </section>

    <aside class="coluna-lateral">

        <!-- ===== Parte 11 (Luan): confirmação de presença ===== -->
        <section class="painel">
            <h2>Sua presença</h2>

            <?php if (!$aceitaConfirmacao): ?>
                <p class="texto-suave">Esse jogo não está mais recebendo confirmações.</p>

            <?php elseif (!isset($_SESSION['usuario_id'])): ?>
                <p class="texto-suave">Entre na sua conta para confirmar presença.</p>
                <a class="btn btn-largo" href="<?= url('login.php') ?>">Entrar</a>

            <?php elseif ($minhaSituacao === 'Confirmado'): ?>
                <p>✅ Você está <strong>confirmado</strong> nesse jogo.</p>
                <form action="<?= url('acao.php?r=presencas') ?>" method="post" data-confirmar="Cancelar sua presença nesse jogo?">
                    <input type="hidden" name="acao" value="cancelar">
                    <input type="hidden" name="jogo_id" value="<?= (int) $jogo['id'] ?>">
                    <button class="btn btn-claro btn-largo" type="submit">Cancelar minha presença</button>
                </form>

            <?php elseif ($minhaSituacao === 'Lista de Espera'): ?>
                <p>⏳ Você está na <strong>lista de espera</strong>. Se alguém desistir, você entra.</p>
                <form action="<?= url('acao.php?r=presencas') ?>" method="post" data-confirmar="Sair da lista de espera?">
                    <input type="hidden" name="acao" value="cancelar">
                    <input type="hidden" name="jogo_id" value="<?= (int) $jogo['id'] ?>">
                    <button class="btn btn-claro btn-largo" type="submit">Sair da lista de espera</button>
                </form>

            <?php else: ?>
                <form action="<?= url('acao.php?r=presencas') ?>" method="post">
                    <input type="hidden" name="acao" value="confirmar">
                    <input type="hidden" name="jogo_id" value="<?= (int) $jogo['id'] ?>">
                    <button class="btn btn-largo" type="submit">
                        <?= $lotado ? 'Entrar na lista de espera' : 'Confirmar presença' ?>
                    </button>
                </form>
            <?php endif; ?>
        </section>
        <!-- ===== Fim da Parte 11 ===== -->

        <section class="painel">
            <h2>Quem vai (<?= (int) $jogo['confirmados'] ?>/<?= (int) $jogo['vagas_totais'] ?>)</h2>

            <?php if (count($participantes) === 0): ?>
                <p class="texto-suave">Ninguém confirmou ainda.</p>
            <?php else: ?>
                <?php foreach ($participantes as $pessoa): ?>
                    <div class="pessoa">
                        <div class="avatar-pequeno"><?= e(inicial($pessoa['nome'])) ?></div>
                        <span><?= e($pessoa['nome']) ?></span>
                        <?php if ($pessoa['status'] === 'Lista de Espera'): ?>
                            <span class="status status-amarelo">Lista de espera</span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

    </aside>
</div>

<?php require __DIR__ . '/rodape.php'; ?>
