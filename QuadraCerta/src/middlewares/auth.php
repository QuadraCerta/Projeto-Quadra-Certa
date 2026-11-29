<?php
// ==========================================
// Rian - Parte 6: Proteção de rotas
// Funções para barrar quem não está logado.
// Quem precisa de login chama exigirLogin() no começo do arquivo.
// ==========================================

function estaLogado() {
    return isset($_SESSION['usuario_id']);
}

// Se a pessoa não estiver logada, manda para a tela de login
function exigirLogin() {
    if (!estaLogado()) {
        mensagem('erro', 'Você precisa entrar na sua conta para acessar essa página.');
        redirecionar('login.php');
    }
}
