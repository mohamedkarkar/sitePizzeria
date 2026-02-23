<?php
session_start();

$id = (int)($_POST['id_produit'] ?? 0);
if ($id <= 0) {
  header("Location: index.php");
  exit;
}

$viande = $_POST['viande'] ?? null;
$sauces = $_POST['sauces'] ?? [];   // checkbox => name="sauces[]"
$extras = $_POST['extras'] ?? [];   // checkbox => name="extras[]"

if (!is_array($sauces)) $sauces = [$sauces];
if (!is_array($extras)) $extras = [$extras];

if (!isset($_SESSION['panier'])) {
  $_SESSION['panier'] = [];
}

if (!isset($_SESSION['panier'][$id])) {
  $_SESSION['panier'][$id] = [
    'qte' => 0,
    'options' => [
      'viande' => null,
      'sauces' => [],
      'extras' => [],
    ]
  ];
}

// +1 quantité
$_SESSION['panier'][$id]['qte']++;

// On sauvegarde les options si présentes
if ($viande !== null) {
  $_SESSION['panier'][$id]['options']['viande'] = $viande;
}
if (!empty($sauces)) {
  $_SESSION['panier'][$id]['options']['sauces'] = $sauces;
}
if (!empty($extras)) {
  $_SESSION['panier'][$id]['options']['extras'] = $extras;
}

header("Location: index.php");
exit;
