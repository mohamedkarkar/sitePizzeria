<?php
session_start();

$base = trim($_POST['base'] ?? '');
$menu = isset($_POST['menu']) && $_POST['menu'] == '1';

$sauceFrites = trim($_POST['sauce_frites'] ?? '');
$boisson     = trim($_POST['boisson'] ?? '');

$sauce1 = trim($_POST['sauce1'] ?? '');
$sauce2 = trim($_POST['sauce2'] ?? '');

$supp2 = $_POST['supp2'] ?? [];
$supp1 = $_POST['supp1'] ?? [];
if (!is_array($supp2)) $supp2 = [];
if (!is_array($supp1)) $supp1 = [];
$supp2 = array_values(array_filter(array_map('trim', $supp2)));
$supp1 = array_values(array_filter(array_map('trim', $supp1)));

$basesOK = ['Miche','Tacos','Baguette'];
if (!in_array($base, $basesOK, true) || $sauce1 === '') {
  header('Location: /pizzeria/compose.php');
  exit;
}

// Si menu coché, on exige boisson + sauce frites
if ($menu && ($sauceFrites === '' || $boisson === '')) {
  header('Location: /pizzeria/compose_sandwich.php?base=' . urlencode($base));
  exit;
}

// Empêche sauce2 = sauce1
if ($sauce2 !== '' && $sauce2 === $sauce1) {
  $sauce2 = '';
}

$prixBase = 8.0;
$prixMenu = 3.0;

$prixPlus2 = 2.0 * count($supp2);
$prixPlus1 = 1.0 * count($supp1);

$prixFinal = $prixBase + $prixPlus2 + $prixPlus1 + ($menu ? $prixMenu : 0.0);

$nom = 'Compose ton sandwich - ' . $base;

$details = 'Sauce sandwich: ' . $sauce1;
if ($sauce2 !== '') $details .= ' + ' . $sauce2;

if ($menu) {
  $details = 'MENU (+3€) | Boisson: ' . $boisson . ' | Sauce frites: ' . $sauceFrites . ' | ' . $details;
}
if ($supp2) $details .= ' | Suppléments +2€: ' . implode(', ', $supp2);
if ($supp1) $details .= ' | Suppléments +1€: ' . implode(', ', $supp1);

if (!isset($_SESSION['panier_compose'])) $_SESSION['panier_compose'] = [];
$_SESSION['panier_compose'][] = [
  'nom' => $nom,
  'prix' => $prixFinal,
  'details' => $details
];

header('Location: /pizzeria/index.php');
exit;
