<?php
// ==========================================
// Luan - Parte 11: Confirmação de presença
// Confirmar, cancelar e controlar a lista de espera.
// ==========================================
require_once __DIR__ . '/jogo.php';

// Procura a presença de um usuário em um jogo (ou false se não tiver)
function buscarPresenca($jogoId, $usuarioId) {
    $pdo = conectar();
    $consulta = $pdo->prepare("SELECT * FROM presencas WHERE jogo_id = ? AND usuario_id = ?");
    $consulta->execute([$jogoId, $usuarioId]);
    return $consulta->fetch();
}

// Confirma a presença. Se o jogo estiver lotado, vai para a lista de espera.
// Devolve ['ok' => true/false, 'mensagem' => '...']
function confirmarPresenca($jogoId, $usuarioId) {
    $pdo = conectar();
    $jogo = buscarJogo($jogoId);

    if (!$jogo) {
        return ['ok' => false, 'mensagem' => 'Jogo não encontrado.'];
    }

    if ($jogo['status'] === 'Cancelado' || $jogo['status'] === 'Encerrado') {
        return ['ok' => false, 'mensagem' => 'Esse jogo não está mais aberto.'];
    }

    if (strtotime($jogo['data_jogo'] . ' ' . $jogo['hora_fim']) < time()) {
        return ['ok' => false, 'mensagem' => 'Esse jogo já terminou.'];
    }

    $presenca = buscarPresenca($jogoId, $usuarioId);

    if ($presenca && $presenca['status'] !== 'Cancelado') {
        return ['ok' => false, 'mensagem' => 'Você já está nesse jogo.'];
    }

    // ainda tem vaga? confirma. Se não, lista de espera.
    if ($jogo['confirmados'] < $jogo['vagas_totais']) {
        $novoStatus = 'Confirmado';
    } else {
        $novoStatus = 'Lista de Espera';
    }

    if ($presenca) {
        // a pessoa tinha cancelado antes: reaproveita a linha
        $consulta = $pdo->prepare("UPDATE presencas SET status = ?, confirmado_em = NOW() WHERE id = ?");
        $consulta->execute([$novoStatus, $presenca['id']]);
    } else {
        $consulta = $pdo->prepare("INSERT INTO presencas (jogo_id, usuario_id, status) VALUES (?, ?, ?)");
        $consulta->execute([$jogoId, $usuarioId, $novoStatus]);
    }

    atualizarStatusDoJogo($jogoId);

    if ($novoStatus === 'Confirmado') {
        return ['ok' => true, 'mensagem' => 'Presença confirmada! Bom jogo.'];
    }
    return ['ok' => true, 'mensagem' => 'O jogo está lotado, então você entrou na lista de espera.'];
}

// Cancela a presença. Se quem saiu estava confirmado, chama o primeiro da lista de espera.
function cancelarPresenca($jogoId, $usuarioId) {
    $pdo = conectar();
    $presenca = buscarPresenca($jogoId, $usuarioId);

    if (!$presenca || $presenca['status'] === 'Cancelado') {
        return ['ok' => false, 'mensagem' => 'Você não estava nesse jogo.'];
    }

    $consulta = $pdo->prepare("UPDATE presencas SET status = 'Cancelado' WHERE id = ?");
    $consulta->execute([$presenca['id']]);

    if ($presenca['status'] === 'Confirmado') {
        $fila = $pdo->prepare("SELECT id FROM presencas
            WHERE jogo_id = ? AND status = 'Lista de Espera'
            ORDER BY confirmado_em LIMIT 1");
        $fila->execute([$jogoId]);
        $proximo = $fila->fetch();

        if ($proximo) {
            $promover = $pdo->prepare("UPDATE presencas SET status = 'Confirmado' WHERE id = ?");
            $promover->execute([$proximo['id']]);
        }
    }

    atualizarStatusDoJogo($jogoId);

    return ['ok' => true, 'mensagem' => 'Sua presença foi cancelada.'];
}

// Deixa o status do jogo certo: "Lotado" se acabaram as vagas, "Aberto" se sobrou vaga
function atualizarStatusDoJogo($jogoId) {
    $pdo = conectar();
    $jogo = buscarJogo($jogoId);

    if (!$jogo || ($jogo['status'] !== 'Aberto' && $jogo['status'] !== 'Lotado')) {
        return;
    }

    $novoStatus = ($jogo['confirmados'] >= $jogo['vagas_totais']) ? 'Lotado' : 'Aberto';

    $consulta = $pdo->prepare("UPDATE jogos SET status = ? WHERE id = ?");
    $consulta->execute([$novoStatus, $jogoId]);
}
