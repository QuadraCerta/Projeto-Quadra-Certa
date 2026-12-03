<?php
// ==========================================
// Pedro - Parte 1: Rodapé do site
// Fecha a página aberta no topo.php, mostra o menu de baixo
// (usado no celular) e carrega os scripts.
// ==========================================
?>
</main>

<nav class="menu-baixo">
    <a class="menu-baixo-item<?= ativo('inicio', $pagina) ?>" href="<?= url('index.php') ?>">
        <span>🏠</span><small>Início</small>
    </a>
    <a class="menu-baixo-item<?= ativo('jogos', $pagina) ?>" href="<?= url('jogos.php') ?>">
        <span>📅</span><small>Jogos</small>
    </a>
    <a class="menu-baixo-item<?= ativo('jogo_novo', $pagina) ?>" href="<?= url('jogo_novo.php') ?>">
        <span>➕</span><small>Criar</small>
    </a>
    <?php if ($logado): ?>
        <a class="menu-baixo-item<?= ativo('perfil', $pagina) ?>" href="<?= url('perfil.php') ?>">
            <span>👤</span><small>Perfil</small>
        </a>
    <?php else: ?>
        <a class="menu-baixo-item<?= ativo('login', $pagina) ?>" href="<?= url('login.php') ?>">
            <span>🔑</span><small>Entrar</small>
        </a>
    <?php endif; ?>
</nav>

<div class="fundo-menu" id="fundoMenu"></div>

<script src="<?= url('js/menu.js') ?>"></script>
<script src="<?= url('js/main.js') ?>"></script>
</body>
</html>
