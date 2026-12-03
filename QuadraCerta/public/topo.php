<?php
// ==========================================
// Pedro - Parte 1: Topo do site (cabeçalho + menu lateral)
// Toda página dá require neste arquivo antes do conteúdo.
// A página define $titulo e $pagina antes de chamar.
// O visual (cores, tamanhos) fica no css/style.css (Luan - Parte 12).
// ==========================================
$titulo = $titulo ?? 'QuadraCerta';
$pagina = $pagina ?? '';
$logado = isset($_SESSION['usuario_id']);
$nomeUsuario = $_SESSION['usuario_nome'] ?? '';
$aviso = pegarMensagem();
$buscaAtual = ($pagina === 'inicio') ? pegarGet('q') : '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> - QuadraCerta</title>
    <link rel="icon" href="<?= url('img/logo.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= url('css/style.css') ?>">
</head>
<body>

<header class="topo">
    <div class="topo-esquerda">
        <button class="botao-menu" id="botaoMenu" type="button" aria-label="Abrir menu">☰</button>
        <a class="logo" href="<?= url('index.php') ?>">
            <img src="<?= url('img/logo.svg') ?>" alt="" width="32" height="24">
            <span>QuadraCerta</span>
        </a>
    </div>

    <form class="busca" action="<?= url('index.php') ?>" method="get">
        <input type="text" name="q" placeholder="Pesquisar quadras, bairros ou esportes" value="<?= e($buscaAtual) ?>">
        <button type="submit" aria-label="Pesquisar">🔍</button>
    </form>

    <div class="topo-direita">
        <?php if ($logado): ?>
            <a class="botao-criar" href="<?= url('jogo_novo.php') ?>">➕ <span>Criar jogo</span></a>
            <a class="avatar-topo" href="<?= url('perfil.php') ?>" title="Meu perfil"><?= e(inicial($nomeUsuario)) ?></a>
        <?php else: ?>
            <a class="botao-entrar" href="<?= url('login.php') ?>">👤 <span>Entrar</span></a>
        <?php endif; ?>
    </div>
</header>

<nav class="menu-lateral" id="menuLateral">
    <a class="menu-item<?= ativo('inicio', $pagina) ?>" href="<?= url('index.php') ?>">
        <span class="menu-icone">🏠</span><span class="menu-texto">Início</span>
    </a>
    <a class="menu-item<?= ativo('jogos', $pagina) ?>" href="<?= url('jogos.php') ?>">
        <span class="menu-icone">📅</span><span class="menu-texto">Jogos abertos</span>
    </a>

    <hr class="menu-linha">

    <a class="menu-item<?= ativo('quadra_nova', $pagina) ?>" href="<?= url('quadra_nova.php') ?>">
        <span class="menu-icone">➕</span><span class="menu-texto">Cadastrar quadra</span>
    </a>
    <a class="menu-item<?= ativo('jogo_novo', $pagina) ?>" href="<?= url('jogo_novo.php') ?>">
        <span class="menu-icone">🎯</span><span class="menu-texto">Criar jogo</span>
    </a>

    <hr class="menu-linha">

    <?php if ($logado): ?>
        <a class="menu-item<?= ativo('perfil', $pagina) ?>" href="<?= url('perfil.php') ?>">
            <span class="menu-icone">👤</span><span class="menu-texto">Meu perfil</span>
        </a>
        <form action="<?= url('acao.php?r=login') ?>" method="post">
            <input type="hidden" name="acao" value="logout">
            <button class="menu-item" type="submit">
                <span class="menu-icone">🚪</span><span class="menu-texto">Sair</span>
            </button>
        </form>
    <?php else: ?>
        <a class="menu-item<?= ativo('login', $pagina) ?>" href="<?= url('login.php') ?>">
            <span class="menu-icone">🔑</span><span class="menu-texto">Entrar</span>
        </a>
        <a class="menu-item<?= ativo('cadastro', $pagina) ?>" href="<?= url('cadastro.php') ?>">
            <span class="menu-icone">✍️</span><span class="menu-texto">Criar conta</span>
        </a>
    <?php endif; ?>
</nav>

<main class="conteudo">
    <?php if ($aviso): ?>
        <div class="aviso aviso-<?= e($aviso['tipo']) ?>">
            <?php foreach ((array) $aviso['texto'] as $linha): ?>
                <p><?= e($linha) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
