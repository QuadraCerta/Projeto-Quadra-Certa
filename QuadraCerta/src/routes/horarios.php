<?php
// ==========================================
// Gabriel - Parte 9: Rota da agenda da quadra
// Recebe os formulários de adicionar horário,
// mudar o status e remover. Só o dono da quadra pode.
// ==========================================
require_once __DIR__ . '/../controllers/quadra.php';
require_once __DIR__ . '/../controllers/horario.php';

$acao = $_POST['acao'] ?? '';

if ($acao === 'adicionar') {
    $quadraId = (int) ($_POST['quadra_id'] ?? 0);
    $quadra = buscarQuadraPorId($quadraId);

    if (!$quadra || !ehDonoDaQuadra($quadra)) {
        mensagem('erro', 'Só quem cadastrou a quadra pode mexer na agenda.');
        redirecionar('index.php');
    }

    $erros = validarHorario($_POST);

    if (count($erros) > 0) {
        mensagem('erro', $erros);
        redirecionar('quadra.php?id=' . $quadraId);
    }

    adicionarHorario($quadraId, $_POST);
    mensagem('sucesso', 'Horário adicionado na agenda.');
    redirecionar('quadra.php?id=' . $quadraId);
}

if ($acao === 'status' || $acao === 'remover') {
    $horario = buscarHorario((int) ($_POST['horario_id'] ?? 0));

    if (!$horario) {
        mensagem('erro', 'Horário não encontrado.');
        redirecionar('index.php');
    }

    $quadraId = $horario['quadra_id'];
    $quadra = buscarQuadraPorId($quadraId);

    if (!$quadra || !ehDonoDaQuadra($quadra)) {
        mensagem('erro', 'Só quem cadastrou a quadra pode mexer na agenda.');
        redirecionar('quadra.php?id=' . $quadraId);
    }

    if ($acao === 'status') {
        $novoStatus = $_POST['status'] ?? '';
        if (in_array($novoStatus, listaStatusHorario())) {
            mudarStatusHorario($horario['id'], $novoStatus);
            mensagem('sucesso', 'Status do horário atualizado.');
        } else {
            mensagem('erro', 'Status inválido.');
        }
    } else {
        removerHorario($horario['id']);
        mensagem('sucesso', 'Horário removido.');
    }

    redirecionar('quadra.php?id=' . $quadraId);
}

redirecionar('index.php');
