<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>


<div style="max-width:720px;margin:16px auto;font-family:Arial;">
  <h2>Uploader un bulletin – Salarié #<?= isset($idUser) ? (int)$idUser : (int)($_GET['id'] ?? 0) ?></h2>

  <!-- Messages -->
  <?php if (!empty($_SESSION['erreur'])): ?>
    <p style="color:#b00;"><strong><?= htmlspecialchars($_SESSION['erreur']); unset($_SESSION['erreur']); ?></strong></p>
  <?php endif; ?>
  <?php if (!empty($_SESSION['info'])): ?>
    <p style="color:green;"><strong><?= htmlspecialchars($_SESSION['info']); unset($_SESSION['info']); ?></strong></p>
  <?php endif; ?>

  <?php
    // l'id utilisateur (provenant du contrôleur)
    $uid = isset($idUser) ? (int)$idUser : (int)($_GET['id'] ?? 0);
  ?>

  <?php if (empty($contrats)): ?>
    <p>Ce salarié n’a aucun contrat. Vous devez d’abord créer un contrat pour pouvoir associer un bulletin.</p>
    <p style="margin-top:10px;">
      <a href="index.php?uc=intervenants&action=contrats&id=<?= $uid ?>">← Retour aux contrats</a>
    </p>
  <?php else: ?>
    <form method="post" enctype="multipart/form-data" action="index.php?uc=intervenants&action=uploadBulletin&id=<?= $uid ?>">
      <div style="margin:8px 0;">
        <label for="id_contrat">Contrat :</label><br>
        <select name="id_contrat" id="id_contrat" required>
          <option value="">— choisir —</option>
          <?php foreach ($contrats as $c): ?>
            <option value="<?= (int)$c['IDCONTRAT'] ?>">
              <?= htmlspecialchars($c['TYPECONTRAT']) ?> (Contrat #<?= (int)$c['IDCONTRAT'] ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div style="margin:8px 0;">
        <label for="mois">Mois (1–12) :</label><br>
        <input type="number" name="mois" id="mois" min="1" max="12" required>
      </div>

      <div style="margin:8px 0;">
        <label for="annee">Année :</label><br>
        <input type="number" name="annee" id="annee" min="2000" max="2100" required>
      </div>

      <div style="margin:8px 0;">
        <label for="pdf">Fichier PDF :</label><br>
        <input type="file" name="pdf" id="pdf" accept="application/pdf" required>
      </div>

      <div style="margin-top:12px;">
        <button type="submit">Ajouter le bulletin</button>
        <a href="index.php?uc=intervenants&action=bulletins&id=<?= $uid ?>" style="margin-left:10px;">Annuler</a>
      </div>
    </form>
  <?php endif; ?>
</div>


