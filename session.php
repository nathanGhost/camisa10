<?php
// session.php - configura session cookie seguro e inicia sessão
// Inclua este arquivo EM TODAS as páginas que precisam de sessão, antes de qualquer saída.
$cookieParams = session_get_cookie_params();
$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
// Ajuste httponly e secure quando possível
session_set_cookie_params([
    'lifetime' => $cookieParams['lifetime'],
    'path' => $cookieParams['path'],
    'domain' => $cookieParams['domain'],
    'secure' => $secure,
    'httponly' => true,
    'samesite' => 'Lax'
]);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Função helper para escapar quando exibir valores
function e($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
