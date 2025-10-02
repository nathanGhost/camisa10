<?php
// index.php - formulário de login
require_once __DIR__ . '/session.php';
if (isset($_SESSION['usuario'])) {
    header('Location: dashboard.php');
    exit;
}

function e($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
$msg = filter_input(INPUT_GET, 'msg', FILTER_SANITIZE_STRING);
$error = filter_input(INPUT_GET, 'error', FILTER_SANITIZE_STRING);
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Login - Loja de Camisas</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:Arial,Helvetica,sans-serif;max-width:600px;margin:30px auto;padding:10px}
    label{display:block;margin-top:10px}
    input{width:100%;padding:8px;margin-top:4px}
    button{margin-top:12px;padding:8px 12px}
  </style>
</head>
<body>
  <h1>Entrar</h1>
  <?php if ($msg): ?><p style="color:green"><?= e($msg) ?></p><?php endif; ?>
  <?php if ($error): ?><p style="color:red"><?= e($error) ?></p><?php endif; ?>
  <form action="autentica.php" method="post" autocomplete="off">
    <label for="email">E-mail</label>
    <input id="email" name="email" type="email" required>
    <label for="senha">Senha</label>
    <input id="senha" name="senha" type="password" required>
    <button type="submit">Entrar</button>
  </form>
  <p style="font-size:0.9em;margin-top:20px">
    Usuário de teste: <strong>teste@exemplo.com</strong><br>
    Senha: <strong>123456</strong><br>
    Observação: execute <code>seed_user.php</code> no navegador uma vez para inserir o usuário de teste.
  </p>
</body>
</html>
