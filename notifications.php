<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location:/pizzeria/login.php"); exit; }

$uid = (int)$_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT id, message, is_read, created_at FROM notifications WHERE user_id=? ORDER BY id DESC");
$stmt->execute([$uid]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// marquer tout comme lu
$pdo->prepare("UPDATE notifications SET is_read=1 WHERE user_id=?")->execute([$uid]);
?>
<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Notifications</title></head><body>
<?php include __DIR__.'/partials/header.php'; ?>
<div class="wrap">
  <h1>🔔 Notifications</h1>
  <?php if(!$rows): ?>
    <div class="box">Aucune notification.</div>
  <?php else: ?>
    <?php foreach($rows as $n): ?>
      <div class="panier-card" style="margin-bottom:10px;">
        <div class="panier-title"><?= htmlspecialchars($n['message']) ?></div>
        <div class="panier-details"><?= htmlspecialchars($n['created_at']) ?></div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
</body></html>
