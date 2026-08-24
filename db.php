<?php
/*
 * Autores: Davi de Assis Fabricio e Vinicius Queiroz
 */

/**
 * db.php
 * ACME Digital - Camada de acesso ao banco de dados (SQLite via PDO)
 *
 * Usamos PDO com "prepared statements" (consultas parametrizadas) em TODAS
 * as operações que envolvem dados vindos do usuário. Essa é a principal
 * defesa contra SQL Injection: os valores nunca são concatenados diretamente
 * na string SQL, então mesmo que o usuário digite algo como
 *   ' OR '1'='1
 * esse texto é tratado como um valor literal de string, e não como código SQL.
 */

declare(strict_types=1);

function getDbConnection(): PDO
{
    $dbFile = __DIR__ . '/acme.sqlite';
    $isNew = !file_exists($dbFile);

    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    if ($isNew) {
        $pdo->exec(
            'CREATE TABLE users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nome TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                senha_hash TEXT NOT NULL,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP
            )'
        );

        // Usuário de demonstração para os testes automatizados (Selenium).
        // Login: admin@acme.com | Senha: Admin123!
        $stmt = $pdo->prepare(
            'INSERT INTO users (nome, email, senha_hash) VALUES (:nome, :email, :senha_hash)'
        );
        $stmt->execute([
            ':nome' => 'Administrador ACME',
            ':email' => 'admin@acme.com',
            ':senha_hash' => password_hash('Admin123!', PASSWORD_BCRYPT),
        ]);
    }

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
