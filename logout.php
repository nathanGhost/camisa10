<?php
require_once __DIR__ . '/session.php';

// Limpa todas as variáveis de sessão
$_SESSION = [];

// Destroi cookie de sessão se existir
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_unset();
session_destroy();

header('Location: index.php?msg=' . urlencode('Você saiu com sucesso.'));
exit;
