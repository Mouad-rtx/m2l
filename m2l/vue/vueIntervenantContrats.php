<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>


<div style="max-width:900px;margin:16px auto;font-family:Arial;">
  <h2>Contrats du salarié #<?= (int)$idUser ?></h2>

  <p style="margin-bottom:10px;">
    <a href="index.php?uc=intervenants&action=addContrat&id=<?= (int)$idUser ?>">+ Ajouter un contrat</a>
  </p>

  <?php if (empty($contrats)): ?>
    <p>Aucun contrat pour cet intervenant.</p>
  <?php else: ?>
    <table border="1" cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse;background:#fff;">
      <thead style="background:#d0e4f5;">
        <tr>
          <th>Type</th>
          <th>Date début</th>
          <th>Date fin</th>
          <th>Heures</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($contrats as $c): ?>
          <tr>
            <td><?= htmlspecialchars($c['TYPECONTRAT']) ?></td>
            <td><?= htmlspecialchars($c['DATEDEBUT']) ?></td>
            <td><?= htmlspecialchars($c['DATEFIN'] ?? '') ?></td>
            <td><?= htmlspecialchars($c['NBHEURES']) ?></td>
            <td>
              <a href="index.php?uc=intervenants&action=editContrat&idc=<?= (int)$c['IDCONTRAT'] ?>">Modifier</a> |
              <a href="index.php?uc=intervenants&action=deleteContrat&idc=<?= (int)$c['IDCONTRAT'] ?>&id=<?= (int)$idUser ?>"
                 onclick="return confirm('Supprimer ce contrat ? Les bulletins liés seront supprimés.');">
                 Supprimer
              </a>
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


