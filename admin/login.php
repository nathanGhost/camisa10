<?php
require '../config.php';
if(isset($_POST['email'])){
  $email = $conn->real_escape_string($_POST['email']);
  $senha = md5($_POST['senha']);
  $r = $conn->query("SELECT * FROM admin WHERE email='$email' AND senha='$senha'")->fetch_assoc();
  if($r){
    $_SESSION['admin_id'] = $r['id'];
    header('Location: index.php'); exit;
  } else $error = 'Credenciais inválidas';
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Login Admin</title></head><body>
  <h2>Login Administrador</h2>
  <?php if(!empty($error)) echo '<p style="color:red">'.htmlspecialchars($error).'</p>'; ?>
  <form method="post">
    <label>Email:<br><input type="email" name="email" required></label><br><br>
    <label>Senha:<br><input type="password" name="senha" required></label><br><br>
    <button type="submit">Entrar</button>
  </form>
</body></html>