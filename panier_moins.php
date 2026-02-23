<?php
session_start();
$id = (int)($_GET['id'] ?? 0);
if ($id > 0 && isset($_SESSION['panier'][$id])) {
  $_SESSION['panier'][$id]--;
  if ($_SESSION['panier'][$id] <= 0) unset($_SESSION['panier'][$id]);
}
header("Location: /pizzeria/panier_affichage.php");
exit;
