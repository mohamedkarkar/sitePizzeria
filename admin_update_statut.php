<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
  header("Location: /pizzeria/login.php");
  exit;
}

$id = (int)($_POST['id'] ?? 0);
$statut = $_POST['statut'] ?? 'reçue';

$ok = ['reçue','en_preparation','prete','livree','annulee'];
if ($id <= 0 || !in_array($statut, $ok, true)) {
  header("Location: /pizzeria/admin.php");
  exit;
}

// 1) update statut
$stmt = $pdo->prepare("UPDATE commandes SET statut=? WHERE id=?");
$stmt->execute([$statut, $id]);

// 2) notif client (si la commande a un user_id)
$st = $pdo->prepare("SELECT user_id FROM commandes WHERE id=?");
$st->execute([$id]);
$uid = $st->fetchColumn();

if (!empty($uid)) {
  $msg = "Commande #$id : statut = $statut";
  $ins = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
  $ins->execute([(int)$uid, $msg]);
}

header("Location: /pizzeria/admin.php");
exit;
