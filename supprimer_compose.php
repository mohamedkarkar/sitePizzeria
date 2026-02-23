<?php
session_start();

$i = isset($_GET['i']) ? (int)$_GET['i'] : -1;

if (isset($_SESSION['panier_compose']) && $i >= 0 && $i < count($_SESSION['panier_compose'])) {
  array_splice($_SESSION['panier_compose'], $i, 1);
}

header('Location: /pizzeria/panier_affichage.php');
exit;
