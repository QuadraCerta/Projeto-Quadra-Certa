<?php
// ==========================================
// Rian - Parte 6: Perfil do usuário
// Mostra os dados da pessoa (editáveis) e a atividade dela:
// jogos que vai, jogos que criou e quadras que cadastrou.
// ==========================================
require_once __DIR__ . '/../src/config/config.php';
require_once __DIR__ . '/../src/middlewares/auth.php';
require_once __DIR__ . '/../src/controllers/usuario.php';

exigirLogin();

$usuario = buscarUsuarioPorId($_SESSION['usuario_id']);

// se o usuário foi apagado do banco, desloga
if (!$usuario) {
    unset($_SESSION['usuario_id'], $_SESSION['usuario_nome']);
    redirecionar('login.php');
}

$antigo = pegarAntigo();
$meusJogos = listarJogosDoUsuario($usuario['id']);
$jogosCriados = listarJogosCriados($usuario['id']);
$minhasQuadras = listarQuadrasDoUsuario($usuario['id']);

$titulo = 'Meu perfil';
$pagina = 'perfil';
require __DIR__ . '/topo.php';
?>

<div class="perfil-topo">
    <div class="avatar-grande"><?= e(inicial($usuario['nome'])) ?></div>
    <div>
        <h1><?= e($usuario['nome']) ?></h1>
        <p class="texto-suave"><?= e($usuario['email']) ?> · conta criada em <?= e(formatarData($usuario['criado_em'])) ?></p>
    </div>
</div>

<div class="pagina-detalhe">
    <section class="painel">
        <h2>Meus dados</h2>
        <form class="formulario" action="<?= url('acao.php?r=perfil') ?>" method="post">
            <div class="campo">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" value="<?= e($antigo['nome'] ?? $usuario['nome']) ?>" required>
            </div>

            <div class="campo">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" value="<?= e($antigo['email'] ?? $usuario['email']) ?>" required>
            </div>

            <div class="campo">
                <label for="telefone">Telefone</label>
                <input type="text" id="telefone" name="telefone" value="<?= e($antigo['telefone'] ?? $usuario['telefone']) ?>">
            </div>

            <div class="campo">
                <label for="bairro_preferido">Bairro preferido</label>
                <input type="text" id="bairro_preferido" name="bairro_preferido" value="<?= e($antigo['bairro_preferido'] ?? $usuario['bairro_preferido']) ?>">
            </div>

            <div class="campo">
                <label for="esporte_favorito">Esporte favorito</label>
                <?php $esporteAtual = $antigo['esporte_favorito'] ?? $usuario['esporte_favorito']; ?>
                <select id="esporte_favorito" name="esporte_favorito">
                    <option value="">Escolha...</option>
                    <?php foreach (listaEsportes() as $esporte): ?>
                        <option value="<?= e($esporte) ?>"<?= $esporteAtual === $esporte ? ' selected' : '' ?>><?= e($esporte) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <p class="texto-suave">Para trocar a senha, preencha os dois campos abaixo. Se não quiser trocar, deixe em branco.</p>

            <div class="campo">
                <label for="nova_senha">Nova senha</label>
                <input type="password" id="nova_senha" name="nova_senha">
            </div>

            <div class="campo">
                <label for="confirmar_senha">Confirmar nova senha</label>
                <input type="password" id="confirmar_senha" name="confirmar_senha">
            </div>

            <button class="btn" type="submit">Salvar alterações</button>
        </form>
    </section>

    <aside class="coluna-lateral">
        <section class="painel">
            <h2>Jogos que eu vou</h2>
            <?php if (count($meusJogos) === 0): ?>
                <p class="texto-suave">Nenhum jogo marcado. <a href="<?= url('jogos.php') ?>">Ver jogos abertos</a></p>
            <?php else: ?>
                <?php foreach ($meusJogos as $jogo): ?>
                    <a class="item-lista" href="<?= url('jogo.php?id=' . $jogo['id']) ?>">
                        <strong><?= e($jogo['titulo']) ?></strong>
                        <span class="texto-suave"><?= e(dataCurta($jogo['data_jogo'])) ?> às <?= e(formatarHora($jogo['hora_inicio'])) ?> · <?= e($jogo['quadra_nome']) ?></span>
                        <?php if ($jogo['minha_situacao'] === 'Lista de Espera'): ?>
                            <span class="status status-amarelo">Lista de espera</span>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <section class="painel">
            <h2>Jogos que eu criei</h2>
            <?php if (count($jogosCriados) === 0): ?>
                <p class="texto-suave">Você ainda não criou jogos. <a href="<?= url('jogo_novo.php') ?>">Criar um jogo</a></p>
            <?php else: ?>
                <?php foreach ($jogosCriados as $jogo): ?>
                    <a class="item-lista" href="<?= url('jogo.php?id=' . $jogo['id']) ?>">
                        <strong><?= e($jogo['titulo']) ?></strong>
                        <span class="texto-suave"><?= e(dataCurta($jogo['data_jogo'])) ?> · <?= e($jogo['quadra_nome']) ?> · <?= e($jogo['status']) ?></span>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <section class="painel">
            <h2>Quadras que eu cadastrei</h2>
            <?php if (count($minhasQuadras) === 0): ?>
                <p class="texto-suave">Nenhuma quadra cadastrada por você. <a href="<?= url('quadra_nova.php') ?>">Cadastrar quadra</a></p>
            <?php else: ?>
                <?php foreach ($minhasQuadras as $quadra): ?>
                    <a class="item-lista" href="<?= url('quadra.php?id=' . $quadra['id']) ?>">
                        <strong><?= e($quadra['nome']) ?></strong>
                        <span class="texto-suave"><?= e($quadra['bairro']) ?> · <?= e($quadra['cidade']) ?></span>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </aside>
</div>

<?php require __DIR__ . '/rodape.php'; ?>
