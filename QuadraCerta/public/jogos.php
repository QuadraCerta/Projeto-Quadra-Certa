<?php
// ==========================================
// Luan - Parte 10: Lista de jogos abertos
// Mostra os jogos que ainda vão acontecer, com filtro
// por esporte e por data.
// ==========================================
require_once __DIR__ . '/../src/config/config.php';
require_once __DIR__ . '/../src/controllers/jogo.php';

$filtros = [
    'esporte' => pegarGet('esporte'),
    'data'    => pegarGet('data'),
];

$jogos = listarJogos($filtros);
$esportes = listarEsportesDosJogos();

// link de uma aba de esporte mantendo a data escolhida
function linkAbaJogo($esporte) {
    $params = $_GET;
    if ($esporte === '') {
        unset($params['esporte']);
    } else {
        $params['esporte'] = $esporte;
    }
    $link = 'jogos.php';
    if (count($params) > 0) {
        $link .= '?' . http_build_query($params);
    }
    return url($link);
}

$titulo = 'Jogos abertos';
$pagina = 'jogos';
require __DIR__ . '/topo.php';
?>

<div class="cabecalho-pagina">
    <h1>Jogos abertos</h1>
    <a class="btn" href="<?= url('jogo_novo.php') ?>">➕ Criar jogo</a>
</div>

<div class="abas">
    <a class="aba<?= $filtros['esporte'] === '' ? ' ativo' : '' ?>" href="<?= linkAbaJogo('') ?>">Todos</a>
    <?php foreach ($esportes as $esporte): ?>
        <a class="aba<?= $filtros['esporte'] === $esporte ? ' ativo' : '' ?>" href="<?= linkAbaJogo($esporte) ?>"><?= e($esporte) ?></a>
    <?php endforeach; ?>
</div>

<form class="filtro-data" method="get" action="<?= url('jogos.php') ?>">
    <input type="hidden" name="esporte" value="<?= e($filtros['esporte']) ?>">
    <label for="data">Data:</label>
    <input type="date" id="data" name="data" min="<?= date('Y-m-d') ?>" value="<?= e($filtros['data']) ?>">
    <button class="btn btn-claro btn-pequeno" type="submit">Filtrar</button>
    <a class="btn btn-claro btn-pequeno" href="<?= url('jogos.php') ?>">Limpar</a>
</form>

<?php if (count($jogos) === 0): ?>
    <div class="vazio">
        <p class="vazio-emoji">📭</p>
        <h2>Nenhum jogo aberto por aqui</h2>
        <p class="texto-suave">Que tal ser o primeiro a chamar a galera?</p>
        <a class="btn" href="<?= url('jogo_novo.php') ?>">Criar jogo</a>
    </div>
<?php else: ?>
    <div class="grade">
        <?php foreach ($jogos as $jogo): ?>
            <?php
            $visual = visualEsporte($jogo['esporte']);
            $percentual = min(100, round($jogo['confirmados'] / max(1, $jogo['vagas_totais']) * 100));
            ?>
            <a class="cartao" href="<?= url('jogo.php?id=' . $jogo['id']) ?>">
                <div class="cartao-capa <?= e($visual['classe']) ?>">
                    <span class="cartao-emoji"><?= $visual['emoji'] ?></span>
                    <span class="selo selo-acesso"><?= e($jogo['nivel']) ?></span>
                    <span class="selo selo-horas"><?= e(dataCurta($jogo['data_jogo'])) ?> · <?= e(formatarHora($jogo['hora_inicio'])) ?></span>
                </div>
                <div class="cartao-info">
                    <div class="cartao-avatar"><?= $visual['emoji'] ?></div>
                    <div class="cartao-texto">
                        <h3 class="cartao-titulo"><?= e($jogo['titulo']) ?></h3>
                        <p class="cartao-sub"><?= e($jogo['quadra_nome']) ?></p>
                        <p class="cartao-sub"><?= e($jogo['bairro']) ?> · <?= e($jogo['cidade']) ?></p>
                        <div class="barra"><div class="barra-cheia" style="width: <?= (int) $percentual ?>%"></div></div>
                        <p class="cartao-sub">
                            <?= (int) $jogo['confirmados'] ?>/<?= (int) $jogo['vagas_totais'] ?> confirmados
                            <?php if ($jogo['status'] === 'Lotado'): ?>
                                <span class="status status-vermelho">Lotado</span>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/rodape.php'; ?>
