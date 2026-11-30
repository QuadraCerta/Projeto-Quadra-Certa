<?php
// ==========================================
// Gabriel - Partes 7 e 8: Funções de quadra
// Parte 7: cadastrar quadra (validar, salvar foto, gravar).
// Parte 8: editar e excluir.
// ==========================================

// ===== Parte 7 (Gabriel): Cadastrar quadra =====

function buscarQuadraPorId($id) {
    $pdo = conectar();
    $consulta = $pdo->prepare("SELECT * FROM quadras WHERE id = ?");
    $consulta->execute([$id]);
    return $consulta->fetch();
}

// Confere os campos do formulário. Devolve a lista de erros (vazia = tudo certo)
function validarQuadra($dados) {
    $erros = [];

    $nome = trim($dados['nome'] ?? '');
    $esporte = trim($dados['esporte'] ?? '');
    $endereco = trim($dados['endereco'] ?? '');
    $bairro = trim($dados['bairro'] ?? '');
    $cidade = trim($dados['cidade'] ?? '');
    $acesso = $dados['tipo_acesso'] ?? '';
    $abertura = $dados['horario_abertura'] ?? '';
    $fechamento = $dados['horario_fechamento'] ?? '';

    if (strlen($nome) < 3) {
        $erros[] = 'O nome da quadra precisa ter pelo menos 3 letras.';
    }
    if ($esporte === '') {
        $erros[] = 'Informe o esporte da quadra.';
    }
    if ($endereco === '') {
        $erros[] = 'Informe o endereço.';
    }
    if ($bairro === '') {
        $erros[] = 'Informe o bairro.';
    }
    if ($cidade === '') {
        $erros[] = 'Informe a cidade.';
    }
    if (!in_array($acesso, listaAcessos())) {
        $erros[] = 'Escolha o tipo de acesso.';
    }

    // horário no formato 06:00
    $formatoHora = '/^\d{2}:\d{2}(:\d{2})?$/';
    if (!preg_match($formatoHora, $abertura) || !preg_match($formatoHora, $fechamento)) {
        $erros[] = 'Informe os horários de abertura e fechamento.';
    }

    return $erros;
}

// Salva a foto enviada na pasta public/img/quadras.
// Devolve [caminho, erro]. Se não enviou foto, devolve [null, null].
function salvarFoto($arquivo) {
    if (!$arquivo || $arquivo['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }

    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        return [null, 'Não foi possível enviar a foto. Tente de novo.'];
    }

    // limite de 2 MB
    if ($arquivo['size'] > 2 * 1024 * 1024) {
        return [null, 'A foto é muito grande. O limite é 2 MB.'];
    }

    $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
    $permitidas = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($extensao, $permitidas)) {
        return [null, 'A foto precisa ser JPG, PNG ou WEBP.'];
    }

    // confere se o arquivo é mesmo uma imagem
    if (getimagesize($arquivo['tmp_name']) === false) {
        return [null, 'O arquivo enviado não parece ser uma imagem.'];
    }

    $pasta = __DIR__ . '/../../public/img/quadras/';
    if (!is_dir($pasta)) {
        mkdir($pasta, 0755, true);
    }

    // nome novo para não dar conflito entre fotos com o mesmo nome
    $nomeNovo = uniqid('quadra_') . '.' . $extensao;

    if (!move_uploaded_file($arquivo['tmp_name'], $pasta . $nomeNovo)) {
        return [null, 'Não consegui salvar a foto no servidor.'];
    }

    return ['img/quadras/' . $nomeNovo, null];
}

// Grava a quadra e devolve o id dela. $criadoPor pode ser null.
function cadastrarQuadra($dados, $foto, $criadoPor) {
    $pdo = conectar();

    $consulta = $pdo->prepare("INSERT INTO quadras
        (nome, esporte, endereco, bairro, cidade, tipo_acesso, horario_abertura, horario_fechamento, descricao, foto_url, criado_por)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $consulta->execute([
        trim($dados['nome']),
        trim($dados['esporte']),
        trim($dados['endereco']),
        trim($dados['bairro']),
        trim($dados['cidade']),
        $dados['tipo_acesso'],
        $dados['horario_abertura'],
        $dados['horario_fechamento'],
        vazioParaNulo($dados['descricao'] ?? ''),
        $foto,
        $criadoPor,
    ]);

    return $pdo->lastInsertId();
}

