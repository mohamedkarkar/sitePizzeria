<?php
session_start();
require 'config.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) { header('Location: /pizzeria/index.php'); exit; }

$viandes = [
  'Poulet nature','Poulet tandoori','Poulet curry',
  'Steak','Merguez','Kefta','Tenders','Cordon bleu'
];

$sauces = [
  'Mayonnaise','Ketchup','Moutarde','Burger','Fish','Tartare','Poivre',
  'Barbecue','Blanche','Curry','Andalouse','Pila','Algérienne','Harissa',
  'Samouraï','Chili thaï','Baconnaise','Brésil','Gruyère','Sauce salade'
];

// Suppléments +2€ (viandes)
$supp2 = ['Blé','Poulet nature','Poulet tandoori','Poulet curry',
  'Steak','Merguez','Kefta','Tenders','Cordon bleu'];

// Suppléments +1€ (extras)
$supp1 = [
  'Cheddar','Chakchouka','Oeufs','Bacon',
  'Emmental','Kiri','Oignons frits','Cornichons'
];

$prixBase = (float)$produit['prix'];

/* ✅ Modifie cette ligne si ta box contient autre chose */
$compositionFixe = 'Box: frites + boisson';
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/pizzeria/css/style.css?v=9999">

  <title>Composer la box</title>
  <style>
    .box{background:#fff;padding:14px;border-radius:12px}
    .row{margin:12px 0}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:8px}
    .tag{font-weight:900;margin-bottom:6px}
    .small{color:#555;font-size:14px}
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
  <p><b>Composition :</b> <?= htmlspecialchars($compositionFixe) ?></p>

  <form class="box" method="post" action="/pizzeria/panier_box.php">
    <input type="hidden" name="id_produit" value="<?= (int)$produit['id'] ?>">

    <div class="row">
      <div class="tag">1) Viande (1 choix)</div>
      <div class="grid">
        <?php foreach($viandes as $i=>$v): ?>
          <label>
            <input type="radio" name="viande" required <?= $i===0?'checked':'' ?> value="<?= htmlspecialchars($v) ?>">
            <?= htmlspecialchars($v) ?>
          </label>
        <?php endforeach; ?>
      </div>
    </div>

    <hr>

    <div class="row">
      <div class="tag">2) Sauce (1 choix)</div>
      <div class="grid">
        <?php foreach($sauces as $i=>$s): ?>
          <label>
            <input type="radio" name="sauce" required <?= $i===0?'checked':'' ?> value="<?= htmlspecialchars($s) ?>">
            <?= htmlspecialchars($s) ?>
          </label>
        <?php endforeach; ?>
      </div>
    </div>

    <hr>

    <div class="row">
      <div class="tag">3) Suppléments +2€</div>
      <div class="grid">
        <?php foreach($supp2 as $s): ?>
          <label>
            <input type="checkbox" name="supp2[]" value="<?= htmlspecialchars($s) ?>">
            <?= htmlspecialchars($s) ?> <span class="small">(+2€)</span>
          </label>
        <?php endforeach; ?>
      </div>
    </div>

    <hr>

    <div class="row">
      <div class="tag">4) Suppléments +1€</div>
      <div class="grid">
        <?php foreach($supp1 as $s): ?>
          <label>
            <input type="checkbox" name="supp1[]" value="<?= htmlspecialchars($s) ?>">
            <?= htmlspecialchars($s) ?> <span class="small">(+1€)</span>
          </label>
        <?php endforeach; ?>
      </div>
    </div>

    <button type="submit">Ajouter au panier</button>
    <p class="small" style="margin-top:10px;">
      Prix = <?= number_format($prixBase,2) ?>€ + 2€×supp2 + 1€×supp1
    </p>
  </form>
</div>

</body>
</html>
