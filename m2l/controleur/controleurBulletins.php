<?php
// on démarre la session si ce n’est pas déjà fait
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// on vérifie que l’utilisateur est connecté
if (!isset($_SESSION['identification'])) {
    header("Location: index.php?m2lMP=connexion");
    exit;
}

require_once 'modele/dao/param.php';

// récupérer l'id du salarié connecté (stocké dans la session lors de la connexion)
$idSalarie = $_SESSION['id_salarie'];

// récupérer les bulletins liés à ce salarié via la table contrat
$idSalarie = (int) $_SESSION['id_salarie'];

$sql = "SELECT 
          b.IDBULLETIN,
          b.MOIS,
          b.ANNEE,
          b.BULLETINPDF,
          c.TYPECONTRAT
        FROM bulletin b
        INNER JOIN contrat c ON c.IDCONTRAT = b.IDCONTRAT
        WHERE c.IDUSER = ?
        ORDER BY b.ANNEE DESC, b.MOIS DESC";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $idSalarie);
$stmt->execute();
$bulletins = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);


require 'vue/vueMesBulletins.php';


// ===== AJOUT : Upload d’un bulletin (réservé RH) =====
if (isset($_GET['action']) && $_GET['action'] === 'upload' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    // Vérifie que la RH est connectée (tu pourras adapter ce test si tu as un rôle)
    if (!isset($_SESSION['identification'])) {
        header("Location: index.php?m2lMP=connexion");
        exit;
    }

    require_once 'modele/dao/param.php';

    // Récupère les champs du formulaire
    $idContrat = intval($_POST['id_contrat']);
    $mois = intval($_POST['mois']);
    $annee = intval($_POST['annee']);

    // Vérifie qu’un fichier a bien été envoyé
    if (!empty($_FILES['pdf']['name'])) {
        $nomFichier = basename($_FILES['pdf']['name']);
        $extension = strtolower(pathinfo($nomFichier, PATHINFO_EXTENSION));

        // Vérifie que c’est bien un PDF
        if ($extension === 'pdf') {
            // Dossier de destination
            $dossier = 'uploads/';
            if (!is_dir($dossier)) {
                mkdir($dossier, 0777, true); // crée le dossier si inexistant
            }

            // Nom unique pour éviter les doublons
            $nouveauNom = uniqid('bulletin_', true) . '.pdf';
            $chemin = $dossier . $nouveauNom;

            // Déplace le fichier vers le dossier uploads
            if (move_uploaded_file($_FILES['pdf']['tmp_name'], $chemin)) {

                // Enregistre dans la base
                $stmt = $mysqli->prepare("INSERT INTO bulletin (IDCONTRAT, MOIS, ANNEE, BULLETINPDF) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("iiis", $idContrat, $mois, $annee, $nouveauNom);

                if ($stmt->execute()) {
                    $msg = "Bulletin ajouté avec succès.";
                } else {
                    $msg = "Erreur lors de l’enregistrement dans la base.";
                }

                $stmt->close();

            } else {
                $msg = "Erreur lors du transfert du fichier.";
            }
        } else {
            $msg = "Le fichier doit être au format PDF.";
        }
    } else {
        $msg = "Veuillez sélectionner un fichier.";
    }

    // Affiche le message dans la vue d’upload
    require 'vue/vueUploadBulletin.php';
}
