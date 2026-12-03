<?php
// ==========================================
// Pedro - Parte 1: Conexão com o banco
// A função conectar() devolve o objeto PDO que
// todo mundo usa para fazer consultas.
// ==========================================

function conectar() {
    // guarda a conexão para não abrir uma nova a cada consulta
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NOME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USUARIO, DB_SENHA, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $erro) {
            die('Não consegui conectar no banco. Confere o arquivo .env e se o MySQL está ligado.');
        }
    }

    return $pdo;
}
