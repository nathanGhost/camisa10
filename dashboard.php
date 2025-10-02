<?php
require_once __DIR__ . '/session.php';
// dashboard.php - página restrita
$perfis_permitidos = ['admin','user']; // permitir ambos
require_once __DIR__ . '/verifica_sessao.php';

function e($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
$usuario = $_SESSION['usuario'] ?? null;
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Dashboard - Loja de Camisas</title>
</head>
<body>
  <h1>Bem-vindo ao Dashboard</h1>
  <p>Logado como: <strong><?= e($usuario['email'] ?? '---') ?></strong> (perfil: <?= e($_SESSION['perfil'] ?? '') ?>)</p>
  <p><a href="logout.php">Sair</a></p>
</body>
</html>
