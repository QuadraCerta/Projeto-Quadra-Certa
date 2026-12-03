<?php
// ==========================================
// Rian - Parte 6: Perfil
// Recebe o formulário de edição de public/perfil.php.
// Só quem está logado pode mexer no próprio perfil.
// ==========================================
require_once __DIR__ . '/../middlewares/auth.php';
require_once __DIR__ . '/../controllers/usuario.php';

exigirLogin();

$id = $_SESSION['usuario_id'];

$erros = validarPerfil($id, $_POST);

if (count($erros) > 0) {
    guardarAntigo($_POST);
    mensagem('erro', $erros);
    redirecionar('perfil.php');
}

atualizarPerfil($id, $_POST);

// o nome pode ter mudado, então atualiza na sessão também
$_SESSION['usuario_nome'] = trim($_POST['nome']);

mensagem('sucesso', 'Perfil atualizado!');
redirecionar('perfil.php');
