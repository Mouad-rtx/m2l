<?php
// controleur/controleurMonCompte.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (empty($_SESSION['identification'])) {
    header('Location: index.php?uc=connexion');
    exit;
}

require_once 'modele/dao/param.php';

// Récupère l'utilisateur par son LOGIN (identification en session)
$sql = "
    SELECT 
        s.IDUSER, 
        s.LOGIN, 
        s.NOM, 
        s.PRENOM, 
        s.IDLIGUE, 
        s.IDCLUB, 
        s.IDT,
        tu.LIBELLEUSER
    FROM salarie s
    LEFT JOIN type_user tu ON tu.IDT = s.IDT
    WHERE s.LOGIN = ?
    LIMIT 1
";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $_SESSION['identification']);
$stmt->execute();
$res  = $stmt->get_result();
$user = $res ? $res->fetch_assoc() : null;

// Passe à la vue (la vue gère si $user est null)
require 'vue/vueMonCompte.php';
