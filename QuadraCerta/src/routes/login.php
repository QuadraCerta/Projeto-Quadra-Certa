<?php
// ==========================================
// Rian - Parte 5: Login e logout
// Recebe os formulários de entrar e sair.
// O campo escondido "acao" diz qual dos dois é.
// ==========================================
require_once __DIR__ . '/../controllers/usuario.php';

$acao = $_POST['acao'] ?? '';

if ($acao === 'login') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $usuario = autenticar($email, $senha);

    if (!$usuario) {
        guardarAntigo($_POST);
        mensagem('erro', 'E-mail ou senha incorretos.');
        redirecionar('login.php');
    }

    // troca o id da sessão por segurança e guarda quem entrou
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = (int) $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];

    mensagem('sucesso', 'Que bom te ver, ' . $usuario['nome'] . '!');
    redirecionar('index.php');
}

if ($acao === 'logout') {
    unset($_SESSION['usuario_id'], $_SESSION['usuario_nome']);
    mensagem('sucesso', 'Você saiu da conta.');
    redirecionar('index.php');
}

redirecionar('index.php');
