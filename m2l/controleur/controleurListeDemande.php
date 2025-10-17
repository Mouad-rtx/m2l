<?php
require_once 'modele/dao/accesDonnees.php';
require_once 'modele/dao/param.php'; // contient $mysqli

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$login = $_SESSION['identification'];

$role = getUserRole($mysqli, $login);
if ($role !== 'Président') {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['changerEtat'])) {
    $idForma = $_POST['idForma'];
    $idUser = $_POST['idUser'];
    $type = $_POST['type'];
    $etat = $_POST['etat'];

    // Vérifier effectif
    $effectifMax = getEffectifFormation($mysqli, $idForma);
    $inscrits = getNombreInscritsAcceptes($mysqli, $idForma);

    if ($etat === 'ACCEPTE' && $inscrits >= $effectifMax) {
        $message = "⚠️ Effectif maximum atteint pour la formation $idForma.";
    } else {
        updateEtatDemande($mysqli, $idForma, $idUser, $type, $etat);
        $message = "✅ État mis à jour.";
    }
}

$formations = getFormations($mysqli);
ob_start();

foreach ($formations as $formation) {
    $idForma = $formation['IDFORMA'];
    $dateFin = $formation['DATECLOTUREINSCRIPTIONS'];
    $aujourdHui = date('Y-m-d');
    $placesRestantes = $formation['EFFECTIF'] - getNombreInscritsAcceptes($mysqli, $idForma);

    echo '<div class="formation-container">';
    echo '<h3>' . htmlspecialchars($formation['INTITULE']) . '</h3>';
    echo '<p>Clôture : ' . htmlspecialchars($dateFin) . '</p>';
    echo '<p>Effectif max : ' . $formation['EFFECTIF'] . '</p>';
    echo '<p>Places restantes : ' . $placesRestantes . '</p>';

    if (strtotime($dateFin) < strtotime($aujourdHui)) {
        $demandes = getDemandesPourFormation($mysqli, $idForma);

        if (empty($demandes)) {
            echo '<p class="no-demandes">Aucune demande d\'inscription pour cette formation.</p>';
        } else {
            echo '<table class="table-demandes">';
            echo '<tr><th>Nom</th><th>Prénom</th><th>Type</th><th>État</th><th>Action</th></tr>';

            foreach ($demandes as $demande) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($demande['nom']) . '</td>';
                echo '<td>' . htmlspecialchars($demande['prenom']) . '</td>';
                echo '<td>' . htmlspecialchars($demande['type']) . '</td>';
                echo '<td>' . htmlspecialchars($demande['codeEtat']) . '</td>';
                echo '<td>
                    <form method="post">
                        <input type="hidden" name="idForma" value="' . $idForma . '">
                        <input type="hidden" name="idUser" value="' . $demande['idUser'] . '">
                        <input type="hidden" name="type" value="' . $demande['type'] . '">
                        <select name="etat">
                            <option value="ACCEPTE">Accepter</option>
                            <option value="REFUSE">Refuser</option>
                        </select>
                        <button type="submit" name="changerEtat">Valider</button>
                    </form>
                </td>';
                echo '</tr>';
            }

            echo '</table>';
        }
    } else {
        echo '<p>⏳ Inscriptions encore ouvertes. Les demandes seront modifiables après le ' . htmlspecialchars($dateFin) . '</p>';
    }

    echo '</div>';
}

$contenuListeDemande = ob_get_clean();
require_once 'vue/vueListeDemande.php' ;
