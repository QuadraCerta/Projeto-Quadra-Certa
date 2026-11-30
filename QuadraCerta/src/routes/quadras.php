<?php
// ==========================================
// Gabriel - Partes 7 e 8: Rota das quadras
// Recebe os formulários de cadastrar (Parte 7),
// editar e excluir (Parte 8) quadra.
// O campo escondido "acao" diz qual deles é.
// ==========================================
require_once __DIR__ . '/../controllers/quadra.php';

$acao = $_POST['acao'] ?? '';

// ===== Parte 7 (Gabriel): cadastrar =====
if ($acao === 'cadastrar') {
    $erros = validarQuadra($_POST);
    $foto = null;

    // só salva a foto se o resto estiver certo (evita foto "perdida")
    if (count($erros) === 0) {
        [$foto, $erroFoto] = salvarFoto($_FILES['foto'] ?? null);
        if ($erroFoto) {
            $erros[] = $erroFoto;
        }
    }

    if (count($erros) > 0) {
        guardarAntigo($_POST);
        mensagem('erro', $erros);
        redirecionar('quadra_nova.php');
    }

    // se ainda não tem login, a quadra fica sem dono (criado_por aceita NULL)
    $criadoPor = $_SESSION['usuario_id'] ?? null;
    $id = cadastrarQuadra($_POST, $foto, $criadoPor);

    mensagem('sucesso', 'Quadra cadastrada com sucesso!');
    redirecionar('quadra.php?id=' . $id);
}

redirecionar('index.php');
