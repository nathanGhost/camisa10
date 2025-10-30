<?php
// logout.php - encerra a sessão
session_start();
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}
session_unset();
session_destroy();
header('Location: index.php?msg=' . urlencode('Você foi desconectado.'));
exit;
