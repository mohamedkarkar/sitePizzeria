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

// Suppléments à +2€
$supplements2 = $viandes;

// Suppléments à +1€
$supplements1 = [
  'Cheddar','Chakchouka','Oeufs','Bacon',
  'Emmental','Kiri','Oignons frits','Cornichons'
];

$prixBase = (float)$produit['prix'];
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="/pizzeria/css/style.css?v=9999">

<title>Composer assiette</title>
<style>
.box{background:#fff;padding:14px;border-radius:12px}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.row{margin:12px 0}
.tag{font-weight:900}
.small{font-size:14px;color:#555}
@media(max-width:600px){.grid{grid-template-columns:1fr}}
</style>
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>


<div class="wrap">
   <div class="page-back">
    <a href="javascript:history.back()" class="back-btn">← Retour</a>
  </div>
<h1><?= htmlspecialchars($produit['nom']) ?> — <?= number_format($prixBase,2) ?> €</h1>
<p><b>Base :</b> Frites maison + salade composée + blé</p>

<form class="box" method="post" action="/pizzeria/panier_assiette.php">
<input type="hidden" name="id_produit" value="<?= (int)$produit['id'] ?>">

<div class="row">
<div class="tag">1) Viande (1 choix)</div>
<div class="grid">
<?php foreach($viandes as $i=>$v): ?>
<label>
<input type="radio" name="viande" required <?= $i===0?'checked':'' ?> value="<?= $v ?>">
<?= $v ?>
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
<input type="radio" name="sauce" required <?= $i===0?'checked':'' ?> value="<?= $s ?>">
<?= $s ?>
</label>
<?php endforeach; ?>
</div>
</div>

<hr>

<div class="row">
<div class="tag">3) Suppléments Viandes (+2€)</div>
<div class="grid">
<?php foreach($supplements2 as $s): ?>
<label>
<input type="checkbox" name="supp2[]" value="<?= $s ?>">
<?= $s ?> (+2€)
</label>
<?php endforeach; ?>
</div>
</div>

<hr>

<div class="row">
<div class="tag">4) Suppléments (+1€)</div>
<div class="grid">
<?php foreach($supplements1 as $s): ?>
<label>
<input type="checkbox" name="supp1[]" value="<?= $s ?>">
<?= $s ?> (+1€)
</label>
<?php endforeach; ?>
</div>
</div>

<button type="submit">Ajouter au panier</button>

<p class="small">
Prix = <?= number_format($prixBase,2) ?>€ + 2€×suppléments viande + 1€×extras
</p>

</form>
</div>
</body>
</html>
