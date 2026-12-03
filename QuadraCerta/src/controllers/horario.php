<?php
// ==========================================
// Gabriel - Parte 9: Agenda da quadra
// Funções dos horários de cada quadra e dos
// jogos marcados nela.
// ==========================================

// Horários da quadra, em ordem de dia e hora.
// (o dia_semana é um ENUM, então o ORDER BY já segue Segunda, Terça...)
function listarHorariosDaQuadra($quadraId) {
    $pdo = conectar();
    $consulta = $pdo->prepare("SELECT * FROM horarios WHERE quadra_id = ? ORDER BY dia_semana, hora_inicio");
    $consulta->execute([$quadraId]);
    return $consulta->fetchAll();
}

function buscarHorario($id) {
    $pdo = conectar();
    $consulta = $pdo->prepare("SELECT * FROM horarios WHERE id = ?");
    $consulta->execute([$id]);
    return $consulta->fetch();
}

function listaStatusHorario() {
    return ['Livre', 'Reservado', 'Manutenção'];
}

function validarHorario($dados) {
    $erros = [];

    $dia = $dados['dia_semana'] ?? '';
    $inicio = $dados['hora_inicio'] ?? '';
    $fim = $dados['hora_fim'] ?? '';
    $status = $dados['status'] ?? '';
    $observacao = $dados['observacao'] ?? '';

    if (!in_array($dia, listaDias())) {
        $erros[] = 'Escolha o dia da semana.';
    }

    $formatoHora = '/^\d{2}:\d{2}$/';
    if (!preg_match($formatoHora, $inicio) || !preg_match($formatoHora, $fim)) {
        $erros[] = 'Informe a hora de início e a de fim.';
    } elseif ($fim <= $inicio) {
        $erros[] = 'A hora de fim precisa ser depois da hora de início.';
    }

    if (!in_array($status, listaStatusHorario())) {
        $erros[] = 'Escolha o status do horário.';
    }

    if (strlen($observacao) > 150) {
        $erros[] = 'A observação pode ter no máximo 150 caracteres.';
    }

    return $erros;
}

function adicionarHorario($quadraId, $dados) {
    $pdo = conectar();
    $consulta = $pdo->prepare("INSERT INTO horarios (quadra_id, dia_semana, hora_inicio, hora_fim, status, observacao)
        VALUES (?, ?, ?, ?, ?, ?)");
    $consulta->execute([
        $quadraId,
        $dados['dia_semana'],
        $dados['hora_inicio'],
        $dados['hora_fim'],
        $dados['status'],
        vazioParaNulo($dados['observacao'] ?? ''),
    ]);
}

function mudarStatusHorario($id, $status) {
    $pdo = conectar();
    $consulta = $pdo->prepare("UPDATE horarios SET status = ? WHERE id = ?");
    $consulta->execute([$status, $id]);
}

function removerHorario($id) {
    $pdo = conectar();
    $consulta = $pdo->prepare("DELETE FROM horarios WHERE id = ?");
    $consulta->execute([$id]);
}

// Jogos que ainda vão acontecer nessa quadra (os "eventos" da agenda)
function listarJogosDaQuadra($quadraId) {
    $pdo = conectar();
    $consulta = $pdo->prepare("SELECT j.id, j.titulo, j.data_jogo, j.hora_inicio, j.hora_fim, j.vagas_totais, j.status,
            (SELECT COUNT(*) FROM presencas p WHERE p.jogo_id = j.id AND p.status = 'Confirmado') AS confirmados
        FROM jogos j
        WHERE j.quadra_id = ? AND j.data_jogo >= CURDATE() AND j.status IN ('Aberto', 'Lotado')
        ORDER BY j.data_jogo, j.hora_inicio");
    $consulta->execute([$quadraId]);
    return $consulta->fetchAll();
}
