<?php
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}
?>

<header>
    <?php include 'haut.php'; ?>
</header>

<main style="max-width:980px;margin:24px auto;font-family:Arial;">

    <h2>Liste des salariés</h2>

    <!-- Bouton d'ajout -->
    <p style="margin:0 0 10px 0;">
        <a href="index.php?uc=intervenants&action=addUser">+ Ajouter un intervenant</a>
    </p>

    <?php if (empty($salaries)): ?>
        <p>Aucun salarié trouvé.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%;background:#fff;">
            <thead>
                <tr style="background:#d0e4f5;">
                    <th>ID</th>
                    <th>Login</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($salaries as $s): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['IDSALARIE']) ?></td>
                        <td><?= htmlspecialchars($s['LOGIN']) ?></td>
                        <td><?= htmlspecialchars($s['NOM']) ?></td>
                        <td><?= htmlspecialchars($s['PRENOM']) ?></td>
                        <td>
                            <a href="index.php?uc=intervenants&action=contrats&id=<?= (int)$s['IDSALARIE'] ?>">Contrats</a> |
                            <a href="index.php?uc=intervenants&action=bulletins&id=<?= (int)$s['IDSALARIE'] ?>">Bulletins</a> |
                            <a href="index.php?uc=intervenants&action=editUser&id=<?= (int)$s['IDSALARIE'] ?>">Modifier</a> |
                            <a href="index.php?uc=intervenants&action=deleteUser&id=<?= (int)$s['IDSALARIE'] ?>"
                               onclick="return confirm('Supprimer cet intervenant ? (Contrats et bulletins liés seront supprimés)');">
                               Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <p style="margin-top:10px;">
        <a href="index.php">Retour à l'accueil</a>
    </p>

</main>

<footer>
    <?php include 'bas.php'; ?>
</footer>
