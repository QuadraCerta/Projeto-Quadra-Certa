<?php
// ==========================================
// Pedro - Parte 1: Configuração geral
// Lê o arquivo .env, inicia a sessão e carrega
// a conexão com o banco e as funções de ajuda.
// ==========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('America/Sao_Paulo');

// Lê as configurações do arquivo .env
// (se ele não existir, usa o padrão do XAMPP)
$env = [];
$arquivoEnv = __DIR__ . '/../../.env';
if (file_exists($arquivoEnv)) {
    $env = parse_ini_file($arquivoEnv);
    if ($env === false) {
        $env = [];
    }
}

define('DB_HOST', $env['DB_HOST'] ?? 'localhost');
define('DB_NOME', $env['DB_NOME'] ?? 'quadra_certa');
define('DB_USUARIO', $env['DB_USUARIO'] ?? 'root');
define('DB_SENHA', $env['DB_SENHA'] ?? '');

// Caminho do site no navegador (ex: /QuadraCerta/public no XAMPP, ou vazio com "php -S").
// Se não estiver no .env, descobre sozinho pelo endereço da página atual,
// já que todas as páginas ficam dentro da pasta public.
$baseUrl = $env['BASE_URL'] ?? '';
if ($baseUrl === '') {
    $pasta = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $baseUrl = ($pasta === '.' || $pasta === '/') ? '' : rtrim($pasta, '/');
}
define('BASE_URL', $baseUrl);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/funcoes.php';
