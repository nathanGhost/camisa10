<?php
require '../config.php';
if(empty($_SESSION['admin_id'])) header('Location: login.php');
$id = (int)$_GET['id'];
$p = $conn->query("SELECT * FROM produto WHERE id=$id")->fetch_assoc();
if(!$p) die('Produto não existe');
if($_SERVER['REQUEST_METHOD']==='POST'){
  $nome = $conn->real_escape_string($_POST['nome']);
  $tamanho = $conn->real_escape_string($_POST['tamanho']);
  $descricao = $conn->real_escape_string($_POST['descricao']);
  $preco = (float)$_POST['preco'];
  $estoque = (int)$_POST['estoque'];
  $conn->query("UPDATE produto SET nome='$nome', tamanho='$tamanho', descricao='$descricao', preco=$preco, estoque=$estoque WHERE id=$id") or die($conn->error);
  header('Location: index.php'); exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Editar</title></head><body>
  <h3>Editar Produto</h3>
  <form method="post">
    <label>Nome:<br><input name="nome" value="<?php echo htmlspecialchars($p['nome']); ?>" required></label><br><br>
    <label>Tamanho:<br><input name="tamanho" value="<?php echo $p['tamanho']; ?>" required></label><br><br>
    <label>Descrição:<br><textarea name="descricao"><?php echo htmlspecialchars($p['descricao']); ?></textarea></label><br><br>
    <label>Preço:<br><input name="preco" value="<?php echo $p['preco']; ?>" required></label><br><br>
    <label>Estoque:<br><input name="estoque" value="<?php echo $p['estoque']; ?>" required></label><br><br>
    <button>Salvar</button>
  </form>
</body></html>