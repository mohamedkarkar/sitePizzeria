<?php
session_start();
require 'config.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) { header('Location: /pizzeria/index.php'); exit; }

$viandes = [
  'Poulet nature',
  'Poulet tandoori',
  'Poulet curry',
  'Steak',
  'Merguez',
  'Kefta',
  'Tenders',
  'Cordon bleu'
];

$nbNormal  = !empty($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0;
$nbCompose = !empty($_SESSION['panier_compose']) ? count($_SESSION['panier_compose']) : 0;
$nbArticles = $nbNormal + $nbCompose;

$prixBase = (float)$produit['prix'];
$accompagnement = 'Frites maison + cheddar + sauce gruyère + oignons crispy';
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/pizzeria/css/style.css?v=9999">

  <title>Composer Fries Bucket</title>
  <style>
    .box{background:#fff;padding:14px;border-radius:12px}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:8px}
    .tag{font-weight:900;margin-bottom:6px}
    @media(max-width:600px){.grid{grid-template-columns:1fr}}
  </style>
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>


<div class="wrap">
   <div class="page-back">
    <a href="javascript:history.back()" class="back-btn">← Retour</a>
  </div>
  <h1><?= htmlspecialchars($produit['nom']) ?> — <?= number_format($prixBase, 2) ?> €</h1>
  <p><b>Accompagnement :</b> <?= htmlspecialchars($accompagnement) ?></p>

  <form class="box" method="post" action="/pizzeria/panier_fries_bucket.php">
    <input type="hidden" name="id_produit" value="<?= (int)$produit['id'] ?>">

    <div class="tag">Choisir la viande (1 choix)</div>
    <div class="grid">
      <?php foreach ($viandes as $i => $v): ?>
        <label>
          <input type="radio" name="viande" required <?= $i===0 ? 'checked' : '' ?> value="<?= htmlspecialchars($v) ?>">
          <?= htmlspecialchars($v) ?>
        </label>
      <?php endforeach; ?>
    </div>

    <br>
    <button type="submit">Ajouter au panier</button>
  </form>
</div>

</body>
</html>
