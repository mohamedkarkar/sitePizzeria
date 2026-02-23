<?php
session_start();
unset($_SESSION['panier'], $_SESSION['panier_compose']);
header("Location: /pizzeria/panier_affichage.php");
exit;
