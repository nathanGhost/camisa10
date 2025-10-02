<?php
// verifica_sessao.php - guard reutilizável
require_once __DIR__ . '/session.php';

// Se a página que requisita definir $perfil_exigido, será verificado
// Exemplo no topo de um arquivo restrito:
// <?php $perfil_exigido = 'admin'; require_once 'verifica_sessao.php'; ?>

if (!isset($_SESSION['usuario'])) {
    // sessão ausente ou expirada
    header('Location: index.php?msg=' . urlencode('Sessão ausente. Faça login por favor.'));
    exit;
}

if (isset($perfil_exigido) && is_string($perfil_exigido)) {
    if (!isset($_SESSION['perfil']) || $_SESSION['perfil'] !== $perfil_exigido) {
        header('Location: sem_permissao.php');
        exit;
    }
}
