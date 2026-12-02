<?php
// ==========================================
// Luan - Parte 10: Funções dos jogos abertos
// Criar, listar, buscar e cancelar jogos.
// ==========================================
require_once __DIR__ . '/quadra.php';

// Lista das quadras para o select do formulário de criar jogo
function listarQuadrasParaSelect() {
    $pdo = conectar();
    $consulta = $pdo->query("SELECT id, nome, bairro, cidade, esporte FROM quadras ORDER BY nome");
    return $consulta->fetchAll();
}

// Confere os campos do formulário. Devolve a lista de erros (vazia = tudo certo)
function validarJogo($dados) {
    $erros = [];

    $quadraId = (int) ($dados['quadra_id'] ?? 0);
    $titulo = trim($dados['titulo'] ?? '');
    $esporte = trim($dados['esporte'] ?? '');
    $data = $dados['data_jogo'] ?? '';
    $inicio = $dados['hora_inicio'] ?? '';
    $fim = $dados['hora_fim'] ?? '';
    $vagas = (int) ($dados['vagas_totais'] ?? 0);
    $nivel = $dados['nivel'] ?? '';

    if (!buscarQuadraPorId($quadraId)) {
        $erros[] = 'Escolha uma quadra da lista.';
    }

    if (strlen($titulo) < 3) {
        $erros[] = 'O título precisa ter pelo menos 3 letras.';
    }
    if (strlen($titulo) > 120) {
        $erros[] = 'O título pode ter no máximo 120 letras.';
    }

    if ($esporte === '') {
        $erros[] = 'Informe o esporte do jogo.';
    }

    // data no formato 2026-11-28 e que não seja no passado
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data)) {
        $erros[] = 'Informe a data do jogo.';
    } else {
        $partes = explode('-', $data);
        if (!checkdate((int) $partes[1], (int) $partes[2], (int) $partes[0])) {
            $erros[] = 'A data informada não existe.';
        } elseif ($data < date('Y-m-d')) {
            $erros[] = 'A data do jogo não pode ser no passado.';
        }
    }

    $formatoHora = '/^\d{2}:\d{2}$/';
    if (!preg_match($formatoHora, $inicio) || !preg_match($formatoHora, $fim)) {
        $erros[] = 'Informe a hora de início e a de fim.';
    } elseif ($fim <= $inicio) {
        $erros[] = 'A hora de fim precisa ser depois da hora de início.';
    }

    if ($vagas < 2 || $vagas > 100) {
        $erros[] = 'O número de vagas precisa ser entre 2 e 100.';
    }

    if (!in_array($nivel, listaNiveis())) {
        $erros[] = 'Escolha o nível do jogo.';
    }

    return $erros;
}

// Cria o jogo e devolve o id dele
function criarJogo($dados, $criadorId) {
    $pdo = conectar();

    $consulta = $pdo->prepare("INSERT INTO jogos
        (quadra_id, criador_id, titulo, esporte, data_jogo, hora_inicio, hora_fim, vagas_totais, nivel, descricao)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $consulta->execute([
        (int) $dados['quadra_id'],
        $criadorId,
        trim($dados['titulo']),
        trim($dados['esporte']),
        $dados['data_jogo'],
        $dados['hora_inicio'],
        $dados['hora_fim'],
        (int) $dados['vagas_totais'],
        $dados['nivel'],
        vazioParaNulo($dados['descricao'] ?? ''),
    ]);

    $jogoId = $pdo->lastInsertId();

    // quem criou o jogo já entra confirmado nele
    $presenca = $pdo->prepare("INSERT INTO presencas (jogo_id, usuario_id, status) VALUES (?, ?, 'Confirmado')");
    $presenca->execute([$jogoId, $criadorId]);

    return $jogoId;
}

// Lista os jogos que ainda vão acontecer, com os filtros de esporte e data
function listarJogos($filtros) {
    $pdo = conectar();

    $sql = "SELECT j.*, q.nome AS quadra_nome, q.bairro, q.cidade,
                (SELECT COUNT(*) FROM presencas p WHERE p.jogo_id = j.id AND p.status = 'Confirmado') AS confirmados
            FROM jogos j
            JOIN quadras q ON q.id = j.quadra_id
            WHERE j.status IN ('Aberto', 'Lotado') AND j.data_jogo >= CURDATE()";
    $params = [];

    if (!empty($filtros['esporte'])) {
        $sql .= " AND j.esporte = ?";
        $params[] = $filtros['esporte'];
    }

    if (!empty($filtros['data']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filtros['data'])) {
        $sql .= " AND j.data_jogo = ?";
        $params[] = $filtros['data'];
    }

    $sql .= " ORDER BY j.data_jogo, j.hora_inicio";

    $consulta = $pdo->prepare($sql);
    $consulta->execute($params);
    return $consulta->fetchAll();
}

// Esportes que têm jogo marcado (as "abas" da página de jogos)
function listarEsportesDosJogos() {
    $pdo = conectar();
    $consulta = $pdo->query("SELECT DISTINCT esporte FROM jogos
        WHERE status IN ('Aberto', 'Lotado') AND data_jogo >= CURDATE() ORDER BY esporte");
    return $consulta->fetchAll(PDO::FETCH_COLUMN);
}

// Busca um jogo com os dados da quadra, do criador e quantos já confirmaram
function buscarJogo($id) {
    $pdo = conectar();
    $consulta = $pdo->prepare("SELECT j.*, q.nome AS quadra_nome, q.endereco, q.bairro, q.cidade, u.nome AS criador_nome,
            (SELECT COUNT(*) FROM presencas p WHERE p.jogo_id = j.id AND p.status = 'Confirmado') AS confirmados
        FROM jogos j
        JOIN quadras q ON q.id = j.quadra_id
        JOIN usuarios u ON u.id = j.criador_id
        WHERE j.id = ?");
    $consulta->execute([$id]);
    return $consulta->fetch();
}

// Quem vai (confirmados primeiro) e quem está na lista de espera
function listarParticipantes($jogoId) {
    $pdo = conectar();
    $consulta = $pdo->prepare("SELECT u.nome, p.status
        FROM presencas p
        JOIN usuarios u ON u.id = p.usuario_id
        WHERE p.jogo_id = ? AND p.status IN ('Confirmado', 'Lista de Espera')
        ORDER BY FIELD(p.status, 'Confirmado', 'Lista de Espera'), p.confirmado_em");
    $consulta->execute([$jogoId]);
    return $consulta->fetchAll();
}

function cancelarJogo($id) {
    $pdo = conectar();
    $consulta = $pdo->prepare("UPDATE jogos SET status = 'Cancelado' WHERE id = ?");
    $consulta->execute([$id]);
}
