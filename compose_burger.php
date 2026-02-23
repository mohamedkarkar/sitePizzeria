<?php
session_start();
require 'config.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) { header('Location: /pizzeria/index.php'); exit; }

$sauces = [
  'Mayonnaise','Ketchup','Moutarde','Burger','Fish','Tartare','Poivre',
  'Barbecue','Blanche','Curry','Andalouse','Pila','Algérienne','Harissa',
  'Samouraï','Chili thaï','Baconnaise','Brésil','Gruyère','Sauce salade'
];

$boissons = [
  'Coca-Cola',
  'Coca Zéro',
  'Fanta',
  'Sprite',
  'Oasis',
  'Ice Tea',
  'Eau'
];

$prixBase = (float)$produit['prix'];
$prixMenu = 3.0;
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/pizzeria/css/style.css?v=9999">

  <title>Burger - Menu</title>
  <style>
    .box{background:#fff;padding:14px;border-radius:12px}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:8px}
    .tag{font-weight:900;margin:10px 0 6px}
    .small{color:#555;font-size:14px}
    @media(max-width:600px){.grid{grid-template-columns:1fr}}
    select{padding:10px;border-radius:10px;border:1px solid #ddd;width:100%;max-width:420px;}
  </style>
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>


<div class="wrap">
   <div class="page-back">
    <a href="javascript:history.back()" class="back-btn">← Retour</a>
  </div>
  <h1><?= htmlspecialchars($produit['nom']) ?> — <?= number_format($prixBase, 2) ?> €</h1>

  <form class="box" method="post" action="/pizzeria/panier_burger.php">
    <input type="hidden" name="id_produit" value="<?= (int)$produit['id'] ?>">

    <!-- 1) MENU -->
    <div class="tag">1) Menu</div>
    <label style="display:block;margin-bottom:8px;">
      <input id="menuCheck" type="checkbox" name="menu" value="1">
      <b>Menu (+<?= number_format($prixMenu,2) ?>€)</b>
      <span class="small">— frites + boisson + sauce frites</span>
    </label>

    <!-- MENU OPTIONS (affichées seulement si menu) -->
    <div id="menuOptions" style="display:none;margin-top:10px;">
      <div class="tag">Sauce pour les frites (menu)</div>
      <select name="sauce_frites">
        <?php foreach ($sauces as $s): ?>
          <option value="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></option>
        <?php endforeach; ?>
      </select>

      <div class="tag" style="margin-top:12px;">Boisson (menu)</div>
      <select name="boisson">
        <?php foreach ($boissons as $b): ?>
          <option value="<?= htmlspecialchars($b) ?>"><?= htmlspecialchars($b) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <hr style="margin:14px 0;">

    <!-- 2) SAUCE BURGER -->
    <div class="tag">2) Sauce pour le burger (1 choix)</div>
    <div class="grid">
      <?php foreach ($sauces as $i => $s): ?>
        <label>
          <input type="radio" name="sauce_burger" required <?= $i===0 ? 'checked' : '' ?> value="<?= htmlspecialchars($s) ?>">
          <?= htmlspecialchars($s) ?>
        </label>
      <?php endforeach; ?>
    </div>

    <br>
    <button type="submit">Ajouter au panier</button>
    <p class="small" style="margin-top:10px;">
      Prix = <?= number_format($prixBase,2) ?>€ + (<?= number_format($prixMenu,2) ?>€ si menu)
    </p>
  </form>
</div>

<script>
  const menuCheck = document.getElementById('menuCheck');
  const menuOptions = document.getElementById('menuOptions');
  function toggleMenu() {
    menuOptions.style.display = menuCheck.checked ? 'block' : 'none';
  }
  menuCheck.addEventListener('change', toggleMenu);
  toggleMenu();
</script>

</body>
</html>
