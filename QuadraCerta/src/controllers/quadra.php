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

// ===== Parte 8 (Gabriel): Editar e excluir quadra =====

// Só quem cadastrou a quadra pode editar ou excluir
function ehDonoDaQuadra($quadra) {
    return isset($_SESSION['usuario_id'])
        && !empty($quadra['criado_por'])
        && $quadra['criado_por'] == $_SESSION['usuario_id'];
}

// Atualiza a quadra. Se $foto for null, mantém a foto que já estava.
function atualizarQuadra($id, $dados, $foto) {
    $pdo = conectar();

    $campos = "nome = ?, esporte = ?, endereco = ?, bairro = ?, cidade = ?,
               tipo_acesso = ?, horario_abertura = ?, horario_fechamento = ?, descricao = ?";
    $params = [
        trim($dados['nome']),
        trim($dados['esporte']),
        trim($dados['endereco']),
        trim($dados['bairro']),
        trim($dados['cidade']),
        $dados['tipo_acesso'],
        $dados['horario_abertura'],
        $dados['horario_fechamento'],
        vazioParaNulo($dados['descricao'] ?? ''),
    ];

    if ($foto) {
        $campos .= ", foto_url = ?";
        $params[] = $foto;
    }

    $params[] = $id;

    $consulta = $pdo->prepare("UPDATE quadras SET $campos WHERE id = ?");
    $consulta->execute($params);
}

// Apaga a quadra (os horários e jogos dela somem junto, por causa do ON DELETE CASCADE)
function excluirQuadra($id) {
    $pdo = conectar();
    $consulta = $pdo->prepare("DELETE FROM quadras WHERE id = ?");
    $consulta->execute([$id]);
}

// Apaga o arquivo da foto da pasta (só se for foto enviada pelo site)
function apagarArquivoFoto($foto) {
    if (empty($foto) || strpos($foto, 'img/quadras/') !== 0) {
        return;
    }

    $arquivo = __DIR__ . '/../../public/' . $foto;
    if (file_exists($arquivo)) {
        unlink($arquivo);
    }
}
