<?php
session_start();

$nbNormal  = !empty($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0;
$nbCompose = !empty($_SESSION['panier_compose']) ? count($_SESSION['panier_compose']) : 0;
$nbArticles = $nbNormal + $nbCompose;
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/pizzeria/css/style.css?v=9999">

  <title>Compose ton sandwich</title>
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>

<div class="wrap">
   <div class="page-back">
    <a href="javascript:history.back()" class="back-btn">← Retour</a>
  </div>
  <h1>Compose ton sandwich</h1>

  <div class="cats-grid">

    <a class="cat-card" href="/pizzeria/compose_sandwich.php?base=Tacos">
      <div class="cat-img"><img src="/pizzeria/images/compose_tacos.jpg" alt="Tacos"></div>
      <div class="cat-footer">
        <div class="cat-title">TACOS</div>
        <div class="cat-btn">8 €</div>
      </div>
    </a>

    <a class="cat-card" href="/pizzeria/compose_sandwich.php?base=Miche">
      <div class="cat-img"><img src="/pizzeria/images/compose_miche.jpg" alt="Miche"></div>
      <div class="cat-footer">
        <div class="cat-title">MICHE</div>
        <div class="cat-btn">8 €</div>
      </div>
    </a>

    <a class="cat-card" href="/pizzeria/compose_sandwich.php?base=Baguette">
      <div class="cat-img"><img src="/pizzeria/images/compose_baguette.jpg" alt="Baguette"></div>
      <div class="cat-footer">
        <div class="cat-title">BAGUETTE</div>
        <div class="cat-btn">8 €</div>
      </div>
    </a>

  </div>
</div>

</body>
</html>
