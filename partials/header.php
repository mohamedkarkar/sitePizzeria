<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$notifCount = 0;
if (isset($_SESSION['user_id'])) {
  require_once __DIR__ . '/../config.php';
  $stN = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0");
  $stN->execute([(int)$_SESSION['user_id']]);
  $notifCount = (int)$stN->fetchColumn();
}


/* ✅ Version auto du CSS (change à chaque sauvegarde) */
$cssPath = __DIR__ . '/../css/style.css';
$cssVer  = file_exists($cssPath) ? filemtime($cssPath) : time();

$nbNormal  = !empty($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0;
$nbCompose = !empty($_SESSION['panier_compose']) ? count($_SESSION['panier_compose']) : 0;
$nbArticles = $nbNormal + $nbCompose;

$categories = [
  'Assiette',
  'Box',
  'Burger',
  'Tacos',
  'Fries Bucket',
  'Compose ton sandwich',
  'Boissons'
];

$SNACK_NAME = "H'GRILL";
?>

<!-- ✅ CSS toujours à jour -->
<link rel="stylesheet" href="/pizzeria/css/style.css?v=<?= $cssVer ?>">

<header class="topnav">
  <div class="nav-left">
    <div class="menu-wrap">
      <button class="hamb" id="hambBtn" aria-label="Menu">☰</button>

      <div class="dropdown" id="dropMenu">
        <a class="drop-item" href="/pizzeria/index.php">🏠 Accueil</a>
        <div class="drop-sep"></div>

        <?php if (isset($_SESSION['user_id'])): ?>
          <a class="drop-item" href="/pizzeria/mes_commandes.php">📦 Mes commandes</a>
          <div class="drop-sep"></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
          <a class="drop-item" href="/pizzeria/admin.php">🧑‍🍳 Admin</a>
          <div class="drop-sep"></div>
        <?php endif; ?>



        <?php foreach ($categories as $c): ?>
          <?php if ($c === 'Compose ton sandwich'): ?>
            <a class="drop-item" href="/pizzeria/compose.php">🥪 <?= htmlspecialchars($c) ?></a>
          <?php else: ?>
            <a class="drop-item" href="/pizzeria/categorie.php?cat=<?= urlencode($c) ?>">🍽️ <?= htmlspecialchars($c) ?></a>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="nav-center">
    <a class="brand" href="/pizzeria/index.php">
      <img class="brand-logo" src="/pizzeria/images/logo.png" alt="Logo">
      <span class="brand-name"><?= htmlspecialchars($SNACK_NAME) ?></span>
    </a>
  </div>

  <div class="nav-right">
    <?php if (!isset($_SESSION['user_id'])): ?>
      <a class="cart" href="/pizzeria/login.php">👤 Connexion</a>
    <?php else: ?>
      <a class="cart" href="/pizzeria/logout.php">🚪 Déconnexion</a>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id'])): ?>
      <a class="cart" href="/pizzeria/notifications.php">🔔 (<?= $notifCount ?>)</a>
    <?php endif; ?>

    <a class="cart" href="/pizzeria/panier_affichage.php">🛒 Panier (<?= $nbArticles ?>)</a>
  </div>
</header>

<script>
  (function(){
    const btn = document.getElementById('hambBtn');
    const menu = document.getElementById('dropMenu');

    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      menu.classList.toggle('open');
    });

    document.addEventListener('click', () => menu.classList.remove('open'));
  })();
</script>
