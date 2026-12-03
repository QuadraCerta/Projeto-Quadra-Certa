<?php
// ==========================================
// Rian - Parte 4: Cadastro de usuário
// Recebe o formulário de public/cadastro.php,
// valida os campos e grava o usuário no banco.
// ==========================================
require_once __DIR__ . '/../controllers/usuario.php';

$erros = validarCadastro($_POST);

if (count($erros) > 0) {
    guardarAntigo($_POST);
    mensagem('erro', $erros);
    redirecionar('cadastro.php');
}

$id = criarUsuario($_POST);

// já deixa a pessoa logada depois de criar a conta
$_SESSION['usuario_id'] = (int) $id;
$_SESSION['usuario_nome'] = trim($_POST['nome']);

mensagem('sucesso', 'Conta criada! Bem-vindo ao QuadraCerta.');
redirecionar('index.php');
