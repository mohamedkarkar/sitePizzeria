<?php
session_start();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/pizzeria/css/style.css?v=9999">
  <title>Mot de passe oublié</title>
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>

<div class="wrap">
  <h1>Mot de passe oublié</h1>

  <form class="box" method="post" action="#">
    <input type="email" placeholder="Ton email" required style="padding:10px;border-radius:12px;border:1px solid #ddd;width:100%;max-width:520px;"><br><br>
    <button type="submit">Réinitialiser</button>

    <p class="small" style="margin-top:10px;">
      (On ajoutera l’envoi mail / reset sécurisé)
    </p>
  </form>
</div>

</body>
</html>
