<?php
// ----- Accès RH obligatoire -----
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (empty($_SESSION['identification']) || empty($_SESSION['role']) || $_SESSION['role'] !== 'RH') {
    header("Location: index.php?uc=connexion");
    exit;
}

require_once 'modele/dao/param.php';

$action = $_GET['action'] ?? 'listerSalaries';

/* ===========================================================
   LISTE DES SALARIÉS / INTERVENANTS
   =========================================================== */
if ($action === 'listerSalaries') {
    // IDUSER exposé en alias IDSALARIE ; EMAIL vide si colonne inexistante
    $sql = "
        SELECT 
            s.IDUSER AS IDSALARIE,
            s.LOGIN,
            s.NOM,
            s.PRENOM,
            '' AS EMAIL
        FROM salarie s
        ORDER BY s.NOM, s.PRENOM
    ";
    $res = $mysqli->query($sql);
    $salaries = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

    require 'vue/vueListeSalaries.php';
    exit;
}

/* ===========================================================
   CONSULTATION DES CONTRATS D’UN SALARIÉ
   =========================================================== */
if ($action === 'contrats') {
    $idUser = (int)($_GET['id'] ?? 0);
    if ($idUser <= 0) { header("Location: index.php?uc=intervenants&action=listerSalaries"); exit; }

    $stmt = $mysqli->prepare("
        SELECT IDCONTRAT, IDUSER, TYPECONTRAT, DATEDEBUT, DATEFIN, NBHEURES
        FROM contrat
        WHERE IDUSER = ?
        ORDER BY DATEDEBUT DESC
    ");
    $stmt->bind_param("i", $idUser);
    $stmt->execute();
    $res = $stmt->get_result();
    $contrats = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

    require 'vue/vueIntervenantContrats.php';
    exit;
}

/* ===========================================================
   CONSULTATION DES BULLETINS D’UN SALARIÉ
   =========================================================== */
if ($action === 'bulletins') {
    $idUser = (int)($_GET['id'] ?? 0);
    if ($idUser <= 0) { header("Location: index.php?uc=intervenants&action=listerSalaries"); exit; }

    $stmt = $mysqli->prepare("
        SELECT b.IDBULLETIN, b.MOIS, b.ANNEE, b.BULLETINPDF, c.TYPECONTRAT
        FROM bulletin b
        JOIN contrat c ON c.IDCONTRAT = b.IDCONTRAT
        WHERE c.IDUSER = ?
        ORDER BY b.ANNEE DESC, b.MOIS DESC
    ");
    $stmt->bind_param("i", $idUser);
    $stmt->execute();
    $res = $stmt->get_result();
    $bulletins = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

    require 'vue/vueIntervenantBulletins.php';
    exit;
}

/* ===========================================================
   UPLOAD BULLETIN (GET formulaire / POST insertion)
   =========================================================== */
if ($action === 'uploadBulletin') {
    $idUser = (int)($_GET['id'] ?? 0);
    if ($idUser <= 0) { header("Location: index.php?uc=intervenants&action=listerSalaries"); exit; }

    // Afficher le formulaire avec les contrats de ce salarié
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $stmt = $mysqli->prepare("SELECT IDCONTRAT, TYPECONTRAT FROM contrat WHERE IDUSER = ? ORDER BY DATEDEBUT DESC");
        $stmt->bind_param("i", $idUser);
        $stmt->execute();
        $res = $stmt->get_result();
        $contrats = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

        require 'vue/vueUploadBulletinRH.php';
        exit;
    }

    // Traiter le POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idContrat = (int)($_POST['id_contrat'] ?? 0);
        $mois      = (int)($_POST['mois'] ?? 0);
        $annee     = (int)($_POST['annee'] ?? 0);

        if ($idContrat <= 0 || $mois <= 0 || $annee <= 0 || empty($_FILES['pdf']['name'])) {
            $_SESSION['erreur'] = "Champs manquants.";
            header("Location: index.php?uc=intervenants&action=uploadBulletin&id={$idUser}");
            exit;
        }

        $ext = strtolower(pathinfo($_FILES['pdf']['name'], PATHINFO_EXTENSION));
        if ($ext !== 'pdf') {
            $_SESSION['erreur'] = "Le fichier doit être un PDF.";
            header("Location: index.php?uc=intervenants&action=uploadBulletin&id={$idUser}");
            exit;
        }

        $dossier = 'uploads/';
        if (!is_dir($dossier)) { mkdir($dossier, 0777, true); }
        $fichier = uniqid('bulletin_', true) . '.pdf';
        $chemin  = $dossier . $fichier;

        if (!move_uploaded_file($_FILES['pdf']['tmp_name'], $chemin)) {
            $_SESSION['erreur'] = "Erreur lors du transfert du fichier.";
            header("Location: index.php?uc=intervenants&action=uploadBulletin&id={$idUser}");
            exit;
        }

        $stmt = $mysqli->prepare("INSERT INTO bulletin (IDCONTRAT, MOIS, ANNEE, BULLETINPDF) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $idContrat, $mois, $annee, $fichier);
        $ok = $stmt->execute();

        $_SESSION['info'] = $ok ? "Bulletin ajouté." : "Erreur lors de l’enregistrement.";
        header("Location: index.php?uc=intervenants&action=bulletins&id={$idUser}");
        exit;
    }
}

/* ===========================================================
   SUPPRIMER UN BULLETIN
   =========================================================== */
if ($action === 'deleteBulletin') {
    $idUser     = (int)($_GET['id'] ?? 0);
    $idBulletin = (int)($_GET['idb'] ?? 0);
    if ($idUser <= 0 || $idBulletin <= 0) { header("Location: index.php?uc=intervenants&action=listerSalaries"); exit; }

    // Option : supprimer aussi le fichier disque
    $pdf = $mysqli->query("SELECT BULLETINPDF FROM bulletin WHERE IDBULLETIN = ".$idBulletin)->fetch_assoc();
    if (!empty($pdf['BULLETINPDF']) && file_exists('uploads/'.$pdf['BULLETINPDF'])) {
        @unlink('uploads/'.$pdf['BULLETINPDF']);
    }

    $stmt = $mysqli->prepare("DELETE FROM bulletin WHERE IDBULLETIN = ?");
    $stmt->bind_param("i", $idBulletin);
    $stmt->execute();

    header("Location: index.php?uc=intervenants&action=bulletins&id=".$idUser);
    exit;
}

/* ===========================================================
   CRUD INTERVENANTS (ajout / modif / suppression)
   =========================================================== */

// --- Ajouter (form GET)
if ($action === 'addUser') {
    $roles = $mysqli->query("SELECT IDT, LIBELLEUSER FROM type_user ORDER BY LIBELLEUSER")->fetch_all(MYSQLI_ASSOC);
    require 'vue/vueFormIntervenant.php';
    exit;
}

// --- Créer (POST)
if ($action === 'createUser' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $login   = trim($_POST['login'] ?? '');
    $nom     = trim($_POST['nom'] ?? '');
    $prenom  = trim($_POST['prenom'] ?? '');
    $mdp     = $_POST['mdp'] ?? '';
    $idt     = (int)($_POST['idt'] ?? 0);
    $idLigue = (int)($_POST['idligue'] ?? 0);
    $idClub  = (int)($_POST['idclub'] ?? 0);

    if ($login === '' || $nom === '' || $prenom === '' || $mdp === '' || $idt === 0) {
        $_SESSION['erreur'] = "Champs obligatoires manquants.";
        header("Location: index.php?uc=intervenants&action=addUser");
        exit;
    }

    $hash = password_hash($mdp, PASSWORD_BCRYPT);
    $stmt = $mysqli->prepare("INSERT INTO salarie (LOGIN, NOM, PRENOM, MDP, IDT, IDLIGUE, IDCLUB) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssiii", $login, $nom, $prenom, $hash, $idt, $idLigue, $idClub);
    $ok = $stmt->execute();

    $_SESSION['info'] = $ok ? "Intervenant créé." : "Échec de la création.";
    header("Location: index.php?uc=intervenants&action=listerSalaries");
    exit;
}

// --- Modifier (form GET)
if ($action === 'editUser') {
    $idUser = (int)($_GET['id'] ?? 0);
    if ($idUser <= 0) { header("Location: index.php?uc=intervenants&action=listerSalaries"); exit; }

    $stmt = $mysqli->prepare("SELECT IDUSER, LOGIN, NOM, PRENOM, IDT, IDLIGUE, IDCLUB FROM salarie WHERE IDUSER = ?");
    $stmt->bind_param("i", $idUser);
    $stmt->execute();
    $userEdit = $stmt->get_result()->fetch_assoc();

    $roles = $mysqli->query("SELECT IDT, LIBELLEUSER FROM type_user ORDER BY LIBELLEUSER")->fetch_all(MYSQLI_ASSOC);
    require 'vue/vueFormIntervenant.php';
    exit;
}

// --- Mettre à jour (POST)
if ($action === 'updateUser' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $idUser  = (int)($_POST['iduser'] ?? 0);
    $login   = trim($_POST['login'] ?? '');
    $nom     = trim($_POST['nom'] ?? '');
    $prenom  = trim($_POST['prenom'] ?? '');
    $mdp     = $_POST['mdp'] ?? '';
    $idt     = (int)($_POST['idt'] ?? 0);
    $idLigue = (int)($_POST['idligue'] ?? 0);
    $idClub  = (int)($_POST['idclub'] ?? 0);

    if ($idUser <= 0 || $login === '' || $nom === '' || $prenom === '' || $idt === 0) {
        $_SESSION['erreur'] = "Champs obligatoires manquants.";
        header("Location: index.php?uc=intervenants&action=editUser&id=".$idUser);
        exit;
    }

    if ($mdp !== '') {
        $hash = password_hash($mdp, PASSWORD_BCRYPT);
        $stmt = $mysqli->prepare("UPDATE salarie SET LOGIN=?, NOM=?, PRENOM=?, MDP=?, IDT=?, IDLIGUE=?, IDCLUB=? WHERE IDUSER=?");
        $stmt->bind_param("ssssiiii", $login, $nom, $prenom, $hash, $idt, $idLigue, $idClub, $idUser);
    } else {
        $stmt = $mysqli->prepare("UPDATE salarie SET LOGIN=?, NOM=?, PRENOM=?, IDT=?, IDLIGUE=?, IDCLUB=? WHERE IDUSER=?");
        $stmt->bind_param("sssiiii", $login, $nom, $prenom, $idt, $idLigue, $idClub, $idUser);
    }
    $stmt->execute();

    $_SESSION['info'] = "Intervenant mis à jour.";
    header("Location: index.php?uc=intervenants&action=listerSalaries");
    exit;
}

// --- Supprimer intervenant (+ contrats + bulletins liés)
if ($action === 'deleteUser') {
    $idUser = (int)($_GET['id'] ?? 0);
    if ($idUser <= 0) { header("Location: index.php?uc=intervenants&action=listerSalaries"); exit; }

    // bulletins de tous ses contrats
    $ids = $mysqli->query("SELECT IDCONTRAT FROM contrat WHERE IDUSER = ".$idUser)->fetch_all(MYSQLI_ASSOC);
    if (!empty($ids)) {
        $in = implode(',', array_map(fn($r)=> (int)$r['IDCONTRAT'], $ids));
        $mysqli->query("DELETE FROM bulletin WHERE IDCONTRAT IN ($in)");
    }
    // contrats
    $stmt = $mysqli->prepare("DELETE FROM contrat WHERE IDUSER = ?");
    $stmt->bind_param("i", $idUser);
    $stmt->execute();

    // intervenant
    $stmt = $mysqli->prepare("DELETE FROM salarie WHERE IDUSER = ?");
    $stmt->bind_param("i", $idUser);
    $stmt->execute();

    $_SESSION['info'] = "Intervenant et éléments liés supprimés.";
    header("Location: index.php?uc=intervenants&action=listerSalaries");
    exit;
}

/* ===========================================================
   CRUD CONTRATS (ajout / modif / suppression)
   =========================================================== */

// --- Ajouter contrat (form GET)
if ($action === 'addContrat') {
    $idUser = (int)($_GET['id'] ?? 0);
    require 'vue/vueFormContrat.php';
    exit;
}

// --- Créer contrat (POST)
if ($action === 'createContrat' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $idUser    = (int)($_POST['iduser'] ?? 0);
    $type      = trim($_POST['typecontrat'] ?? '');
    $dateDebut = $_POST['datedebut'] ?? null;
    $dateFin   = $_POST['datefin'] ?? null;
    $nbHeures  = (int)($_POST['nbheures'] ?? 0);

    $stmt = $mysqli->prepare("INSERT INTO contrat (IDUSER, TYPECONTRAT, DATEDEBUT, DATEFIN, NBHEURES) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isssi", $idUser, $type, $dateDebut, $dateFin, $nbHeures);
    $stmt->execute();

    header("Location: index.php?uc=intervenants&action=contrats&id=".$idUser);
    exit;
}

// --- Modifier contrat (form GET)
if ($action === 'editContrat') {
    $idContrat = (int)($_GET['idc'] ?? 0);
    $stmt = $mysqli->prepare("SELECT * FROM contrat WHERE IDCONTRAT = ?");
    $stmt->bind_param("i", $idContrat);
    $stmt->execute();
    $contratEdit = $stmt->get_result()->fetch_assoc();
    require 'vue/vueFormContrat.php';
    exit;
}

// --- Mettre à jour contrat (POST)
if ($action === 'updateContrat' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $idContrat = (int)($_POST['idcontrat'] ?? 0);
    $idUser    = (int)($_POST['iduser'] ?? 0);
    $type      = trim($_POST['typecontrat'] ?? '');
    $dateDebut = $_POST['datedebut'] ?? null;
    $dateFin   = $_POST['datefin'] ?? null;
    $nbHeures  = (int)($_POST['nbheures'] ?? 0);

    $stmt = $mysqli->prepare("UPDATE contrat SET TYPECONTRAT=?, DATEDEBUT=?, DATEFIN=?, NBHEURES=? WHERE IDCONTRAT=?");
    $stmt->bind_param("sssii", $type, $dateDebut, $dateFin, $nbHeures, $idContrat);
    $stmt->execute();

    header("Location: index.php?uc=intervenants&action=contrats&id=".$idUser);
    exit;
}

// --- Supprimer contrat (supprime aussi ses bulletins)
if ($action === 'deleteContrat') {
    $idContrat = (int)($_GET['idc'] ?? 0);
    $idUser    = (int)($_GET['id'] ?? 0);

    // suppr bulletins
    $stmt = $mysqli->prepare("DELETE FROM bulletin WHERE IDCONTRAT = ?");
    $stmt->bind_param("i", $idContrat);
    $stmt->execute();

    // suppr contrat
    $stmt = $mysqli->prepare("DELETE FROM contrat WHERE IDCONTRAT = ?");
    $stmt->bind_param("i", $idContrat);
    $stmt->execute();

    header("Location: index.php?uc=intervenants&action=contrats&id=".$idUser);
    exit;
}

// Fallback
header("Location: index.php?uc=intervenants&action=listerSalaries");
exit;
