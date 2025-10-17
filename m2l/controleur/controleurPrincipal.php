<?php
require_once 'modele/dao/accesDonnees.php';

// 1) Choix de l'onglet principal
if (isset($_GET['m2lMP'])) {
    $_SESSION['m2lMP'] = $_GET['m2lMP'];
} elseif (!isset($_SESSION['m2lMP'])) {
    $_SESSION['m2lMP'] = "accueil"; // par défaut
}

// 2) Construction du menu principal
$m2lMP = new Menu("m2lMP");
$m2lMP->ajouterComposant($m2lMP->creerItemLien("accueil", "Accueil"));
$m2lMP->ajouterComposant($m2lMP->creerItemLien("services", "Services"));
$m2lMP->ajouterComposant($m2lMP->creerItemLien("locaux", "Locaux"));
$m2lMP->ajouterComposant($m2lMP->creerItemLien("ligues", "Ligues"));

// 3) Menu selon le rôle utilisateur
if (isset($_SESSION['identification'])) {

    $userVerif = getUserByLogin($mysqli, $_SESSION['identification']);
    $role = $userVerif['LIBELLEUSER'] ?? '';

    if ($role === 'Président') {
        $m2lMP->ajouterComposant($m2lMP->creerItemLien("formation", "Formation"));
    } 
    elseif ($role === 'Membre actif') {
        $m2lMP->ajouterComposant($m2lMP->creerItemLien("formationUser", "Formation"));
    } 
    elseif ($role === 'RH') {
        // Pour le RH : Espace RH et gestion des intervenants
        $m2lMP->ajouterComposant($m2lMP->creerItemLien("intervenants", "Intervenants"));
    } 
    if ($role == 'Benevole') {
        $m2lMP->ajouterComposant($m2lMP->creerItemLien("contrats", "Mes contrats"));
        $m2lMP->ajouterComposant($m2lMP->creerItemLien("bulletins", "Mes bulletins"));
    }
  
    // Login + bouton Déconnexion
    $userName = htmlspecialchars($_SESSION['identification']);
    $m2lMP->ajouterComposant($m2lMP->creerItemLien("moncompte", $userName));
    $m2lMP->ajouterComposant($m2lMP->creerItemLien("logout", "Déconnexion"));

} else {
    $m2lMP->ajouterComposant($m2lMP->creerItemLien("connexion", "Se connecter"));
}

// Génération du menu final
$menuPrincipalM2L = $m2lMP->creerMenu($_SESSION['m2lMP'], 'm2lMP');


    include_once dispatcher::dispatch($_SESSION['m2lMP']);

