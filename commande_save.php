<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  header("Location: /pizzeria/login.php");
  exit;
}

require 'config.php';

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

/**
 * Helper: récupère qte + details/options depuis le panier
 * Compatible ancien format (qte simple) et nouveau format (array).
 */
function panier_item_extract($value): array {
  // Ancien format: juste la quantité
  if (!is_array($value)) {
    return ['qte' => (int)$value, 'details' => null];
  }

  $qte = (int)($value['qte'] ?? 1);

  // Si tu stockes directement un texte details
  if (isset($value['details'])) {
    $details = $value['details'];
    // si array -> JSON
    if (is_array($details)) {
      $details = json_encode($details, JSON_UNESCAPED_UNICODE);
    } elseif (!is_string($details) || trim($details) === '') {
      $details = null;
    }
    return ['qte' => $qte, 'details' => $details];
  }

  // Si tu stockes des options structurées (viande, sauces, extras...)
  if (isset($value['options']) && is_array($value['options']) && !empty($value['options'])) {
    return ['qte' => $qte, 'details' => json_encode($value['options'], JSON_UNESCAPED_UNICODE)];
  }

  return ['qte' => $qte, 'details' => null];
}

// 1) calcul total (panier normal)
foreach ($panier as $id => $value) {
  $it = panier_item_extract($value);
  $qte = $it['qte'];

  $stmt = $pdo->prepare("SELECT nom, prix FROM produits WHERE id=?");
  $stmt->execute([(int)$id]);
  $p = $stmt->fetch(PDO::FETCH_ASSOC);
  if (!$p) continue;

  $total += ((float)$p['prix']) * $qte;
}

// 2) calcul total (panier composé)
foreach ($panierCompose as $it) {
  $total += (float)($it['prix'] ?? 0);
}

$userId = $_SESSION['user_id'] ?? null;

// 3) insert commande
$stmt = $pdo->prepare("INSERT INTO commandes (user_id, nom, telephone, mode, adresse, commentaire, total)
                       VALUES (?,?,?,?,?,?,?)");
$stmt->execute([
  $userId,
  $nom,
  $telephone,
  $mode,
  $mode === 'livraison' ? $adresse : null,
  $commentaire !== '' ? $commentaire : null,
  number_format($total, 2, '.', '')
]);

$commandeId = (int)$pdo->lastInsertId();

// 4) insert items (normal) => ON MET details AU LIEU DE null
foreach ($panier as $id => $value) {
  $it = panier_item_extract($value);
  $qte = $it['qte'];
  $details = $it['details']; // texte ou JSON

  $stmt = $pdo->prepare("SELECT nom, prix FROM produits WHERE id=?");
  $stmt->execute([(int)$id]);
  $p = $stmt->fetch(PDO::FETCH_ASSOC);
  if (!$p) continue;

  $stmt2 = $pdo->prepare("INSERT INTO commande_items (commande_id, nom, details, prix, quantite)
                          VALUES (?,?,?,?,?)");
  $stmt2->execute([
    $commandeId,
    $p['nom'],
    $details, // ✅ au lieu de null
    number_format((float)$p['prix'], 2, '.', ''),
    $qte
  ]);
}

// 5) insert items (compose) => on sécurise aussi details en JSON si besoin
foreach ($panierCompose as $it) {
  $details = $it['details'] ?? null;

  if (is_array($details)) {
    $details = json_encode($details, JSON_UNESCAPED_UNICODE);
  } elseif (!is_string($details) || trim($details) === '') {
    $details = null;
  }

  $stmt2 = $pdo->prepare("INSERT INTO commande_items (commande_id, nom, details, prix, quantite)
                          VALUES (?,?,?,?,1)");
  $stmt2->execute([
    $commandeId,
    $it['nom'] ?? 'Produit composé',
    $details,
    number_format((float)($it['prix'] ?? 0), 2, '.', '')
  ]);
}

// 6) vider panier
unset($_SESSION['panier'], $_SESSION['panier_compose']);

header("Location: /pizzeria/commande_ok.php?id=" . $commandeId);
exit;
