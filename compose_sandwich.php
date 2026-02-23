<?php
session_start();

$base = $_GET['base'] ?? '';
$base = preg_replace('/\s+/', ' ', trim($base));

$basesOK = ['Miche', 'Tacos', 'Baguette'];
if (!in_array($base, $basesOK, true)) {
  header('Location: /pizzeria/compose.php');
  exit;
}

$nbNormal  = !empty($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0;
$nbCompose = !empty($_SESSION['panier_compose']) ? count($_SESSION['panier_compose']) : 0;
$nbArticles = $nbNormal + $nbCompose;

$prixBase = 8.0;
$prixMenu = 3.0;

$sauces = [
  'Mayonnaise','Ketchup','Moutarde','Burger','Fish','Tartare','Poivre',
  'Barbecue','Blanche','Curry','Andalouse','Pila','Algérienne','Harissa',
  'Samouraï','Chili thaï','Baconnaise','Brésil','Gruyère','Sauce salade'
];

$boissons = [
  'Coca-Cola','Coca Zéro','Fanta','Sprite','Oasis','Ice Tea','Eau'
];

// Suppléments +2€
$supp2 = [
  'Poulet nature','Poulet tandoori','Poulet curry',
  'Steak','Merguez','Kefta','Tenders','Cordon bleu'
];

// Suppléments +1€
$supp1 = [
  'Cheddar','Chakchouka','Oeufs','Bacon','Emmental','Kiri','Oignons frits','Cornichons'
];
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/pizzeria/css/style.css?v=9999">

  <title>Composer - <?= htmlspecialchars($base) ?></title>
  <style>
    .box{background:#fff;padding:14px;border-radius:12px}
    .row{margin:12px 0}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:8px}
    .tag{font-weight:900;margin-bottom:6px}
    .small{color:#555;font-size:14px}
    .hidden{display:none}
    select{padding:10px;border-radius:10px;border:1px solid #ddd;width:100%;max-width:520px;}
    @media(max-width:600px){.grid{grid-template-columns:1fr}}
  </style>
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>


<div class="wrap">
   <div class="page-back">
    <a href="javascript:history.back()" class="back-btn">← Retour</a>
  </div>
  <h1>Compose ton sandwich — <?= htmlspecialchars($base) ?> (<?= number_format($prixBase,2) ?> €)</h1>

  <form class="box" method="post" action="/pizzeria/panier_sandwich.php">
    <input type="hidden" name="base" value="<?= htmlspecialchars($base) ?>">

    <div class="row">
      <div class="tag">1) Menu</div>
      <label style="display:block;margin-bottom:8px;">
        <input id="menuChk" type="checkbox" name="menu" value="1">
        <b>Menu (+<?= number_format($prixMenu,2) ?>€)</b>
        <span class="small">— frites + boisson + sauce frites</span>
      </label>

      <div id="menuPart" class="hidden">
        <div class="tag">Sauce frites (menu)</div>
        <select name="sauce_frites" id="sauce_frites">
          <?php foreach ($sauces as $s): ?>
            <option value="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></option>
          <?php endforeach; ?>
        </select>

        <div class="tag" style="margin-top:12px;">Boisson (menu)</div>
        <select name="boisson" id="boisson">
          <?php foreach ($boissons as $b): ?>
            <option value="<?= htmlspecialchars($b) ?>"><?= htmlspecialchars($b) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <hr>

    <div class="row">
      <div class="tag">2) Sauce sandwich (max 2)</div>
      <div class="small">Choisis 1 sauce, et si tu veux 2 sauces choisis une 2e différente.</div>

      <div style="margin-top:10px;">
        <label><b>Sauce 1 (obligatoire)</b></label><br>
        <select name="sauce1" required>
          <?php foreach ($sauces as $s): ?>
            <option value="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div style="margin-top:10px;">
        <label><b>Sauce 2 (optionnel)</b></label><br>
        <select name="sauce2">
          <option value="">— Aucune —</option>
          <?php foreach ($sauces as $s): ?>
            <option value="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <hr>

    <div class="row">
      <div class="tag">3) Suppléments +2€</div>
      <div class="grid">
        <?php foreach ($supp2 as $s): ?>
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
        <?php foreach ($supp1 as $s): ?>
          <label>
            <input type="checkbox" name="supp1[]" value="<?= htmlspecialchars($s) ?>">
            <?= htmlspecialchars($s) ?> <span class="small">(+1€)</span>
          </label>
        <?php endforeach; ?>
      </div>
    </div>

    <button type="submit">Ajouter au panier</button>

    <p class="small" style="margin-top:10px;">
      Prix = <?= number_format($prixBase,2) ?>€ + (<?= number_format($prixMenu,2) ?>€ si menu) + 2€×supp2 + 1€×supp1
    </p>
  </form>
</div>

<script>
  const chk = document.getElementById('menuChk');
  const part = document.getElementById('menuPart');
  const sauceFrites = document.getElementById('sauce_frites');
  const boisson = document.getElementById('boisson');

  function toggleMenu() {
    const on = chk.checked;
    part.classList.toggle('hidden', !on);
    sauceFrites.required = on;
    boisson.required = on;
  }
  chk.addEventListener('change', toggleMenu);
  toggleMenu();
</script>

</body>
</html>
