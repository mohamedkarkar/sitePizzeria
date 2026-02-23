<?php
session_start();
require 'config.php';

$id = (int)($_POST['id_produit'] ?? 0);

$menu = isset($_POST['menu']) && $_POST['menu'] == '1';
$sauceBurger = trim($_POST['sauce_burger'] ?? '');

$sauceFrites = trim($_POST['sauce_frites'] ?? '');
$boisson = trim($_POST['boisson'] ?? '');

$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit || $sauceBurger === '') {
  header('Location: /pizzeria/index.php');
  exit;
}

// Si menu coché, on exige boisson + sauce frites
if ($menu && ($sauceFrites === '' || $boisson === '')) {
  header('Location: /pizzeria/compose_burger.php?id=' . $id);
  exit;
}

$prixBase = (float)$produit['prix'];
$prixMenu = 3.0;

$prixFinal = $prixBase + ($menu ? $prixMenu : 0.0);

$details = 'Sauce burger: ' . $sauceBurger;
if ($menu) {
  $details = 'MENU (+3€) | Boisson: ' . $boisson . ' | Sauce frites: ' . $sauceFrites . ' | ' . $details;
}

if (!isset($_SESSION['panier_compose'])) $_SESSION['panier_compose'] = [];

$_SESSION['panier_compose'][] = [
  'nom' => $produit['nom'],
  'prix' => $prixFinal,
  'details' => $details
];

header('Location: /pizzeria/index.php');
exit;
