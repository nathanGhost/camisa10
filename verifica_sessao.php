<?php
// verifica_sessao.php - guard para páginas restritas
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

// $perfis_permitidos: array de perfis que podem acessar a página atual.
// Se não fornecido, aceita qualquer usuário logado.
if (!isset($perfis_permitidos)) $perfis_permitidos = null;

if (!isset($_SESSION['usuario'])) {
    // Sessão ausente ou expirada
    $msg = 'Para acessar essa página é necessário fazer login.';
    header('Location: index.php?error=' . urlencode($msg));
    exit;
}

if ($perfis_permitidos !== null) {
    $perfil = $_SESSION['perfil'] ?? null;
    if (!in_array($perfil, (array)$perfis_permitidos, true)) {
        header('Location: sem_permissao.php');
        exit;
    }
}
