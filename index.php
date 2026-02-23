<?php
session_start();
require 'config.php';

$stmt = $pdo->query("SELECT DISTINCT categorie FROM produits ORDER BY categorie");
$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Ajout catégorie spéciale (pas forcément en BDD)
$categories[] = 'Compose ton sandwich';

// nettoie (évite catégories vides)
$categories = array_values(array_unique(array_filter(array_map('trim', $categories))));

$nbNormal  = !empty($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0;
$nbCompose = !empty($_SESSION['panier_compose']) ? count($_SESSION['panier_compose']) : 0;
$nbArticles = $nbNormal + $nbCompose;

$imgCat = [
  'Assiette' => 'cat_assiette.jpg',
  'Boissons' => 'cat_boissons.jpg',
  'Box' => 'cat_box.jpg',
  'Fries Bucket' => 'cat_friesbucket.jpg',
  'Frites maison' => 'cat_frites.jpg',
  'Burger' => 'cat_burger.jpg',
  'Tacos' => 'cat_tacos.jpg',
  'Tex Mex' => 'cat_texmex.jpg',
  'Compose ton sandwich' => 'cat_compose.jpg',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/pizzeria/css/style.css?v=9999">

  <title>H'Grill</title>
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>

<div class="wrap">
  <h1>Notre carte</h1>

  <div class="cats-grid">
    <?php foreach ($categories as $cat): ?>
      <?php
        $img = $imgCat[$cat] ?? 'cat_default.jpg';

        $link = ($cat === 'Compose ton sandwich')
          ? '/pizzeria/compose.php'
          : '/pizzeria/categorie.php?cat=' . urlencode($cat);
      ?>

      <a class="cat-card" href="<?= $link ?>">
        <div class="cat-img">
          <img src="/pizzeria/images/<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($cat) ?>">
        </div>
        <div class="cat-footer">
          <div class="cat-title"><?= htmlspecialchars($cat) ?></div>
          <div class="cat-btn">VOIR LES PRODUITS</div>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</div>

</body>
</html>
