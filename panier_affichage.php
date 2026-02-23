<?php
session_start();
require 'config.php';

// Panier "normal" (id => quantité)
$panier = $_SESSION['panier'] ?? [];

// Panier "composé" (liste d'items)
$panierCompose = $_SESSION['panier_compose'] ?? [];

$total = 0.0;
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/pizzeria/css/style.css?v=9999">
  <title>Panier</title>
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>

<div class="wrap">
   <div class="page-back">
    <a href="javascript:history.back()" class="back-btn">← Retour</a>
  </div>
  <h1>Votre panier</h1>

  <?php if (empty($panier) && empty($panierCompose)): ?>
    <p style="background:rgba(255,255,255,.95);color:#111;padding:14px;border-radius:14px;">
      Votre panier est vide
    </p>
  <?php else: ?>

    <!-- ✅ PANIER NORMAL -->
    <?php if (!empty($panier)): ?>
      <h2>Produits</h2>

      <div class="panier-section">
        <?php foreach ($panier as $id => $quantite): ?>
          <?php
            $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
            $stmt->execute([(int)$id]);
            $produit = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$produit) continue;

            $qte = (int)$quantite;
            $prixUnit = (float)$produit['prix'];
            $sousTotal = $prixUnit * $qte;
            $total += $sousTotal;
          ?>

          <div class="panier-card">
            <div class="panier-line">
              <div>
                <div class="panier-title"><?= htmlspecialchars($produit['nom']) ?></div>

                <div class="badges">
                  <span class="badge">Qté : <?= $qte ?></span>
                  <span class="badge">PU : <?= number_format($prixUnit, 2) ?> €</span>
                </div>
              </div>

              <div class="panier-price"><?= number_format($sousTotal, 2) ?> €</div>
            </div>


             <div class="panier-actions">
  <a class="btn btn-primary" href="/pizzeria/panier_moins.php?id=<?= (int)$id ?>">−</a>

  <span class="badge">Qté : <?= (int)$quantite ?></span>

  <a class="btn btn-primary" href="/pizzeria/panier_plus.php?id=<?= (int)$id ?>">+</a>

  <a class="btn btn-danger" href="/pizzeria/supprimer.php?id=<?= (int)$id ?>">
    ✖ Supprimer
  </a>
</div>


        <?php endforeach; ?>
      
    <?php endif; ?>

    <!-- ✅ PANIER COMPOSÉ -->
    <?php if (!empty($panierCompose)): ?>
      <h2>Produits composés</h2>

      <div class="panier-section">
        <?php foreach ($panierCompose as $index => $item): ?>
          <?php
            $nom = $item['nom'] ?? 'Produit composé';
            $prix = (float)($item['prix'] ?? 0);
            $details = trim($item['details'] ?? '');
            $total += $prix;
          ?>

          <div class="panier-card">
            <div class="panier-line">
              <div>
                <div class="panier-title"><?= htmlspecialchars($nom) ?></div>

                <?php if ($details !== ''): ?>
                  <div class="panier-details"><?= htmlspecialchars($details) ?></div>
                <?php else: ?>
                  <div class="panier-details">—</div>
                <?php endif; ?>
              </div>

              <div class="panier-price"><?= number_format($prix, 2) ?> €</div>
            </div>

            <div class="panier-actions">
              <a class="btn btn-danger" href="/pizzeria/supprimer_compose.php?i=<?= (int)$index ?>">✖ Supprimer</a>
            </div>
          </div>

        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- TOTAL + CTA -->
    <div class="total-bar">
      <strong>Total : <?= number_format($total, 2) ?> €</strong>
      <a class="btn btn-primary" href="/pizzeria/commande.php">✅ Passer commande</a>
    </div>

  <?php endif; ?>
</div>

</body>
</html>
