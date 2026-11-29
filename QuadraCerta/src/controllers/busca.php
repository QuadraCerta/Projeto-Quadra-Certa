<?php
// ==========================================
// Pedro - Parte 3: Filtros de busca (back-end)
// Monta a consulta de quadras conforme os filtros
// escolhidos: texto, bairro, esporte, dia, horário e acesso.
// ==========================================

// Recebe um array com os filtros e devolve a lista de quadras
function buscarQuadras($filtros) {
    $pdo = conectar();

    // "1 = 1" é só um truque para poder ir colocando "AND ..." depois
    $sql = "SELECT q.* FROM quadras q WHERE 1 = 1";
    $params = [];

    // busca digitada no campo de pesquisa do topo
    if (!empty($filtros['q'])) {
        $sql .= " AND (q.nome LIKE ? OR q.bairro LIKE ? OR q.cidade LIKE ? OR q.esporte LIKE ?)";
        $texto = '%' . $filtros['q'] . '%';
        array_push($params, $texto, $texto, $texto, $texto);
    }

    if (!empty($filtros['bairro'])) {
        $sql .= " AND q.bairro = ?";
        $params[] = $filtros['bairro'];
    }

    if (!empty($filtros['esporte'])) {
        $sql .= " AND q.esporte = ?";
        $params[] = $filtros['esporte'];
    }

    if (!empty($filtros['acesso']) && in_array($filtros['acesso'], listaAcessos())) {
        $sql .= " AND q.tipo_acesso = ?";
        $params[] = $filtros['acesso'];
    }

    // dia: só quadras que têm algum horário LIVRE cadastrado na agenda nesse dia
    if (!empty($filtros['dia']) && in_array($filtros['dia'], listaDias())) {
        $sql .= " AND EXISTS (SELECT 1 FROM horarios h
                              WHERE h.quadra_id = q.id AND h.dia_semana = ? AND h.status = 'Livre')";
        $params[] = $filtros['dia'];
    }

    // horário: quadra que está aberta nessa hora
    // (fechamento 00:00 quer dizer meia-noite, por isso o OR)
    if (!empty($filtros['hora']) && preg_match('/^\d{2}:\d{2}$/', $filtros['hora'])) {
        $sql .= " AND q.horario_abertura <= ?
                  AND (q.horario_fechamento > ? OR q.horario_fechamento = '00:00:00')";
        array_push($params, $filtros['hora'], $filtros['hora']);
    }

    $sql .= " ORDER BY q.nome";

    $consulta = $pdo->prepare($sql);
    $consulta->execute($params);
    return $consulta->fetchAll();
}

// Bairros que têm quadra (para o select de filtro)
function listarBairros() {
    $pdo = conectar();
    $consulta = $pdo->query("SELECT DISTINCT bairro FROM quadras ORDER BY bairro");
    return $consulta->fetchAll(PDO::FETCH_COLUMN);
}

// Esportes que têm quadra, do mais comum para o menos comum (as "abas" do topo)
function listarEsportesComQuadras() {
    $pdo = conectar();
    $consulta = $pdo->query("SELECT esporte, COUNT(*) AS total FROM quadras
                             GROUP BY esporte ORDER BY total DESC, esporte LIMIT 12");
    return $consulta->fetchAll(PDO::FETCH_COLUMN);
}
