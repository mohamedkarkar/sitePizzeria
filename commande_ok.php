<?php
session_start();
require 'config.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
  header("Location: /pizzeria/index.php");
  exit;
}

/* On lit chaque champ en fetchColumn => ça marche même si PDO est réglé bizarrement */
$stmt = $pdo->prepare("SELECT total FROM commandes WHERE id=?");
$stmt->execute([$id]);
$total = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT statut FROM commandes WHERE id=?");
$stmt->execute([$id]);
$statut = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT mode FROM commandes WHERE id=?");
$stmt->execute([$id]);
$mode = $stmt->fetchColumn();

/* Si l'id n'existe pas */
if ($total === false) {
  header("Location: /pizzeria/index.php");
  exit;
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Commande validée</title>
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>

<div class="wrap">
  <h1>✅ Merci !</h1>

  <div class="box">
    <p><b>Commande #<?= $id ?></b></p>
    <p>Total : <b><?= number_format((float)$total, 2) ?> €</b></p>
    <p>Statut : <b><?= htmlspecialchars((string)$statut) ?></b></p>
    <p>Mode : <b><?= htmlspecialchars((string)$mode) ?></b></p>
  </div>

  <p style="margin-top:12px;">
    <a class="btn btn-primary" href="/pizzeria/index.php">Retour à l’accueil</a>
  </p>
</div>

</body>
</html>
