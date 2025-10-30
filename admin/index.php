<?php
require '../config.php';
if(empty($_SESSION['admin_id'])) header('Location: login.php');
$produtos = $conn->query('SELECT * FROM produto ORDER BY id DESC');
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin - Produtos</title></head><body>
  <h2>Área Admin</h2>
  <p><a href="create.php">Novo Produto</a> | <a href="logout.php">Sair</a></p>
  <table border="1" cellpadding="6" cellspacing="0">
    <tr><th>ID</th><th>Nome</th><th>Tamanho</th><th>Preço</th><th>Estoque</th><th>Ações</th></tr>
    <?php while($p=$produtos->fetch_assoc()): ?>
      <tr>
        <td><?php echo $p['id']; ?></td>
        <td><?php echo htmlspecialchars($p['nome']); ?></td>
        <td><?php echo $p['tamanho']; ?></td>
        <td>R$ <?php echo number_format($p['preco'],2,',','.'); ?></td>
        <td><?php echo $p['estoque']; ?></td>
        <td>
          <a href="edit.php?id=<?php echo $p['id']; ?>">Editar</a> |
          <a href="delete.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Confirma?')">Excluir</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</body></html>