<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
  header("Location: /pizzeria/login.php");
  exit;
}

// Commandes (dernières en haut)
$stmt = $pdo->query("SELECT id, nom, telephone, mode, adresse, commentaire, total, statut, created_at
                     FROM commandes
                     ORDER BY id DESC");
$commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Commandes</title>
</head>

<script>
  // recharge la page toutes les 10 secondes
  setInterval(() => location.reload(), 10000);
</script>

<body>

<?php include __DIR__ . '/partials/header.php'; ?>

<div class="wrap">
  <h1>🧑‍🍳 Admin — Commandes</h1>

  <?php if (empty($commandes)): ?>
    <div class="box">Aucune commande.</div>
  <?php else: ?>

    <?php foreach ($commandes as $c): ?>
      <div class="panier-card" style="margin-bottom:12px;">
        <div class="panier-line">
          <div>
            <div class="panier-title">Commande #<?= (int)$c['id'] ?> — <?= htmlspecialchars($c['nom']) ?></div>
            <div class="panier-details">
              Tel : <b><?= htmlspecialchars($c['telephone']) ?></b><br>
              Mode : <b><?= htmlspecialchars($c['mode']) ?></b>
              <?php if (!empty($c['adresse'])): ?>
                <br>Adresse : <b><?= htmlspecialchars($c['adresse']) ?></b>
              <?php endif; ?>
              <?php if (!empty($c['commentaire'])): ?>
                <br>Note : <?= htmlspecialchars($c['commentaire']) ?>
              <?php endif; ?>
              <br>Date : <?= htmlspecialchars($c['created_at']) ?>
            </div>
          </div>

          <div class="panier-price">
            <?= number_format((float)$c['total'], 2) ?> €
            <div style="margin-top:8px;font-size:13px;">
              Statut : <b><?= htmlspecialchars($c['statut']) ?></b>
            </div>
          </div>
        </div>

        <?php
          $st2 = $pdo->prepare("SELECT nom, details, prix, quantite
                                FROM commande_items
                                WHERE commande_id = ?");
          $st2->execute([(int)$c['id']]);
          $items = $st2->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <?php if ($items): ?>
          <div class="badges" style="margin-top:12px;">
            <?php foreach ($items as $it): ?>
              <div class="badge" style="display:block;margin-bottom:6px;text-align:left;">
                <b><?= htmlspecialchars($it['nom']) ?></b> x<?= (int)$it['quantite'] ?>

                <?php if (!empty($it['details'])): ?>
                  <?php
                    $pretty = $it['details'];

                    // Si JSON → rendu lisible
                    $decoded = json_decode($it['details'], true);
                    if (is_array($decoded)) {
                      $lines = [];
                      foreach ($decoded as $k => $v) {
                        if (is_array($v)) $v = implode(', ', $v);
                        $lines[] = ucfirst((string)$k) . ' : ' . (string)$v;
                      }
                      $pretty = implode(' | ', $lines);
                    }
                  ?>
                  <div style="font-size:13px;margin-top:4px;opacity:0.85;">
                    <?= htmlspecialchars($pretty) ?>
                  </div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div class="panier-actions" style="margin-top:12px;">
          <form method="post" action="/pizzeria/admin_update_statut.php" style="display:flex;gap:10px;flex-wrap:wrap;">
            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">

            <select name="statut" style="padding:10px;border-radius:12px;border:1px solid #ddd;">
              <option value="reçue" <?= $c['statut']==='reçue'?'selected':'' ?>>reçue</option>
              <option value="en_preparation" <?= $c['statut']==='en_preparation'?'selected':'' ?>>en_preparation</option>
              <option value="prete" <?= $c['statut']==='prete'?'selected':'' ?>>prete</option>
              <option value="livree" <?= $c['statut']==='livree'?'selected':'' ?>>livree</option>
              <option value="annulee" <?= $c['statut']==='annulee'?'selected':'' ?>>annulee</option>
            </select>

            <button class="btn btn-primary" type="submit">✅ Mettre à jour</button>
            <a class="btn btn-danger" href="/pizzeria/admin_delete_commande.php?id=<?= (int)$c['id'] ?>"
               onclick="return confirm('Supprimer la commande #<?= (int)$c['id'] ?> ?')">🗑️ Supprimer</a>
          </form>
        </div>
      </div>
    <?php endforeach; ?>

  <?php endif; ?>
</div>

</body>
</html>
