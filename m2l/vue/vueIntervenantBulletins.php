<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>

<div style="max-width:900px;margin:16px auto;font-family:Arial;">
  <h2>Bulletins du salarié #<?= htmlspecialchars($idUser) ?></h2>

  <p>
    <a href="index.php?uc=intervenants&action=uploadBulletin&id=<?= (int)$idUser ?>">Uploader un bulletin (PDF)</a>
  </p>

  <?php if (empty($bulletins)): ?>
    <p>Aucun bulletin pour ce salarié.</p>
  <?php else: ?>
    <table border="1" cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse;background:#fff;">
      <thead style="background:#d0e4f5;">
        <tr>
          <th>Année</th>
          <th>Mois</th>
          <th>Contrat</th>
          <th>Fichier</th>
          <th>Actions</th> <!-- ✅ colonne ajoutée -->
        </tr>
      </thead>
      <tbody>
        <?php foreach ($bulletins as $b): ?>
          <tr>
            <td><?= htmlspecialchars($b['ANNEE']) ?></td>
            <td><?= htmlspecialchars($b['MOIS']) ?></td>
            <td><?= htmlspecialchars($b['TYPECONTRAT']) ?></td>
            <td>
              <?php if (!empty($b['BULLETINPDF'])): ?>
                <a href="uploads/<?= htmlspecialchars($b['BULLETINPDF']) ?>" target="_blank">Télécharger</a>
              <?php else: ?>
                <em>Non disponible</em>
              <?php endif; ?>
            </td>
            <td>
              <a href="index.php?uc=intervenants&action=deleteBulletin&idb=<?= (int)$b['IDBULLETIN'] ?>&id=<?= (int)$idUser ?>"
                 onclick="return confirm('Supprimer ce bulletin ?');">Supprimer</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <p style="margin-top:10px;">
    <a href="index.php?uc=intervenants&action=listerSalaries">← Retour à la liste</a>
  </p>
</div>
