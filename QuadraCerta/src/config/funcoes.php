<?php
// ==========================================
// Pedro - Parte 1: Funções de ajuda
// Coisas pequenas que o projeto inteiro usa:
// escapar texto, montar links, mensagens, listas...
// ==========================================

// Protege o texto antes de mostrar na tela (evita HTML malicioso)
function e($texto) {
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// Monta o link de uma página usando o BASE_URL
function url($caminho = '') {
    return BASE_URL . '/' . ltrim($caminho, '/');
}

function redirecionar($caminho) {
    header('Location: ' . url($caminho));
    exit;
}

// Pega um valor da URL (?campo=valor) já limpo
function pegarGet($nome) {
    if (isset($_GET[$nome]) && is_string($_GET[$nome])) {
        return trim($_GET[$nome]);
    }
    return '';
}

// Campo vazio vira NULL na hora de salvar no banco
function vazioParaNulo($valor) {
    $valor = trim((string) $valor);
    return $valor === '' ? null : $valor;
}

// ----- Mensagens que aparecem no topo da página -----

// tipo: 'sucesso' ou 'erro'. O texto pode ser uma frase ou uma lista de frases.
function mensagem($tipo, $texto) {
    $_SESSION['mensagem'] = ['tipo' => $tipo, 'texto' => $texto];
}

function pegarMensagem() {
    if (!isset($_SESSION['mensagem'])) {
        return null;
    }
    $mensagem = $_SESSION['mensagem'];
    unset($_SESSION['mensagem']);
    return $mensagem;
}

// ----- Guardar o que a pessoa digitou quando o formulário dá erro -----

function guardarAntigo($dados) {
    unset($dados['senha'], $dados['confirmar_senha'], $dados['nova_senha'], $dados['acao']);
    $_SESSION['antigo'] = $dados;
}

function pegarAntigo() {
    $antigo = $_SESSION['antigo'] ?? [];
    unset($_SESSION['antigo']);
    return $antigo;
}

// ----- Listas fixas (usadas nos formulários e filtros) -----

function listaEsportes() {
    return ['Basquete', 'Futsal', 'Futebol Society', 'Vôlei', 'Vôlei de Praia', 'Futevôlei',
            'Beach Tennis', 'Tênis', 'Poliesportiva', 'Handebol'];
}

function listaDias() {
    return ['Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado', 'Domingo'];
}

function listaAcessos() {
    return ['Gratuita', 'Paga', 'Clube/Sesc'];
}

function listaNiveis() {
    return ['Todos', 'Iniciante', 'Intermediário', 'Avançado'];
}

// ----- Visual de cada esporte (emoji + cor do cartão) -----

function visualEsporte($esporte) {
    $nome = strtolower($esporte);

    if (strpos($nome, 'basquete') !== false) {
        return ['emoji' => '🏀', 'classe' => 'esp-basquete'];
    }
    if (strpos($nome, 'vôlei') !== false || strpos($nome, 'volei') !== false) {
        return ['emoji' => '🏐', 'classe' => 'esp-volei'];
    }
    if (strpos($nome, 'tênis') !== false || strpos($nome, 'tennis') !== false) {
        return ['emoji' => '🎾', 'classe' => 'esp-tenis'];
    }
    if (strpos($nome, 'handebol') !== false) {
        return ['emoji' => '🤾', 'classe' => 'esp-bola'];
    }
    if (strpos($nome, 'futebol') !== false || strpos($nome, 'futsal') !== false || strpos($nome, 'poli') !== false) {
        return ['emoji' => '⚽', 'classe' => 'esp-bola'];
    }
    return ['emoji' => '🏅', 'classe' => 'esp-outro'];
}

// ----- Datas e horas -----

// '09:00:00' vira '09:00'
function formatarHora($hora) {
    return substr($hora, 0, 5);
}

// '2026-11-28' vira '28/11/2026'
function formatarData($data) {
    return date('d/m/Y', strtotime($data));
}

// Descobre o dia da semana de uma data, no mesmo formato do banco
function diaDaSemana($data) {
    $dias = listaDias();
    $numero = (int) date('N', strtotime($data)); // 1 = segunda ... 7 = domingo
    return $dias[$numero - 1];
}

function abreviarDia($dia) {
    $abreviacoes = ['Segunda' => 'Seg', 'Terça' => 'Ter', 'Quarta' => 'Qua', 'Quinta' => 'Qui',
                    'Sexta' => 'Sex', 'Sábado' => 'Sáb', 'Domingo' => 'Dom'];
    return $abreviacoes[$dia] ?? $dia;
}

// '2026-11-28' vira 'Sáb 28/11'
function dataCurta($data) {
    return abreviarDia(diaDaSemana($data)) . ' ' . date('d/m', strtotime($data));
}

// ----- Outras ajudas de tela -----

// Devolve o link da foto da quadra (ou vazio se não tiver)
function urlFoto($foto) {
    if (empty($foto)) {
        return '';
    }
    if (strpos($foto, 'http') === 0) {
        return $foto;
    }
    return url($foto);
}

// Primeira letra do nome (para o "avatar" redondo)
function inicial($nome) {
    $nome = trim($nome);
    if ($nome === '') {
        return '?';
    }
    if (function_exists('mb_substr')) {
        return mb_strtoupper(mb_substr($nome, 0, 1, 'UTF-8'), 'UTF-8');
    }
    return strtoupper(substr($nome, 0, 1));
}

// Usado no menu: devolve " ativo" se a página atual for a do link
function ativo($pagina, $atual) {
    return $pagina === $atual ? ' ativo' : '';
}
