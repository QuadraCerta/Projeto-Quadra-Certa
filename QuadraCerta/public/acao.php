<?php
// ==========================================
// Pedro - Parte 1: Porta de entrada dos formulários
// Todo formulário do site manda os dados para cá:
//   acao.php?r=nome-da-rota
// Aqui a gente só confere a rota e chama o arquivo
// certo da pasta src/routes.
// ==========================================
require_once __DIR__ . '/../src/config/config.php';

// só aceita formulário (POST). Se alguém abrir pelo link, volta para o início
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('index.php');
}

// lista das rotas que existem (uma por arquivo em src/routes)
$rotasPermitidas = ['cadastro', 'login', 'perfil', 'quadras', 'horarios', 'jogos', 'presencas'];

$rota = $_GET['r'] ?? '';

if (!in_array($rota, $rotasPermitidas, true)) {
    redirecionar('index.php');
}

$arquivo = __DIR__ . '/../src/routes/' . $rota . '.php';

if (!file_exists($arquivo)) {
    mensagem('erro', 'Essa função ainda não está disponível.');
    redirecionar('index.php');
}

require $arquivo;
