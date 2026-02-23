<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  header("Location: /pizzeria/login.php");
  exit;
}

$connected = isset($_SESSION['user_id']);

$nom = $_SESSION['user_nom'] ?? '';
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Commander</title>
</head>
<body>

<?php include __DIR__ . '/partials/header.php'; ?>

<div class="wrap">
     <div class="page-back">
    <a href="javascript:history.back()" class="back-btn">← Retour</a>
  </div>
  <h1>Passer commande</h1>

  <form class="box" method="post" action="/pizzeria/commande_recap.php">
    <label>Nom</label><br>
    <input name="nom" required value="<?= htmlspecialchars($nom) ?>"
      style="padding:10px;border-radius:12px;border:1px solid #ddd;width:100%;max-width:520px;"><br><br>

    <label>Téléphone</label><br>
    <input name="telephone" required
      style="padding:10px;border-radius:12px;border:1px solid #ddd;width:100%;max-width:520px;"><br><br>

    <label>Mode</label><br>
    <select name="mode" id="mode"
      style="padding:10px;border-radius:12px;border:1px solid #ddd;width:100%;max-width:520px;">
      <option value="a_emporter">À emporter</option>
      <option value="sur_place">Sur place</option>
      <option value="livraison">Livraison</option>
    </select><br><br>

    <div id="adresseBox" style="display:none;">
      <label>Adresse (livraison)</label><br>
      <input name="adresse"
        style="padding:10px;border-radius:12px;border:1px solid #ddd;width:100%;max-width:520px;"><br><br>
    </div>

    <label>Commentaire (optionnel)</label><br>
    <input name="commentaire"
      style="padding:10px;border-radius:12px;border:1px solid #ddd;width:100%;max-width:520px;"><br><br>

    <button type="submit">✅ Valider la commande</button>

    <?php if (!$connected): ?>
      <p class="small" style="margin-top:10px;">
        (Tu peux commander sans compte, mais tu n’auras pas “Mes commandes”.)
      </p>
    <?php endif; ?>
  </form>
</div>

<script>
  const mode = document.getElementById('mode');
  const box = document.getElementById('adresseBox');
  function toggle(){
    box.style.display = (mode.value === 'livraison') ? 'block' : 'none';
  }
  mode.addEventListener('change', toggle);
  toggle();
</script>

</body>
</html>
