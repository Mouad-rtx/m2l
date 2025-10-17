<?php
require_once 'modele/dao/param.php'; // contient $mysqli
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['identification'])) {
    $_SESSION['m2lMP'] = "accueil";
    header("Location: index.php?m2lMP=accueil");
    exit;
}





// // === Inclure la vue qui affichera le tableau dans <main> ===
require_once(__DIR__ . '/../vue/vueFormation.php');
// ?>
