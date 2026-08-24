<?php
/*
 * Autores: Davi de Assis Fabricio e Vinicius Queiroz
 */

/**
 * db_mysql.php
 * ACME Digital - Camada de acesso ao banco de dados usando MySQL/MariaDB.
 *
 * Alternativa ao db.php (SQLite). Use este arquivo se preferir rodar o
 * projeto com MySQL (ex.: XAMPP), importando antes o script sql/schema.sql.
 *
 * Para usar esta versão: renomeie/troque os `require_once __DIR__ . '/db.php';`
 * em process_login.php e process_register.php para `db_mysql.php`.
 *
 * Assim como em db.php, TODAS as consultas usam prepared statements do PDO,
 * o que é a defesa real contra SQL Injection: valores do usuário são
 * sempre enviados como parâmetros, nunca concatenados na string SQL.
 */

declare(strict_types=1);

// Ajuste estas credenciais conforme seu ambiente (ex.: XAMPP costuma usar
// usuário "root" e senha vazia por padrão).
const DB_HOST = 'localhost';
const DB_NAME = 'acme_digital';
const DB_USER = 'root';
const DB_PASS = '';

function getDbConnection(): PDO
{
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    return $pdo;
}

/**
 * Busca um usuário pelo e-mail usando prepared statement (protegido contra SQLi).
 */
function findUserByEmail(PDO $pdo, string $email): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();
    return $user ?: null;
}

/**
 * Cria um novo usuário usando prepared statement (protegido contra SQLi).
 */
function createUser(PDO $pdo, string $nome, string $email, string $senha): bool
{
    $stmt = $pdo->prepare(
        'INSERT INTO users (nome, email, senha_hash) VALUES (:nome, :email, :senha_hash)'
    );
    return $stmt->execute([
        ':nome' => $nome,
        ':email' => $email,
        ':senha_hash' => password_hash($senha, PASSWORD_BCRYPT),
    ]);
}
