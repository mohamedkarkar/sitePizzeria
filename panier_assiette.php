<?php
session_start();
require 'config.php';

$id     = (int)($_POST['id_produit'] ?? 0);
$viande = trim($_POST['viande'] ?? '');

// Compat: accepte soit "sauces[]" soit "sauce"
$sauces = $_POST['sauces'] ?? null;
if ($sauces === null) {
  $one = trim($_POST['sauce'] ?? '');
  $sauces = $one !== '' ? [$one] : [];
}
if (!is_array($sauces)) $sauces = [$sauces];
$sauces = array_values(array_filter(array_map('trim', $sauces)));

$supp2 = $_POST['supp2'] ?? [];
$supp1 = $_POST['supp1'] ?? [];
if(!is_array($supp2)) $supp2 = [];
if(!is_array($supp1)) $supp1 = [];
$supp2 = array_values(array_filter(array_map('trim',$supp2)));
$supp1 = array_values(array_filter(array_map('trim',$supp1)));

$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$produit || $id <= 0 || $viande === '' || empty($sauces)){
  header('Location:/pizzeria/index.php');
  exit;
}

$prixBase = (float)$produit['prix'];
$prix2 = count($supp2) * 2;
$prix1 = count($supp1) * 1;
$prixFinal = $prixBase + $prix2 + $prix1;

// ✅ DETAILS STRUCTURÉS (JSON)
$detailsArr = [
  'base'  => 'Frites maison + salade composée + blé',
  'viande'=> $viande,
  'sauces'=> $sauces,
];
if ($supp2) $detailsArr['supplements_2'] = $supp2;
if ($supp1) $detailsArr['supplements_1'] = $supp1;

$detailsJson = json_encode($detailsArr, JSON_UNESCAPED_UNICODE);

// (Optionnel) si tu veux aussi un texte lisible
$detailsTxt = "Frites maison + salade composée + blé";
$detailsTxt .= " | Viande: $viande";
$detailsTxt .= " | Sauces: " . implode(', ', $sauces);
if($supp2) $detailsTxt .= " | Suppléments +2€: ".implode(', ',$supp2);
if($supp1) $detailsTxt .= " | Suppléments +1€: ".implode(', ',$supp1);

if(!isset($_SESSION['panier_compose'])) $_SESSION['panier_compose'] = [];

// ✅ on stocke JSON (recommandé)
$_SESSION['panier_compose'][] = [
  'nom'     => $produit['nom'],
  'prix'    => $prixFinal,
  'details' => $detailsJson,   // <- JSON
  // 'details' => $detailsTxt, // <- si tu préfères texte, remplace la ligne du dessus
];

header('Location:/pizzeria/index.php');
exit;
