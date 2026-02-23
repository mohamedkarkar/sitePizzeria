<?php
session_start();
require 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nom   = trim($_POST['nom'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $pass  = $_POST['password'] ?? '';
  $pass2 = $_POST['password2'] ?? '';

  if ($nom === '' || $email === '' || $pass === '' || $pass2 === '') {
    $error = "Tous les champs sont obligatoires";
  } elseif ($pass !== $pass2) {
    $error = "Les mots de passe ne correspondent pas";
  } else {
    $check = $pdo->prepare("SELECT id FROM users WHERE email=?");
    $check->execute([$email]);

    if ($check->fetch()) {
      $error = "Email déjà utilisé";
    } else {
      $hash = password_hash($pass, PASSWORD_DEFAULT);

      $stmt = $pdo->prepare("INSERT INTO users (nom,email,password,role) VALUES (?,?,?, 'client')");
      $stmt->execute([$nom, $email, $hash]);

      $_SESSION['user_id'] = (int)$pdo->lastInsertId();
      $_SESSION['user_nom'] = $nom;
      $_SESSION['user_role'] = 'client';

      header("Location: /pizzeria/index.php");
      exit;
    }
  }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/pizzeria/css/style.css?v=9999">
  <title>Inscription</title>
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>

<div class="wrap">
  <h1>Créer un compte</h1>

  <form class="box" method="post">
    <input name="nom" placeholder="Nom" required style="padding:10px;border-radius:12px;border:1px solid #ddd;width:100%;max-width:520px;"><br><br>
    <input type="email" name="email" placeholder="Email" required style="padding:10px;border-radius:12px;border:1px solid #ddd;width:100%;max-width:520px;"><br><br>

    <input type="password" name="password" placeholder="Mot de passe" required style="padding:10px;border-radius:12px;border:1px solid #ddd;width:100%;max-width:520px;"><br><br>
    <input type="password" name="password2" placeholder="Confirmer mot de passe" required style="padding:10px;border-radius:12px;border:1px solid #ddd;width:100%;max-width:520px;"><br><br>

    <button type="submit">S'inscrire</button>

    <?php if($error): ?>
      <p style="color:#c00;font-weight:800;margin-top:10px;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <p class="small" style="margin-top:10px;">
      Déjà un compte ? <a href="/pizzeria/login.php">Connexion</a>
    </p>
  </form>
</div>

</body>
</html>
