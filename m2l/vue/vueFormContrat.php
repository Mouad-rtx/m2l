<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>


<div style="max-width:720px;margin:16px auto;font-family:Arial;">
  <h2><?= isset($contratEdit) ? "Modifier le contrat #".(int)$contratEdit['IDCONTRAT'] : "Ajouter un contrat" ?></h2>

  <!-- Messages -->
  <?php if (!empty($_SESSION['erreur'])): ?>
    <p style="color:#b00;"><strong><?= htmlspecialchars($_SESSION['erreur']); unset($_SESSION['erreur']); ?></strong></p>
  <?php endif; ?>
  <?php if (!empty($_SESSION['info'])): ?>
    <p style="color:green;"><strong><?= htmlspecialchars($_SESSION['info']); unset($_SESSION['info']); ?></strong></p>
  <?php endif; ?>

  <form method="post" action="index.php?uc=intervenants&action=<?= isset($contratEdit) ? 'updateContrat' : 'createContrat' ?>">
    <?php if (isset($contratEdit)): ?>
      <input type="hidden" name="idcontrat" value="<?= (int)$contratEdit['IDCONTRAT'] ?>">
      <input type="hidden" name="iduser" value="<?= (int)$contratEdit['IDUSER'] ?>">
    <?php else: ?>
      <input type="hidden" name="iduser" value="<?= (int)($_GET['id'] ?? 0) ?>">
    <?php endif; ?>

    <div style="margin:8px 0;">
      <label>Type de contrat :</label><br>
      <input type="text" name="typecontrat" required value="<?= htmlspecialchars($contratEdit['TYPECONTRAT'] ?? '') ?>">
    </div>

    <div style="margin:8px 0;">
      <label>Date de début :</label><br>
      <input type="date" name="datedebut" required value="<?= htmlspecialchars($contratEdit['DATEDEBUT'] ?? '') ?>">
    </div>

    <div style="margin:8px 0;">
      <label>Date de fin :</label><br>
      <input type="date" name="datefin" value="<?= htmlspecialchars($contratEdit['DATEFIN'] ?? '') ?>">
    </div>

    <div style="margin:8px 0;">
      <label>Nombre d'heures :</label><br>
      <input type="number" name="nbheures" min="0" value="<?= htmlspecialchars($contratEdit['NBHEURES'] ?? 0) ?>">
    </div>

    <div style="margin-top:12px;">
      <button type="submit"><?= isset($contratEdit) ? "Enregistrer les modifications" : "Créer le contrat" ?></button>
      <a href="index.php?uc=intervenants&action=contrats&id=<?= isset($contratEdit) ? (int)$contratEdit['IDUSER'] : (int)($_GET['id'] ?? 0) ?>" style="margin-left:10px;">Annuler</a>
    </div>
  </form>
</div>


