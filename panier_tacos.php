<?php
session_start();
require 'config.php';

$id = (int)($_POST['id_produit'] ?? 0);

$menu = isset($_POST['menu']) && $_POST['menu'] == '1';
$sauceFrites = trim($_POST['sauce_frites'] ?? '');
$boisson = trim($_POST['boisson'] ?? '');

$sauceTacos = trim($_POST['sauce_tacos'] ?? '');

$viande1 = trim($_POST['viande1'] ?? '');
$viande2 = trim($_POST['viande2'] ?? '');

$supp2 = $_POST['supp2'] ?? [];
$supp1 = $_POST['supp1'] ?? [];
if (!is_array($supp2)) $supp2 = [];
if (!is_array($supp1)) $supp1 = [];
$supp2 = array_values(array_filter(array_map('trim', $supp2)));
$supp1 = array_values(array_filter(array_map('trim', $supp1)));

$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit || $viande1 === '' || $sauceTacos === '') {
  header('Location: /pizzeria/index.php');
  exit;
}

$nomProduit = $produit['nom'] ?? 'Tacos';
$prixBase = (float)$produit['prix'];
$prixMenu = 3.0;

// Maxi = 2 viandes si le nom contient "maxi"
$nbViandes = (stripos($nomProduit, 'maxi') !== false) ? 2 : 1;

if ($nbViandes === 2 && $viande2 === '') {
  header('Location: /pizzeria/compose_tacos.php?id=' . $id);
  exit;
}

// Empêche viande2 = viande1
if ($nbViandes === 2 && $viande2 === $viande1) {
  $viande2 = '';
}

// Si menu coché, on exige boisson + sauce frites
if ($menu && ($sauceFrites === '' || $boisson === '')) {
  header('Location: /pizzeria/compose_tacos.php?id=' . $id);
  exit;
}

$prixPlus2 = 2.0 * count($supp2);
$prixPlus1 = 1.0 * count($supp1);

$prixFinal = $prixBase + $prixPlus2 + $prixPlus1 + ($menu ? $prixMenu : 0.0);

$details = 'Sauce tacos: ' . $sauceTacos;
$details .= ' | Viande: ' . $viande1;
if ($nbViandes === 2 && $viande2 !== '') $details .= ' + ' . $viande2;

if ($menu) {
  $details = 'MENU (+3€) | Boisson: ' . $boisson . ' | Sauce frites: ' . $sauceFrites . ' | ' . $details;
}
if ($supp2) $details .= ' | Suppléments +2€: ' . implode(', ', $supp2);
if ($supp1) $details .= ' | Suppléments +1€: ' . implode(', ', $supp1);

if (!isset($_SESSION['panier_compose'])) $_SESSION['panier_compose'] = [];

$_SESSION['panier_compose'][] = [
  'nom' => $nomProduit,
  'prix' => $prixFinal,
  'details' => $details
];

header('Location: /pizzeria/index.php');
exit;
