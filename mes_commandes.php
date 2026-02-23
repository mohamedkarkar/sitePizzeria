<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: /pizzeria/login.php");
  exit;
}

$userId = (int)$_SESSION['user_id'];

// Commandes du client connecté
$stmt = $pdo->prepare("SELECT id, total, statut, mode, created_at
                       FROM commandes
                       WHERE user_id = ?
                       ORDER BY id DESC");
$stmt->execute([$userId]);
$commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mes commandes</title>
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>

<div class="wrap">
  <h1>Mes commandes</h1>

  <?php if (empty($commandes)): ?>
    <div class="box">
      Aucune commande trouvée pour ce compte.
    </div>
  <?php else: ?>

    <?php foreach ($commandes as $c): ?>
      <div class="panier-card" style="margin-bottom:12px;">
        <div class="panier-line">
          <div>
            <div class="panier-title">Commande #<?= (int)$c['id'] ?></div>
            <div class="panier-details">
              Statut : <b><?= htmlspecialchars($c['statut']) ?></b><br>
              Mode : <b><?= htmlspecialchars($c['mode']) ?></b><br>
              Date : <?= htmlspecialchars($c['created_at']) ?>
            </div>
          </div>
          <div class="panier-price"><?= number_format((float)$c['total'], 2) ?> €</div>
        </div>

        <?php
          // items de la commande
          $st2 = $pdo->prepare("SELECT nom, details, prix, quantite
                                FROM commande_items
                                WHERE commande_id = ?");
          $st2->execute([(int)$c['id']]);
          $items = $st2->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <?php if ($items): ?>
          <div class="badges" style="margin-top:12px;">
            <?php foreach ($items as $it): ?>
              <span class="badge">
                <?= htmlspecialchars($it['nom']) ?> x<?= (int)$it['quantite'] ?>
              </span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>

  <?php endif; ?>
</div>

</body>
</html>
