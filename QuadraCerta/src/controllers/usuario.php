<?php
// ==========================================
// Rian - Partes 4, 5 e 6: Funções de usuário
// Cadastro (Parte 4), login (Parte 5) e perfil (Parte 6).
// Cada parte tem o seu bloco, separado pelos comentários "=====".
// ==========================================

// ===== Parte 4 (Rian): Cadastro de usuário =====

function buscarUsuarioPorEmail($email) {
    $pdo = conectar();
    $consulta = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $consulta->execute([$email]);
    return $consulta->fetch();
}

// Confere os dados do formulário. Devolve uma lista de erros (vazia = tudo certo)
function validarCadastro($dados) {
    $erros = [];

    $nome = trim($dados['nome'] ?? '');
    $email = trim($dados['email'] ?? '');
    $senha = $dados['senha'] ?? '';
    $confirmar = $dados['confirmar_senha'] ?? '';

    if (strlen($nome) < 3) {
        $erros[] = 'O nome precisa ter pelo menos 3 letras.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Digite um e-mail válido.';
    } elseif (buscarUsuarioPorEmail($email)) {
        $erros[] = 'Esse e-mail já está cadastrado.';
    }

    if (strlen($senha) < 6) {
        $erros[] = 'A senha precisa ter pelo menos 6 caracteres.';
    }

    if ($senha !== $confirmar) {
        $erros[] = 'As duas senhas não são iguais.';
    }

    return $erros;
}

// Grava o usuário no banco e devolve o id dele
function criarUsuario($dados) {
    $pdo = conectar();

    // nunca guardar a senha pura: password_hash faz o hash seguro
    $hash = password_hash($dados['senha'], PASSWORD_DEFAULT);

    $consulta = $pdo->prepare("INSERT INTO usuarios
        (nome, email, senha_hash, telefone, bairro_preferido, esporte_favorito)
        VALUES (?, ?, ?, ?, ?, ?)");
    $consulta->execute([
        trim($dados['nome']),
        trim($dados['email']),
        $hash,
        vazioParaNulo($dados['telefone'] ?? ''),
        vazioParaNulo($dados['bairro_preferido'] ?? ''),
        vazioParaNulo($dados['esporte_favorito'] ?? ''),
    ]);

    return $pdo->lastInsertId();
}

// ===== Parte 5 (Rian): Login e logout =====

// Confere e-mail e senha. Devolve o usuário se estiver certo, ou false
function autenticar($email, $senha) {
    $usuario = buscarUsuarioPorEmail(trim($email));

    if ($usuario && password_verify($senha, $usuario['senha_hash'])) {
        return $usuario;
    }

    return false;
}

// ===== Parte 6 (Rian): Perfil =====

function buscarUsuarioPorId($id) {
    $pdo = conectar();
    $consulta = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
    $consulta->execute([$id]);
    return $consulta->fetch();
}

// Confere os dados do perfil. A senha nova é opcional.
function validarPerfil($id, $dados) {
    $erros = [];

    $nome = trim($dados['nome'] ?? '');
    $email = trim($dados['email'] ?? '');
    $novaSenha = $dados['nova_senha'] ?? '';
    $confirmar = $dados['confirmar_senha'] ?? '';

    if (strlen($nome) < 3) {
        $erros[] = 'O nome precisa ter pelo menos 3 letras.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Digite um e-mail válido.';
    } else {
        // o e-mail não pode ser de OUTRA pessoa
        $pdo = conectar();
        $consulta = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id <> ?");
        $consulta->execute([$email, $id]);
        if ($consulta->fetch()) {
            $erros[] = 'Esse e-mail já é de outra conta.';
        }
    }

    if ($novaSenha !== '') {
        if (strlen($novaSenha) < 6) {
            $erros[] = 'A nova senha precisa ter pelo menos 6 caracteres.';
        }
        if ($novaSenha !== $confirmar) {
            $erros[] = 'As duas senhas não são iguais.';
        }
    }

    return $erros;
}

function atualizarPerfil($id, $dados) {
    $pdo = conectar();

    $campos = "nome = ?, email = ?, telefone = ?, bairro_preferido = ?, esporte_favorito = ?";
    $params = [
        trim($dados['nome']),
        trim($dados['email']),
        vazioParaNulo($dados['telefone'] ?? ''),
        vazioParaNulo($dados['bairro_preferido'] ?? ''),
        vazioParaNulo($dados['esporte_favorito'] ?? ''),
    ];

    // só troca a senha se a pessoa digitou uma nova
    if (!empty($dados['nova_senha'])) {
        $campos .= ", senha_hash = ?";
        $params[] = password_hash($dados['nova_senha'], PASSWORD_DEFAULT);
    }

    $params[] = $id;

    $consulta = $pdo->prepare("UPDATE usuarios SET $campos WHERE id = ?");
    $consulta->execute($params);
}

// Jogos futuros em que a pessoa está confirmada ou na lista de espera
function listarJogosDoUsuario($usuarioId) {
    $pdo = conectar();
    $consulta = $pdo->prepare("SELECT j.id, j.titulo, j.data_jogo, j.hora_inicio, q.nome AS quadra_nome, p.status AS minha_situacao
        FROM presencas p
        JOIN jogos j ON j.id = p.jogo_id
        JOIN quadras q ON q.id = j.quadra_id
        WHERE p.usuario_id = ? AND p.status IN ('Confirmado', 'Lista de Espera')
          AND j.data_jogo >= CURDATE() AND j.status IN ('Aberto', 'Lotado')
        ORDER BY j.data_jogo, j.hora_inicio");
    $consulta->execute([$usuarioId]);
    return $consulta->fetchAll();
}

// Jogos que a pessoa criou
function listarJogosCriados($usuarioId) {
    $pdo = conectar();
    $consulta = $pdo->prepare("SELECT j.id, j.titulo, j.data_jogo, j.hora_inicio, j.status, q.nome AS quadra_nome
        FROM jogos j
        JOIN quadras q ON q.id = j.quadra_id
        WHERE j.criador_id = ?
        ORDER BY j.data_jogo DESC, j.hora_inicio
        LIMIT 10");
    $consulta->execute([$usuarioId]);
    return $consulta->fetchAll();
}

// Quadras que a pessoa cadastrou
function listarQuadrasDoUsuario($usuarioId) {
    $pdo = conectar();
    $consulta = $pdo->prepare("SELECT id, nome, bairro, cidade FROM quadras
        WHERE criado_por = ? ORDER BY criado_em DESC");
    $consulta->execute([$usuarioId]);
    return $consulta->fetchAll();
}
