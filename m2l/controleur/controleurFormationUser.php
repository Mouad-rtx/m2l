<?php
require_once 'modele/dao/accesDonnees.php';
require_once 'modele/dao/param.php'; // contient $mysqli

$login = $_SESSION['identification'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['inscription'])) {
        inscrireUser($mysqli, $_POST['IDFORMA'], $login);
    }

    if (isset($_POST['annulerInscription'])) {
        desinscrireUser($mysqli, $_POST['IDFORMA'], $login);
    }
}

$formations = getFormations($mysqli);
ob_start();

// $aujourdHui = date('Y-m-d');


foreach ($formations as $formation) {
    // if ($formation['DATECLOTUREINSCRIPTIONS'] < $aujourdHui) {
    //     continue; // ⛔ Ne pas afficher cette formation
    // }
    $inscrit = isUserInscrit($mysqli, $formation['IDFORMA'], $login);

    echo '<div class="formation-container">';
    echo '<h3>' . htmlspecialchars($formation['INTITULE']) . '</h3>';
    echo '<p>' . htmlspecialchars($formation['DESCRIPTIF']) . '</p>';
    echo '<p>Durée : ' . htmlspecialchars($formation['DUREE']) . ' jours</p>';
    echo '<p>Inscriptions : du ' . htmlspecialchars($formation['DATEOUVERTINSCRIPTIONS']) . ' au ' . htmlspecialchars($formation['DATECLOTUREINSCRIPTIONS']) . '</p>';
    $placesRestantes = $formation['EFFECTIF'] - getNombreInscritsAcceptes($mysqli, $formation['IDFORMA']);
    echo '<p>Places restantes : ' . $placesRestantes . '</p>';

    echo '<p class="inscription-status">' . ($inscrit ? '✅ INSCRIT' : '❌ NON INSCRIT') . '</p>';

    echo '<form method="post">';
    echo '<input type="hidden" name="IDFORMA" value="' . $formation['IDFORMA'] . '">';

    if ($inscrit) {
        echo '<button type="submit" name="annulerInscription" class="btn-annuler">Annuler l\'inscription</button>';
    } else {
        echo '<button type="submit" name="inscription" class="btn-inscrire">S\'inscrire</button>';
    }

    echo '</form>';
    echo '</div>';
}

$contenuUserFormation = ob_get_clean();
require_once 'vue/vueFormationUser.php' ;
