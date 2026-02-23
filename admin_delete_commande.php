<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
  header("Location: /pizzeria/login.php");
  exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
  $stmt = $pdo->prepare("DELETE FROM commandes WHERE id=?");
  $stmt->execute([$id]); // commande_items supprimés grâce au ON DELETE CASCADE
}

header("Location: /pizzeria/admin.php");
exit;
