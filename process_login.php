<?php
/*
 * Autores: Davi de Assis Fabricio e Vinicius Queiroz
 */

/**
 * process_login.php
 * ACME Digital - Endpoint de autenticação.
 * Responde sempre em JSON: { status, type, message }
 */

declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/security.php';

// Aceita apenas POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse('error', 'server_error', 'Método não permitido.');
}

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

// 1) Validação de campos vazios.
if (isEmptyField($email) || isEmptyField($senha)) {
    jsonResponse('error', 'empty_fields', 'Preencha e-mail e senha antes de continuar.');
}

// 2) Detecção de tentativas de XSS / SQL Injection nos campos recebidos.
//    (Camada extra de defesa; a defesa "real" contra SQLi é o prepared
//    statement em db.php, e contra XSS é o htmlspecialchars/escape na saída.)
if (containsMaliciousInput($email) || containsMaliciousInput($senha)) {
    jsonResponse('error', 'invalid_input', 'Input inválido detectado. Tente novamente.');
}

// 3) Validação básica de formato de e-mail.
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse('error', 'invalid_input', 'Input inválido detectado. Tente novamente.');
}

try {
    $pdo = getDbConnection();
    $user = findUserByEmail($pdo, $email); // prepared statement -> protegido contra SQLi

    if ($user === null || !password_verify($senha, $user['senha_hash'])) {
        // Mensagem genérica: não revela se o erro foi no e-mail ou na senha.
        jsonResponse('error', 'invalid_credentials', 'E-mail ou senha inválidos.');
    }

    // Sucesso: nunca devolvemos o hash da senha, só dados seguros para exibição.
    jsonResponse('success', 'success', 'Login realizado com sucesso! Bem-vindo(a), ' . sanitizeOutput($user['nome']) . '.', [
        'nome' => sanitizeOutput($user['nome']),
    ]);
} catch (Throwable $e) {
    jsonResponse('error', 'server_error', 'Erro interno ao processar o login.');
}
