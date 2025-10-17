<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header>
    <?php include 'haut.php'; ?>
</header>

<main style="max-width:900px;margin:24px auto;font-family:Arial;">
    <h2>Mon compte</h2>

    <?php
    // Sécurité douce : si $user n'est pas fourni, on affiche un message
    if (!isset($user) || !is_array($user)) {
        echo '<p>Impossible d\'afficher vos informations pour le moment.</p>';
    } else {
        // Statut (on privilégie LIBELLEUSER si dispo, sinon on devine)
        $statut = $user['LIBELLEUSER'] ?? (
            (isset($user['IDT']) && (int)$user['IDT'] === 18) ? 'RH' : 'Bénévole'
        );

        // Valeurs affichées
        $login   = htmlspecialchars($user['LOGIN']   ?? '');
        $nom     = htmlspecialchars($user['NOM']     ?? '');
        $prenom  = htmlspecialchars($user['PRENOM']  ?? '');
        $ligue   = htmlspecialchars($user['IDLIGUE'] ?? '—');
        $club    = htmlspecialchars($user['IDCLUB']  ?? '—');
    ?>
        <table border="1" cellpadding="10" cellspacing="0" style="border-collapse:collapse;width:100%;background:#fff;">
            <thead>
                <tr style="background:#d0e4f5;">
                    <th style="width:30%;">Champ</th>
                    <th>Valeur</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Statut</td>
                    <td><?php echo $statut; ?></td>
                </tr>
                <tr>
                    <td>Identifiant</td>
                    <td><?php echo $login; ?></td>
                </tr>
                <tr>
                    <td>Nom</td>
                    <td><?php echo $nom; ?></td>
                </tr>
                <tr>
                    <td>Prénom</td>
                    <td><?php echo $prenom; ?></td>
                </tr>
                <tr>
                    <td>Ligue rattachée</td>
                    <td><?php echo $ligue; ?></td>
                </tr>
                <tr>
                    <td>Club rattaché</td>
                    <td><?php echo $club; ?></td>
                </tr>
            </tbody>
        </table>

    <?php } ?>

    <p style="margin-top:12px;">
        <a href="index.php">← Retour à l'accueil</a>
    </p>
</main>

<footer>
    <?php include 'bas.php'; ?>
</footer>
