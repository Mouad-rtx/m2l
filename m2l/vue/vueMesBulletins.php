<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>

<header>
  <?php include 'haut.php'; ?>
</header>

<main style="max-width:900px;margin:24px auto;font-family:Arial;">
  <h2>Mes bulletins de salaire</h2>

  <?php if (empty($bulletins)): ?>
    <p>Aucun bulletin disponible pour le moment.</p>
  <?php else: ?>
    <table border="1" cellpadding="10" cellspacing="0" style="border-collapse:collapse;width:100%;background:#fff;">
      <thead>
        <tr style="background:#d0e4f5;">
          <th>Année</th>
          <th>Mois</th>
          <th>Contrat</th>
          <th>Fichier</th>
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
                <a href="uploads/<?= htmlspecialchars($b['BULLETINPDF']); ?>" target="_blank">Télécharger</a>
              <?php else: ?>
                <em>Non disponible</em>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <p style="margin-top:10px;"><a href="index.php">← Retour à l'accueil</a></p>
</main>

<footer>
  <?php include 'bas.php'; ?>
</footer>
