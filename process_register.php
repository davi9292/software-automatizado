<?php
/*
 * Autores: Davi de Assis Fabricio e Vinicius Queiroz
 */

/**
 * process_register.php
 * ACME Digital - Endpoint de cadastro de novos usuários.
 * Responde sempre em JSON: { status, type, message }
 */

declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/security.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse('error', 'server_error', 'Método não permitido.');
}

$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';
$confirmarSenha = $_POST['confirmar_senha'] ?? '';

// 1) Campos vazios.
if (isEmptyField($nome) || isEmptyField($email) || isEmptyField($senha) || isEmptyField($confirmarSenha)) {
    jsonResponse('error', 'empty_fields', 'Preencha todos os campos antes de continuar.');
}

// 2) Detecção de XSS / SQL Injection.
foreach ([$nome, $email, $senha] as $campo) {
    if (containsMaliciousInput($campo)) {
        jsonResponse('error', 'invalid_input', 'Input inválido detectado. Tente novamente.');
    }
}

// 3) Formato de e-mail válido.
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse('error', 'invalid_input', 'Input inválido detectado. Tente novamente.');
}

// 4) Confirmação de senha e tamanho mínimo.
if ($senha !== $confirmarSenha) {
    jsonResponse('error', 'invalid_input', 'As senhas não coincidem.');
}
if (strlen($senha) < 6) {
    jsonResponse('error', 'invalid_input', 'A senha deve ter pelo menos 6 caracteres.');
}

try {
    $pdo = getDbConnection();

    if (findUserByEmail($pdo, $email) !== null) {
        jsonResponse('error', 'duplicate_email', 'Este e-mail já está cadastrado.');
    }

    // password_hash() + prepared statement (db.php) -> nunca guardamos senha em texto puro
    // nem concatenamos valores diretamente em SQL.
    createUser($pdo, $nome, $email, $senha);

    jsonResponse('success', 'success', 'Cadastro realizado com sucesso! Você já pode fazer login.');
} catch (Throwable $e) {
    jsonResponse('error', 'server_error', 'Erro interno ao processar o cadastro.');
}
