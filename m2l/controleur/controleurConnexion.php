<?php
// ---------- SESSION ----------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si déjà connecté → accueil
if (!empty($_SESSION['identification'])) {
    $_SESSION['m2lMP'] = "accueil";
    header("Location: index.php");
    exit;
}

// ---------- ACCÈS BDD ----------
require_once 'modele/dao/param.php';

// ---------- FORMULAIRE (affichage) ----------
$formulaireConnexion = new Formulaire('post', 'index.php?uc=connexion', 'fConnexion', 'fConnexion');

$formulaireConnexion->ajouterComposantLigne($formulaireConnexion->creerLabel('Identifiant :'));
$formulaireConnexion->ajouterComposantLigne($formulaireConnexion->creerInputTexte('login', 'login', '', 1, 'Entrez votre identifiant', ''));
$formulaireConnexion->ajouterComposantTab();

$formulaireConnexion->ajouterComposantLigne($formulaireConnexion->creerLabel('Mot de Passe :'));
$formulaireConnexion->ajouterComposantLigne($formulaireConnexion->creerInputMdp('mdp', 'mdp', 1, 'Entrez votre mot de passe', ''));
$formulaireConnexion->ajouterComposantTab();

$formulaireConnexion->ajouterComposantLigne($formulaireConnexion->creerInputSubmit('submitConnex', 'submitConnex', 'Valider'));
$formulaireConnexion->ajouterComposantTab();

$formulaireConnexion->ajouterComposantLigne($formulaireConnexion->creerMessage(isset($_SESSION['erreur']) ? $_SESSION['erreur'] : ''));
$formulaireConnexion->ajouterComposantTab();

$formulaireConnexion->creerFormulaire();

// On affiche la vue (le traitement POST continue en dessous si nécessaire)
require_once 'vue/vueConnexion.php';

// ---------- TRAITEMENT (POST) ----------
if (isset($_POST['submitConnex'])) {

    // 1) Vérif champs
    if (empty($_POST['login']) || empty($_POST['mdp'])) {
        $_SESSION['erreur'] = "Veuillez remplir tous les champs.";
        header("Location: index.php?uc=connexion");
        exit;
    }

    $login = trim($_POST['login']);
    $mdp   = $_POST['mdp'];

    // 2) Récup utilisateur
    // (colonne LOGIN dans la table salarie ; adapter si ta colonne s'appelle autrement)
    $stmt = $mysqli->prepare("SELECT * FROM salarie WHERE LOGIN = ?");
    if (!$stmt) {
        $_SESSION['erreur'] = "Erreur serveur (préparation).";
        header("Location: index.php?uc=connexion");
        exit;
    }
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $result = $stmt->get_result();
    $user   = $result->fetch_assoc();
    $stmt->close();

    // 3) Vérif mot de passe
    if ($user && password_verify($mdp, $user['MDP'])) {

        // 4) Variables de session
        $_SESSION['identification'] = $user['LOGIN'];      // login
        $_SESSION['id_salarie']     = (int)$user['IDUSER']; // id du salarié
        $_SESSION['idt']            = isset($user['IDT']) ? (int)$user['IDT'] : null;

        // Rôle RH si IDT = 18, sinon USER (salarié/bénévole)
        $_SESSION['role'] = (!empty($_SESSION['idt']) && $_SESSION['idt'] === 18) ? 'RH' : 'USER';

        // Nettoie un éventuel cookie visiteur
        if (isset($_COOKIE['guest_token'])) {
            setcookie("guest_token", "", time() - 3600, "/");
        }

        // 5) Redirection accueil
        unset($_SESSION['erreur']);
        $_SESSION['m2lMP'] = "accueil";
        header("Location: index.php");
        exit;

    } else {
        // Mauvais identifiants
        $_SESSION['erreur'] = "Identifiant ou mot de passe incorrect.";
        header("Location: index.php?uc=connexion");
        exit;
    }
}
