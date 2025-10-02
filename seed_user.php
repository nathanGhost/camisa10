<?php
// seed_user.php - executa inserção do usuário de teste
require_once __DIR__ . '/conexao.php';
$pdo = getPDO();

$email = 'teste@exemplo.com';
$senha = '123456';
$perfil = 'user';

// verificar se já existe
$stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = :email');
$stmt->execute([':email' => $email]);
if ($stmt->fetch()) {
    echo 'Usuário já existe.';
    exit;
}

$senha_hash = password_hash($senha, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO usuarios (email, senha_hash, perfil) VALUES (:email, :senha_hash, :perfil)');
$stmt->execute([':email'=>$email, ':senha_hash'=>$senha_hash, ':perfil'=>$perfil]);

echo 'Usuário criado com sucesso: ' . $email;
