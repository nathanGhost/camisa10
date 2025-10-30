<?php
require '../config.php';
if(empty($_SESSION['admin_id'])) header('Location: login.php');
$id = (int)$_GET['id'];
$conn->query("DELETE FROM produto WHERE id=$id") or die($conn->error);
header('Location: index.php');
?>