<?php
// ==========================================
// Luan - Parte 10: Rota dos jogos
// Recebe os formulários de criar jogo e cancelar jogo.
// ==========================================
require_once __DIR__ . '/../controllers/jogo.php';

$acao = $_POST['acao'] ?? '';

// precisa estar logado para criar ou cancelar jogo
$usuarioId = $_SESSION['usuario_id'] ?? null;
if (!$usuarioId) {
    mensagem('erro', 'Entre na sua conta para mexer com jogos.');
    redirecionar('login.php');
}

if ($acao === 'criar') {
    $erros = validarJogo($_POST);

    if (count($erros) > 0) {
        guardarAntigo($_POST);
        mensagem('erro', $erros);
        redirecionar('jogo_novo.php');
    }

    $jogoId = criarJogo($_POST, $usuarioId);

    mensagem('sucesso', 'Jogo criado! Agora é só esperar a galera confirmar.');
    redirecionar('jogo.php?id=' . $jogoId);
}

if ($acao === 'cancelar') {
    $jogoId = (int) ($_POST['jogo_id'] ?? 0);
    $jogo = buscarJogo($jogoId);

    if (!$jogo) {
        mensagem('erro', 'Jogo não encontrado.');
        redirecionar('jogos.php');
    }

    // só quem criou o jogo pode cancelar
    if ($jogo['criador_id'] != $usuarioId) {
        mensagem('erro', 'Só quem criou o jogo pode cancelar.');
        redirecionar('jogo.php?id=' . $jogoId);
    }

    cancelarJogo($jogoId);
    mensagem('sucesso', 'Jogo cancelado.');
    redirecionar('jogo.php?id=' . $jogoId);
}

redirecionar('jogos.php');
