<?php
/*
 * Autores: Davi de Assis Fabricio e Vinicius Queiroz
 */

/**
 * security.php
 * ACME Digital - Funções auxiliares de segurança compartilhadas pelo backend.
 *
 * Estratégia de defesa em profundidade (defense in depth):
 *  1) Prepared statements (PDO) -> impedem SQL Injection de fato (db.php).
 *  2) htmlspecialchars() -> impede que HTML/JS malicioso seja renderizado (XSS).
 *  3) Filtro de padrões suspeitos -> camada extra para detectar tentativas
 *     óbvias de XSS/SQLi e responder de forma amigável ("input inválido"),
 *     sem vazar detalhes técnicos do sistema para um possível atacante.
 */

declare(strict_types=1);

/**
 * Verifica se um campo está vazio (considerando espaços em branco).
 */
function isEmptyField(?string $value): bool
{
    return trim((string)$value) === '';
}

/**
 * Sanitiza uma string para exibição segura em HTML (proteção contra XSS
 * na hora de reapresentar dados enviados pelo usuário).
 */
function sanitizeOutput(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Detecta padrões comuns de tentativa de XSS (tags <script>, atributos
 * "on*=", javascript:, iframe, etc.). Não é uma solução exaustiva sozinha,
 * mas soma-se ao htmlspecialchars() para reforçar a segurança.
 */
function containsXssAttempt(string $value): bool
{
    $patterns = [
        '/<\s*script/i',
        '/<\s*iframe/i',
        '/<\s*img[^>]+onerror/i',
        '/on\w+\s*=\s*["\']?/i', // onerror=, onload=, onclick=...
        '/javascript\s*:/i',
        '/<\s*svg/i',
        '/document\.cookie/i',
    ];

    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $value) === 1) {
            return true;
        }
    }
    return false;
}

/**
 * Detecta padrões comuns de tentativa de SQL Injection. Como já usamos
 * prepared statements, isso é uma camada EXTRA de detecção/alerta, não a
 * defesa principal.
 */
function containsSqlInjectionAttempt(string $value): bool
{
    $patterns = [
        '/(\')\s*(or|and)\s*(\')?\s*\d+\s*=\s*\d+/i', // ' or 1=1
        "/\\bunion\\b\\s+\\bselect\\b/i",
        '/\\bdrop\\s+table\\b/i',
        '/\\bdelete\\s+from\\b/i',
        '/\\binsert\\s+into\\b/i',
        '/--\s*$/',
        '/;\s*--/',
        '/\/\*.*\*\//',
    ];

    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $value) === 1) {
            return true;
        }
    }
    return false;
}

/**
 * Retorna true se o valor contém QUALQUER tentativa suspeita (XSS ou SQLi).
 */
function containsMaliciousInput(string $value): bool
{
    return containsXssAttempt($value) || containsSqlInjectionAttempt($value);
}

/**
 * Monta e envia uma resposta JSON padronizada, encerrando o script.
 *
 * @param string $status  'success' | 'error'
 * @param string $type    'success' | 'empty_fields' | 'invalid_credentials' |
 *                        'invalid_input' | 'duplicate_email' | 'server_error'
 * @param string $message Mensagem amigável para exibição no SweetAlert.
 */
function jsonResponse(string $status, string $type, string $message, array $extra = []): void
{
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array_merge([
        'status' => $status,
        'type' => $type,
        'message' => $message,
    ], $extra), JSON_UNESCAPED_UNICODE);
    exit;
}
