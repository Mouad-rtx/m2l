<?php
require_once 'modele/dao/accesDonnees.php';
require_once 'modele/dao/param.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['supprimer'])) {
        deleteFormation($mysqli, $_POST['IDFORMA']);
    }

    if (isset($_POST['ajouter'])) {
        insertFormation(
            $mysqli,
            $_POST['INTITULE'],
            $_POST['DESCRIPTIF'],
            $_POST['DUREE'],
            $_POST['DATEOUVERTINSCRIPTIONS'],
            $_POST['DATECLOTUREINSCRIPTIONS']
        );
    }
    if (isset($_POST['modifier'])) {
    // Mise à jour de la formation
    $stmt = $mysqli->prepare("UPDATE formation SET INTITULE = ?, DESCRIPTIF = ?, DUREE = ?, DATEOUVERTINSCRIPTIONS = ?, DATECLOTUREINSCRIPTIONS = ? WHERE IDFORMA = ?");
    if (!$stmt) {
        throw new Exception("Erreur de préparation : " . $mysqli->error);
    }

    $stmt->bind_param(
        "ssissi",
        $_POST['INTITULE'],
        $_POST['DESCRIPTIF'],
        $_POST['DUREE'],
        $_POST['DATEOUVERTINSCRIPTIONS'],
        $_POST['DATECLOTUREINSCRIPTIONS'],
        $_POST['IDFORMA']
    );

    $stmt->execute();
    $stmt->close();
}
}

$listeFormations = getAllFormations($mysqli);
ob_start();

foreach ($listeFormations as $formation) {
    echo '<div class="formation-container">';

    // Si on modifie cette formation
    if (isset($_POST['edit']) && $_POST['IDFORMA'] == $formation['IDFORMA']) {
        echo '<form method="post" class="formation-form">';
        echo '<input type="hidden" name="IDFORMA" value="' . $formation['IDFORMA'] . '">';
        echo '<input type="text" name="INTITULE" value="' . htmlspecialchars($formation['INTITULE']) . '">';
        echo '<input type="text" name="DESCRIPTIF" value="' . htmlspecialchars($formation['DESCRIPTIF']) . '">';
        echo '<input type="number" name="DUREE" value="' . htmlspecialchars($formation['DUREE']) . '">';
        echo '<input type="date" name="DATEOUVERTINSCRIPTIONS" value="' . htmlspecialchars($formation['DATEOUVERTINSCRIPTIONS']) . '">';
        echo '<input type="date" name="DATECLOTUREINSCRIPTIONS" value="' . htmlspecialchars($formation['DATECLOTUREINSCRIPTIONS']) . '">';
        echo '<button type="submit" name="modifier" class="formation-actions-btn btn-valider">Valider</button>';
        echo '<button type="submit" name="annuler" class="formation-actions-btn btn-annuler">Annuler</button>';


        echo '</form>';
    } else {
        // Affichage normal
        echo '<h3>' . htmlspecialchars($formation['INTITULE']) . '</h3>';
        echo '<p>' . htmlspecialchars($formation['DESCRIPTIF']) . '</p>';
        echo '<p>Durée : ' . htmlspecialchars($formation['DUREE']) . ' jours</p>';
        echo '<p>Inscriptions : du ' . htmlspecialchars($formation['DATEOUVERTINSCRIPTIONS']) . ' au ' . htmlspecialchars($formation['DATECLOTUREINSCRIPTIONS']) . '</p>';

        echo '<form method="post" class="formation-actions">';
        echo '<input type="hidden" name="IDFORMA" value="' . $formation['IDFORMA'] . '">';
        echo '<button type="submit" name="edit" class="formation-actions-btn btn-modifier">Modifier</button>';
        echo '<button type="submit" name="supprimer" class="formation-actions-btn btn-supprimer">Supprimer</button>';

        echo '</form>';
    }

    echo '</div>';
}


echo '<div class="ajouter-container">';
echo '<h3>Ajouter une formation</h3>';
echo '<form method="post" class="ajouter-form">';
echo '<input type="text" name="INTITULE" placeholder="Intitulé">';
echo '<input type="text" name="DESCRIPTIF" placeholder="Descriptif">';
echo '<input type="number" name="DUREE" placeholder="Durée">';
echo '<input type="date" name="DATEOUVERTINSCRIPTIONS">';
echo '<input type="date" name="DATECLOTUREINSCRIPTIONS">';
echo '<button type="submit" name="ajouter">Ajouter</button>';
echo '</form>';
echo '</div>';

$contenuFormations = ob_get_clean();
require_once 'vue/vueListeFormation.php' ;
