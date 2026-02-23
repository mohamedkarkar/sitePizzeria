<?php
session_start();
require 'config.php';

$id     = (int)($_POST['id_produit'] ?? 0);
$viande = trim($_POST['viande'] ?? '');

$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit || $viande === '') {
  header('Location: /pizzeria/index.php');
  exit;
}

$prixBase = (float)$produit['prix'];
$accompagnement = 'Frites maison + cheddar + sauce gruyère + oignons crispy';

if (!isset($_SESSION['panier_compose'])) $_SESSION['panier_compose'] = [];

$_SESSION['panier_compose'][] = [
  'nom' => $produit['nom'], // Petite ou Grande selon le produit
  'prix' => $prixBase,
  'details' => $accompagnement . ' | Viande: ' . $viande
];

header('Location: /pizzeria/index.php');
exit;
