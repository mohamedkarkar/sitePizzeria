<?php
session_start();
require 'config.php';

$id     = (int)($_POST['id_produit'] ?? 0);
$viande = trim($_POST['viande'] ?? '');
$sauce  = trim($_POST['sauce'] ?? '');

$supp2 = $_POST['supp2'] ?? [];
$supp1 = $_POST['supp1'] ?? [];

if(!is_array($supp2)) $supp2 = [];
if(!is_array($supp1)) $supp1 = [];

$supp2 = array_values(array_filter(array_map('trim', $supp2)));
$supp1 = array_values(array_filter(array_map('trim', $supp1)));

$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$produit || $viande==='' || $sauce===''){
  header('Location: /pizzeria/index.php');
  exit;
}

$prixBase  = (float)$produit['prix'];
$prixPlus2 = 2.0 * count($supp2);
$prixPlus1 = 1.0 * count($supp1);
$prixFinal = $prixBase + $prixPlus2 + $prixPlus1;

/* ✅ Modifie ce texte si ta box contient autre chose */
$compositionFixe = 'Box: frites maisons, salades composées (blé +2€)';

$details = $compositionFixe;
$details .= " | Viande: $viande";
$details .= " | Sauce: $sauce";
if($supp2) $details .= " | Suppléments +2€: ".implode(', ', $supp2);
if($supp1) $details .= " | Suppléments +1€: ".implode(', ', $supp1);

if(!isset($_SESSION['panier_compose'])) $_SESSION['panier_compose'] = [];

$_SESSION['panier_compose'][] = [
  'nom' => $produit['nom'],   // ex: "Box"
  'prix' => $prixFinal,
  'details' => $details
];

header('Location: /pizzeria/index.php');
exit;
