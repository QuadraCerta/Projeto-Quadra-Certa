<?php
// ==========================================
// Gabriel - Parte 8: Tela de editar quadra
// Só o dono da quadra consegue abrir esta página.
// ==========================================
require_once __DIR__ . '/../src/config/config.php';
require_once __DIR__ . '/../src/middlewares/auth.php';  // Parte 6 (Rian)
exigirLogin();                                           // Parte 6 (Rian)
require_once __DIR__ . '/../src/controllers/quadra.php';

$id = (int) pegarGet('id');
$quadra = buscarQuadraPorId($id);

if (!$quadra) {
    mensagem('erro', 'Quadra não encontrada.');
    redirecionar('index.php');
}

if (!ehDonoDaQuadra($quadra)) {
    mensagem('erro', 'Só quem cadastrou a quadra pode editar.');
    redirecionar('quadra.php?id=' . $id);
}

$antigo = pegarAntigo();
$fotoAtual = urlFoto($quadra['foto_url']);

// valor de cada campo: o que a pessoa digitou (se deu erro) ou o que está no banco
function valorCampo($antigo, $quadra, $campo) {
    return $antigo[$campo] ?? $quadra[$campo];
}

$titulo = 'Editar quadra';
$pagina = 'quadra_nova';
require __DIR__ . '/topo.php';
?>

<div class="caixa-form caixa-larga">
    <h1>Editar quadra</h1>

    <form class="formulario" action="<?= url('acao.php?r=quadras') ?>" method="post" enctype="multipart/form-data">
        <input type="hidden" name="acao" value="editar">
        <input type="hidden" name="id" value="<?= (int) $quadra['id'] ?>">

        <div class="campo">
            <label for="nome">Nome da quadra</label>
            <input type="text" id="nome" name="nome" value="<?= e(valorCampo($antigo, $quadra, 'nome')) ?>" required>
        </div>

        <div class="campo">
            <label for="esporte">Esporte</label>
            <input type="text" id="esporte" name="esporte" list="lista-esportes" value="<?= e(valorCampo($antigo, $quadra, 'esporte')) ?>" required>
            <datalist id="lista-esportes">
                <?php foreach (listaEsportes() as $esporte): ?>
                    <option value="<?= e($esporte) ?>">
                <?php endforeach; ?>
            </datalist>
        </div>

        <div class="campo">
            <label for="endereco">Endereço</label>
            <input type="text" id="endereco" name="endereco" value="<?= e(valorCampo($antigo, $quadra, 'endereco')) ?>" required>
        </div>

        <div class="campo-duplo">
            <div class="campo">
                <label for="bairro">Bairro</label>
                <input type="text" id="bairro" name="bairro" value="<?= e(valorCampo($antigo, $quadra, 'bairro')) ?>" required>
            </div>
            <div class="campo">
                <label for="cidade">Cidade</label>
                <input type="text" id="cidade" name="cidade" value="<?= e(valorCampo($antigo, $quadra, 'cidade')) ?>" required>
            </div>
        </div>

        <div class="campo">
            <label for="tipo_acesso">Tipo de acesso</label>
            <?php $acessoAtual = valorCampo($antigo, $quadra, 'tipo_acesso'); ?>
            <select id="tipo_acesso" name="tipo_acesso">
                <?php foreach (listaAcessos() as $acesso): ?>
                    <option value="<?= e($acesso) ?>"<?= $acessoAtual === $acesso ? ' selected' : '' ?>><?= e($acesso) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="campo-duplo">
            <div class="campo">
                <label for="horario_abertura">Abre às</label>
                <input type="time" id="horario_abertura" name="horario_abertura" value="<?= e(formatarHora(valorCampo($antigo, $quadra, 'horario_abertura'))) ?>" required>
            </div>
            <div class="campo">
                <label for="horario_fechamento">Fecha às</label>
                <input type="time" id="horario_fechamento" name="horario_fechamento" value="<?= e(formatarHora(valorCampo($antigo, $quadra, 'horario_fechamento'))) ?>" required>
            </div>
        </div>

        <div class="campo">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" rows="4"><?= e(valorCampo($antigo, $quadra, 'descricao')) ?></textarea>
        </div>

        <div class="campo">
            <label for="foto">Trocar foto (opcional)</label>
            <?php if ($fotoAtual !== ''): ?>
                <img class="foto-atual" src="<?= e($fotoAtual) ?>" alt="Foto atual da quadra">
            <?php endif; ?>
            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
        </div>

        <button class="btn btn-largo" type="submit">Salvar alterações</button>
        <a class="btn btn-claro btn-largo" href="<?= url('quadra.php?id=' . $quadra['id']) ?>">Cancelar</a>
    </form>
</div>

<?php require __DIR__ . '/rodape.php'; ?>
