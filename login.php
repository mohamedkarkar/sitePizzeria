<?php
session_start();
require 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $pass  = $_POST['password'] ?? '';

  $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
  $stmt->execute([$email]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user && password_verify($pass, $user['password'])) {
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['user_nom'] = $user['nom'];
    $_SESSION['user_role'] = $user['role'];

    if ($user['role'] === 'admin') {
      header("Location: /pizzeria/admin.php");
    } else {
      header("Location: /pizzeria/index.php");
    }
    exit;
  } else {
    $error = "Email ou mot de passe incorrect";
  }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/pizzeria/css/style.css?v=9999">
  <title>Connexion</title>
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>

<div class="wrap">
  <h1>Connexion</h1>

  <form class="box" method="post">
    <input type="email" name="email" placeholder="Email" required style="padding:10px;border-radius:12px;border:1px solid #ddd;width:100%;max-width:520px;"><br><br>
    <input type="password" name="password" placeholder="Mot de passe" required style="padding:10px;border-radius:12px;border:1px solid #ddd;width:100%;max-width:520px;"><br><br>

    <button type="submit">Se connecter</button>

    <?php if($error): ?>
      <p style="color:#c00;font-weight:800;margin-top:10px;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <p class="small" style="margin-top:10px;">
      <a href="/pizzeria/forgot_password.php">Mot de passe oublié ?</a>
    </p>

    <p class="small" style="margin-top:10px;">
      Pas de compte ? <a href="/pizzeria/register.php">Inscription</a>
    </p>
  </form>
</div>

</body>
</html>
