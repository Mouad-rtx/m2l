<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>

<header>
  <?php include 'haut.php'; ?>
</header>

<main style="max-width:900px;margin:24px auto;font-family:Arial;">
  <h2>Mes contrats</h2>

  <?php if (empty($contrats)): ?>
    <p>Aucun contrat trouvé.</p>
  <?php else: ?>
    <table border="1" cellpadding="10" cellspacing="0" style="border-collapse:collapse;width:100%;background:#fff;">
      <thead>
        <tr style="background:#d0e4f5;">
          <th>Type</th>
          <th>Date début</th>
          <th>Date fin</th>
          <th>Nombre d'heures</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($contrats as $c): ?>
          <tr>
            <td><?= htmlspecialchars($c['TYPECONTRAT']) ?></td>
            <td><?= htmlspecialchars($c['DATEDEBUT']) ?></td>
            <td><?= htmlspecialchars($c['DATEFIN'] ?? '') ?></td>
            <td><?= htmlspecialchars($c['NBHEURES']) ?></td>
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
