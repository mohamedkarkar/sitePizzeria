<?php
session_start();
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
  $_SESSION['panier'][$id] = ($_SESSION['panier'][$id] ?? 0) + 1;
}
header("Location: /pizzeria/panier_affichage.php");
exit;
