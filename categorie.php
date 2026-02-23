<?php
session_start();
require 'config.php';

$cat  = $_GET['cat'] ?? '';
$base = $_GET['base'] ?? '';

// Nettoyage (espaces, doubles espaces)
$cat  = trim($cat);
$cat  = preg_replace('/\s+/', ' ', $cat);

$base = trim($base);
$base = preg_replace('/\s+/', ' ', $base);

if ($cat === '') {
  header('Location: /pizzeria/index.php');
  exit;
}

$nbNormal  = !empty($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0;
$nbCompose = !empty($_SESSION['panier_compose']) ? count($_SESSION['panier_compose']) : 0;
$nbArticles = $nbNormal + $nbCompose;

// --- Requête (filtre base si présent) ---
if ($base !== '') {
  $stmt = $pdo->prepare("
    SELECT *
    FROM produits
    WHERE TRIM(categorie) = ?
      AND nom LIKE ?
    ORDER BY nom
  ");
  // Exemple nom: "Compose ton sandwich - Miche"
  $stmt->execute([$cat, '%- ' . $base . '%']);
} else {
  $stmt = $pdo->prepare("
    SELECT *
    FROM produits
    WHERE TRIM(categorie) = ?
    ORDER BY nom
  ");
  $stmt->execute([$cat]);
}

$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/pizzeria/css/style.css?v=9999">

  <title><?= htmlspecialchars($cat) ?></title>
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>


<div class="wrap">
   <div class="page-back">
    <a href="javascript:history.back()" class="back-btn">← Retour</a>
  </div>

  <h1>
    <?= htmlspecialchars($cat) ?>
    <?php if ($base !== ''): ?> - <?= htmlspecialchars($base) ?><?php endif; ?>
  </h1>

  <?php if (empty($produits)): ?>
    <p>Aucun produit trouvé.</p>

    <!-- DEBUG : à enlever après -->
    <p style="color:#777">
      DEBUG cat="<?= htmlspecialchars($cat) ?>" (<?= strlen($cat) ?>)
      <?php if ($base !== ''): ?> | base="<?= htmlspecialchars($base) ?>"<?php endif; ?>
    </p>
  <?php endif; ?>

  <?php foreach ($produits as $produit): ?>
    <div class="produit-ligne">

      <div class="produit-texte">
        <h3><?= htmlspecialchars($produit['nom']) ?></h3>
        <p><?= htmlspecialchars($produit['description'] ?? '') ?></p>
        <p class="prix"><?= htmlspecialchars($produit['prix']) ?> €</p>

        <?php if ($cat === 'Assiette'): ?>
  <a class="cat-btn" href="/pizzeria/compose_assiette.php?id=<?= (int)$produit['id'] ?>">CHOISIR LA VIANDE</a>

<?php elseif ($cat === 'Box'): ?>
  <a class="cat-btn" href="/pizzeria/compose_box.php?id=<?= (int)$produit['id'] ?>">COMPOSER LA BOX</a>

<?php elseif ($cat === 'Burger'): ?>
  <a class="cat-btn" href="/pizzeria/compose_burger.php?id=<?= (int)$produit['id'] ?>">CHOISIR LA SAUCE</a>

  <?php elseif ($cat === 'Fries Bucket'): ?>
  <a class="cat-btn" href="/pizzeria/compose_fries_bucket.php?id=<?= (int)$produit['id'] ?>">
    CHOISIR LA VIANDE
  </a>

  <?php elseif ($cat === 'Tacos'): ?>
  <a class="cat-btn" href="/pizzeria/compose_tacos.php?id=<?= (int)$produit['id'] ?>">
    COMPOSER
  </a>


<?php else: ?>
  <form method="post" action="/pizzeria/panier.php">
    <input type="hidden" name="id_produit" value="<?= (int)$produit['id'] ?>">
    <button type="submit">Ajouter</button>
  </form>
<?php endif; ?>


      </div>

      <?php if (!empty($produit['image'])): ?>
        <div class="produit-image">
          <img src="/pizzeria/images/<?= htmlspecialchars($produit['image']) ?>" alt="">
        </div>
      <?php endif; ?>

    </div>
  <?php endforeach; ?>

</div>

</body>
</html>
