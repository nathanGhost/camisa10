<?php
// autentica.php - valida credenciais e inicia sessão
session_start();
require_once __DIR__ . '/conexao.php';

// Proteção simples contra brute-force por sessão
if (!isset($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;
$MAX_ATTEMPTS = 5;

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$senha = filter_input(INPUT_POST, 'senha', FILTER_UNSAFE_RAW);

if (!$email || !$senha) {
    $err = 'Preencha e-mail e senha.';
    header('Location: index.php?error=' . urlencode($err));
    exit;
}

if ($_SESSION['login_attempts'] >= $MAX_ATTEMPTS) {
    $err = 'Número máximo de tentativas atingido. Aguarde e tente novamente.';
    header('Location: index.php?error=' . urlencode($err));
    exit;
}

try {
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT id, email, senha_hash, perfil FROM usuarios WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($senha, $user['senha_hash'])) {
        // Login válido
        // Regenerar ID de sessão para evitar fixation
        session_regenerate_id(true);

        // Normalizar dados de usuário na sessão (não salvar senha)
        $_SESSION['usuario'] = ['id' => $user['id'], 'email' => $user['email']];
        $_SESSION['perfil'] = $user['perfil'];
        // resetar contador de tentativas
        $_SESSION['login_attempts'] = 0;

        header('Location: dashboard.php');
        exit;
    } else {
        // Credenciais inválidas
        $_SESSION['login_attempts'] += 1;
        $remaining = $MAX_ATTEMPTS - $_SESSION['login_attempts'];
        if ($remaining <= 0) {
            $msg = 'Número máximo de tentativas atingido. Aguarde e tente novamente.';
        } else {
            $msg = 'Credenciais inválidas. Tentativas restantes: ' . $remaining . '.';
        }
        header('Location: index.php?error=' . urlencode($msg));
        exit;
    }
} catch (Exception $e) {
    // Não expor detalhes em produção
    $err = 'Erro no servidor. Verifique a configuração do banco.';
    header('Location: index.php?error=' . urlencode($err));
    exit;
}
