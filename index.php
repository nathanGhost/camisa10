<?php
require 'config.php';
$result = $conn->query('SELECT * FROM produto ORDER BY criado_em DESC');
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Camisa 10 - Catálogo</title>
  <style>
    body{font-family: Arial; max-width:900px;margin:20px auto}
    .prod{border:1px solid #ddd;padding:12px;margin:8px 0;display:flex;justify-content:space-between;align-items:center}
    .right{width:40%}
    a.button{background:#0b79d0;padding:8px 12px;color:#fff;text-decoration:none;border-radius:6px}
  </style>
</head>
<body>
  <h1>Camisa 10</h1>
  <p><a href="admin/login.php" class="button">Área Admin</a></p>
  <?php while($p = $result->fetch_assoc()): ?>
    <div class="prod">
      <div>
        <h3><?php echo htmlspecialchars($p['nome']); ?> (<?php echo $p['tamanho']; ?>)</h3>
        <p><?php echo nl2br(htmlspecialchars($p['descricao'])); ?></p>
        <small>Estoque: <?php echo $p['estoque']; ?> — R$ <?php echo number_format($p['preco'],2,',','.'); ?></small>
      </div>
      <div class="right">
        <?php if($p['imagem']): ?>
          <img src="<?php echo htmlspecialchars($p['imagem']); ?>" alt="" style="max-width:120px">
        <?php endif; ?>
      </div>
    </div>
  <?php endwhile; ?>
</body>
</html>