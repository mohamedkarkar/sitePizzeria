<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: /pizzeria/login.php");
  exit;
}

$panier = $_SESSION['panier'] ?? [];
$panierCompose = $_SESSION['panier_compose'] ?? [];

if (empty($panier) && empty($panierCompose)) {
  header("Location: /pizzeria/panier_affichage.php");
  exit;
}

$nom = trim($_POST['nom'] ?? '');
$telephone = trim($_POST['telephone'] ?? '');
$mode = $_POST['mode'] ?? 'a_emporter';
$adresse = trim($_POST['adresse'] ?? '');
$commentaire = trim($_POST['commentaire'] ?? '');

$modeOK = ['sur_place','a_emporter','livraison'];
if ($nom === '' || $telephone === '' || !in_array($mode, $modeOK, true)) {
  header("Location: /pizzeria/commande.php");
  exit;
}
if ($mode === 'livraison' && $adresse === '') {
  header("Location: /pizzeria/commande.php");
  exit;
}

$total = 0.0;
$itemsAff = [];

/**
 * Compatible avec:
 * - ancien panier: $_SESSION['panier'][id] = qte
 * - nouveau panier: $_SESSION['panier'][id] = ['qte'=>..., 'options'=>...]
 * - ou ['qte'=>..., 'details'=>...]
 */
function panier_item_extract($value): array {
  if (!is_array($value)) {
    return ['qte' => (int)$value, 'details' => null];
  }

  $qte = (int)($value['qte'] ?? 1);

  // details texte/array
  if (isset($value['details'])) {
    $details = $value['details'];
    if (is_array($details)) {
      $details = json_encode($details, JSON_UNESCAPED_UNICODE);
    } elseif (!is_string($details) || trim($details) === '') {
      $details = null;
    }
    return ['qte' => $qte, 'details' => $details];
  }

  // options structurées
  if (isset($value['options']) && is_array($value['options']) && !empty($value['options'])) {
    return ['qte' => $qte, 'details' => json_encode($value['options'], JSON_UNESCAPED_UNICODE)];
  }

  return ['qte' => $qte, 'details' => null];
}

// Panier normal
foreach ($panier as $id => $value) {
  $ex = panier_item_extract($value);
  $qte = $ex['qte'];
  $details = $ex['details'];

  $stmt = $pdo->prepare("SELECT nom, prix FROM produits WHERE id=?");
  $stmt->execute([(int)$id]);
  $p = $stmt->fetch(PDO::FETCH_ASSOC);
  if (!$p) continue;

  $pu = (float)$p['prix'];
  $st = $pu * $qte;

  $itemsAff[] = [
    'nom' => $p['nom'],
    'details' => $details,
    'qte' => $qte,
    'pu' => $pu,
    'st' => $st
  ];
  $total += $st;
}

// Panier composé
foreach ($panierCompose as $it) {
  $n = $it['nom'] ?? 'Produit composé';
  $d = $it['details'] ?? '';
  // si details est array => JSON
  if (is_array($d)) {
    $d = json_encode($d, JSON_UNESCAPED_UNICODE);
  }
  $pu = (float)($it['prix'] ?? 0);

  $itemsAff[] = [
    'nom' => $n,
    'details' => $d,
    'qte' => 1,
    'pu' => $pu,
    'st' => $pu
  ];
  $total += $pu;
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Récap commande</title>
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>

<div class="wrap">
  <div class="page-back">
    <a href="javascript:history.back()" class="back-btn">← Retour</a>
  </div>

  <h1>Récapitulatif</h1>

  <div class="panier-card">
    <div class="panier-title">Infos client</div>
    <div class="panier-details">
      Nom : <b><?= htmlspecialchars($nom) ?></b><br>
      Téléphone : <b><?= htmlspecialchars($telephone) ?></b><br>
      Mode : <b><?= htmlspecialchars($mode) ?></b>
      <?php if ($mode === 'livraison'): ?>
        <br>Adresse : <b><?= htmlspecialchars($adresse) ?></b>
      <?php endif; ?>
      <?php if ($commentaire !== ''): ?>
        <br>Commentaire : <?= htmlspecialchars($commentaire) ?>
      <?php endif; ?>
    </div>
  </div>

  <h2 style="margin-top:14px;">Articles</h2>

  <?php foreach ($itemsAff as $it): ?>
    <div class="panier-card">
      <div class="panier-line">
        <div>
          <div class="panier-title"><?= htmlspecialchars($it['nom']) ?></div>

          <?php if (!empty($it['details'])): ?>
            <?php
              // Si JSON, on essaye de le rendre lisible
              $pretty = null;
              $decoded = json_decode($it['details'], true);
              if (is_array($decoded)) {
                $lines = [];
                foreach ($decoded as $k => $v) {
                  if (is_array($v)) $v = implode(', ', $v);
                  $lines[] = ucfirst((string)$k) . ' : ' . (string)$v;
                }
                $pretty = implode(' | ', $lines);
              }
            ?>
            <div class="panier-details">
              <?= htmlspecialchars($pretty ?? $it['details']) ?>
            </div>
          <?php endif; ?>

          <div class="badges">
            <span class="badge">Qté : <?= (int)$it['qte'] ?></span>
            <span class="badge">PU : <?= number_format((float)$it['pu'], 2) ?> €</span>
          </div>
        </div>

        <div class="panier-price"><?= number_format((float)$it['st'], 2) ?> €</div>
      </div>
    </div>
  <?php endforeach; ?>

  <div class="total-bar">
    <strong>Total : <?= number_format((float)$total, 2) ?> €</strong>

    <form method="post" action="/pizzeria/commande_save.php" style="margin:0;">
      <input type="hidden" name="nom" value="<?= htmlspecialchars($nom) ?>">
      <input type="hidden" name="telephone" value="<?= htmlspecialchars($telephone) ?>">
      <input type="hidden" name="mode" value="<?= htmlspecialchars($mode) ?>">
      <input type="hidden" name="adresse" value="<?= htmlspecialchars($adresse) ?>">
      <input type="hidden" name="commentaire" value="<?= htmlspecialchars($commentaire) ?>">
      <button class="btn btn-primary" type="submit">✅ Confirmer</button>
    </form>
  </div>

  <p style="margin-top:12px;">
    <a class="btn btn-danger" href="/pizzeria/panier_affichage.php">↩ Modifier le panier</a>
  </p>
</div>

</body>
</html>
