<?php
require '../config.php';
if(empty($_SESSION['admin_id'])) header('Location: login.php');
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $nome = $conn->real_escape_string($_POST['nome']);
  $tamanho = $conn->real_escape_string($_POST['tamanho']);
  $descricao = $conn->real_escape_string($_POST['descricao']);
  $preco = (float)$_POST['preco'];
  $estoque = (int)$_POST['estoque'];
  $conn->query("INSERT INTO produto (nome,tamanho,descricao,preco,estoque) VALUES ('$nome','$tamanho','$descricao',$preco,$estoque)") or die($conn->error);
  header('Location: index.php'); exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Novo Produto</title></head><body>
  <h3>Novo Produto</h3>
  <form method="post">
    <label>Nome:<br><input name="nome" required></label><br><br>
    <label>Tamanho:<br><input name="tamanho" required></label><br><br>
    <label>Descrição:<br><textarea name="descricao"></textarea></label><br><br>
    <label>Preço:<br><input name="preco" required></label><br><br>
    <label>Estoque:<br><input name="estoque" required></label><br><br>
    <button>Criar</button>
  </form>
</body></html>