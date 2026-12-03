<?php
// ==========================================
// Pedro - Parte 3: Página inicial com os filtros
// Mostra as quadras em cartões (estilo YouTube), com
// "abas" de esporte e um painel de filtros.
// ==========================================
require_once __DIR__ . '/../src/config/config.php';
require_once __DIR__ . '/../src/controllers/busca.php';

$filtros = [
    'q'       => pegarGet('q'),
    'bairro'  => pegarGet('bairro'),
    'esporte' => pegarGet('esporte'),
    'dia'     => pegarGet('dia'),
    'hora'    => pegarGet('hora'),
    'acesso'  => pegarGet('acesso'),
];

$quadras = buscarQuadras($filtros);
$bairros = listarBairros();
$esportes = listarEsportesComQuadras();

// o painel de filtros já abre se tiver algum filtro escolhido
$temFiltro = $filtros['bairro'] !== '' || $filtros['dia'] !== '' || $filtros['hora'] !== '' || $filtros['acesso'] !== '';

// monta o link de uma "aba" de esporte mantendo os outros filtros
function linkAba($esporte) {
    $params = $_GET;
    if ($esporte === '') {
        unset($params['esporte']);
    } else {
        $params['esporte'] = $esporte;
    }
    $link = 'index.php';
    if (count($params) > 0) {
        $link .= '?' . http_build_query($params);
    }
    return url($link);
}

$titulo = 'Início';
$pagina = 'inicio';
require __DIR__ . '/topo.php';
?>

<div class="abas">
    <a class="aba<?= $filtros['esporte'] === '' ? ' ativo' : '' ?>" href="<?= linkAba('') ?>">Todos</a>
    <?php foreach ($esportes as $esporte): ?>
        <a class="aba<?= $filtros['esporte'] === $esporte ? ' ativo' : '' ?>" href="<?= linkAba($esporte) ?>"><?= e($esporte) ?></a>
    <?php endforeach; ?>
</div>

<details class="filtros"<?= $temFiltro ? ' open' : '' ?>>
    <summary>⚙️ Filtros</summary>
    <form method="get" action="<?= url('index.php') ?>">
        <input type="hidden" name="q" value="<?= e($filtros['q']) ?>">
        <input type="hidden" name="esporte" value="<?= e($filtros['esporte']) ?>">

        <div class="filtros-grade">
            <div class="campo">
                <label for="bairro">Bairro</label>
                <select id="bairro" name="bairro">
                    <option value="">Todos</option>
                    <?php foreach ($bairros as $bairro): ?>
                        <option value="<?= e($bairro) ?>"<?= $filtros['bairro'] === $bairro ? ' selected' : '' ?>><?= e($bairro) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo">
                <label for="dia">Dia com horário livre</label>
                <select id="dia" name="dia">
                    <option value="">Qualquer</option>
                    <?php foreach (listaDias() as $dia): ?>
                        <option value="<?= e($dia) ?>"<?= $filtros['dia'] === $dia ? ' selected' : '' ?>><?= e($dia) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo">
                <label for="hora">Aberta às</label>
                <input type="time" id="hora" name="hora" value="<?= e($filtros['hora']) ?>">
            </div>

            <div class="campo">
                <label for="acesso">Tipo de acesso</label>
                <select id="acesso" name="acesso">
                    <option value="">Todos</option>
                    <?php foreach (listaAcessos() as $acesso): ?>
                        <option value="<?= e($acesso) ?>"<?= $filtros['acesso'] === $acesso ? ' selected' : '' ?>><?= e($acesso) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="filtros-botoes">
            <button class="btn" type="submit">Aplicar filtros</button>
            <a class="btn btn-claro" href="<?= url('index.php') ?>">Limpar</a>
        </div>
    </form>
</details>

<p class="texto-suave"><?= count($quadras) ?> quadra(s) encontrada(s)</p>

<?php if (count($quadras) === 0): ?>
    <div class="vazio">
        <p class="vazio-emoji">🔎</p>
        <h2>Nenhuma quadra encontrada</h2>
        <p class="texto-suave">Tente tirar algum filtro ou cadastre a quadra que está faltando.</p>
        <a class="btn" href="<?= url('quadra_nova.php') ?>">Cadastrar quadra</a>
    </div>
<?php else: ?>
    <div class="grade">
        <?php foreach ($quadras as $quadra): ?>
            <?php
            $visual = visualEsporte($quadra['esporte']);
            $foto = urlFoto($quadra['foto_url']);
            ?>
            <a class="cartao" href="<?= url('quadra.php?id=' . $quadra['id']) ?>">
                <div class="cartao-capa <?= e($visual['classe']) ?>">
                    <?php if ($foto !== ''): ?>
                        <img src="<?= e($foto) ?>" alt="Foto de <?= e($quadra['nome']) ?>" loading="lazy">
                    <?php else: ?>
                        <span class="cartao-emoji"><?= $visual['emoji'] ?></span>
                    <?php endif; ?>
                    <span class="selo selo-acesso"><?= e($quadra['tipo_acesso']) ?></span>
                    <span class="selo selo-horas"><?= e(formatarHora($quadra['horario_abertura'])) ?> - <?= e(formatarHora($quadra['horario_fechamento'])) ?></span>
                </div>
                <div class="cartao-info">
                    <div class="cartao-avatar"><?= $visual['emoji'] ?></div>
                    <div>
                        <h3 class="cartao-titulo"><?= e($quadra['nome']) ?></h3>
                        <p class="cartao-sub"><?= e($quadra['bairro']) ?> · <?= e($quadra['cidade']) ?></p>
                        <p class="cartao-sub"><?= e($quadra['esporte']) ?></p>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/rodape.php'; ?>
