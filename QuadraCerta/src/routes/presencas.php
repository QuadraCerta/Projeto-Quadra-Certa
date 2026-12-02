<?php
// ==========================================
// Luan - Parte 11: Rota da confirmação de presença
// Recebe os botões "Confirmar presença" e "Cancelar presença".
// ==========================================
require_once __DIR__ . '/../middlewares/auth.php';
require_once __DIR__ . '/../controllers/presenca.php';

exigirLogin();

$acao = $_POST['acao'] ?? '';
$jogoId = (int) ($_POST['jogo_id'] ?? 0);
$usuarioId = $_SESSION['usuario_id'];

if ($acao === 'confirmar') {
    $resultado = confirmarPresenca($jogoId, $usuarioId);
    mensagem($resultado['ok'] ? 'sucesso' : 'erro', $resultado['mensagem']);
    redirecionar('jogo.php?id=' . $jogoId);
}

if ($acao === 'cancelar') {
    $resultado = cancelarPresenca($jogoId, $usuarioId);
    mensagem($resultado['ok'] ? 'sucesso' : 'erro', $resultado['mensagem']);
    redirecionar('jogo.php?id=' . $jogoId);
}

redirecionar('jogos.php');
