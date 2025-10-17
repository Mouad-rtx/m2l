<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// on récupère l'id du salarié depuis le contrôleur si dispo, sinon depuis GET
$idUser = isset($idUser) ? (int)$idUser : (int)($_GET['id'] ?? 0);

<main>
  <div style="max-width:980px;margin:16px auto;font-family:Arial;">
    <h2>Bulletins du salarié #<?= $idUser ?></h2>

    <?php if (!empty($_SESSION['info'])): ?>
      <div style="margin:8px 0;padding:8px;border:1px solid #b6e3b6;background:#e9f9e9;color:#256029;">
        <?= htmlspecialchars($_SESSION['info']); unset($_SESSION['info']); ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['erreur'])): ?>
      <div style="margin:8px 0;padding:8px;border:1px solid #f5b5b5;background:#ffeeee;color:#8a1f1f;">
        <?= htmlspecialchars($_SESSION['erreur']); unset($_SESSION['erreur']); ?>
      </div>
    <?php endif; ?>

    <p style="margin:0 0 10px 0;">
      <a href="index.php?uc=intervenants&action=addBulletin&id=<?= $idUser ?>">
        + Ajouter un bulletin
      </a>
    </p>

    <?php if (empty($bulletins)): ?>
      <p>Aucun bulletin.</p>
    <?php else: ?>
      <table border="1" cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse;background:#fff;">
        <thead style="background:#d0e4f5;">
          <tr>
            <th>Année</th>
            <th>Mois</th>
            <th>Contrat</th>
            <th>Fichier</th>
            <th>Actions</th>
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
                <a href="index.php?uc=intervenants&action=editBulletin&id=<?= $idUser ?>&idb=<?= (int)$b['IDBULLETIN'] ?>">
                  Modifier
                </a>
                |
                <a href="index.php?uc=intervenants&action=deleteBulletin&id=<?= $idUser ?>&idb=<?= (int)$b['IDBULLETIN'] ?>"
                   onclick="return confirm('Supprimer ce bulletin ?');">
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

