<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/conexao.php';

// Limite de tentativas por sessão/IP
$MAX_ATTEMPTS = 5;
$LOCKOUT_MINUTES = 15;

if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['login_lock_until'] = null;
}

if (!empty($_SESSION['login_lock_until']) && time() < $_SESSION['login_lock_until']) {
    $wait = ceil( ($_SESSION['login_lock_until'] - time()) / 60 );
    header('Location: index.php?error=' . urlencode("Bloqueado por tentativas falhas. Tente novamente em {$wait} minuto(s)."));
    exit;
}

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$senha = $_POST['senha'] ?? '';

if (!$email || !$senha) {
    header('Location: index.php?error=' . urlencode('Informe e-mail e senha.'));
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT id, email, senha_hash, perfil FROM usuarios WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($senha, $user['senha_hash'])) {
        // sucesso: limpar contador e iniciar sessão
        $_SESSION['login_attempts'] = 0;
        $_SESSION['login_lock_until'] = null;

        // Dados mínimos de sessão
        session_regenerate_id(true);
        $_SESSION['usuario'] = $user['email'];
        $_SESSION['perfil'] = $user['perfil'];
        header('Location: dashboard.php');
        exit;
    } else {
        // falha: incrementar tentativas
        $_SESSION['login_attempts'] += 1;
        if ($_SESSION['login_attempts'] >= $MAX_ATTEMPTS) {
            $_SESSION['login_lock_until'] = time() + ($LOCKOUT_MINUTES * 60);
            header('Location: index.php?error=' . urlencode('Máximas tentativas atingidas. Tente novamente mais tarde.'));
            exit;
        } else {
            $rest = $MAX_ATTEMPTS - $_SESSION['login_attempts'];
            header('Location: index.php?error=' . urlencode("Credenciais inválidas. Restam {$rest} tentativa(s)."));
            exit;
        }
    }
} catch (Exception $e) {
    // Erro de sistema (não expor detalhes)
    header('Location: index.php?error=' . urlencode('Erro no servidor. Tente novamente mais tarde.'));
    exit;
}
