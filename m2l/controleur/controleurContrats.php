<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (empty($_SESSION['identification'])) { header("Location: index.php?uc=connexion"); exit; }

require_once 'modele/dao/param.php';

$idUser = (int)($_SESSION['id_salarie'] ?? 0);
if ($idUser <= 0) {
    $erreurContrats = "Impossible d’identifier votre compte (id_salarie manquant). Reconnectez-vous.";
    $contrats = [];
    require 'vue/vueMesContrats.php';
    exit;
}

$sql = "
  SELECT IDCONTRAT, TYPECONTRAT, DATEDEBUT, DATEFIN, NBHEURES
  FROM contrat
  WHERE IDUSER = ?
  ORDER BY DATEDEBUT DESC
";
$stmt = $mysqli->prepare($sql);
if (!$stmt) {
    $erreurContrats = "Erreur SQL (prepare) : " . $mysqli->error;
    $contrats = [];
    require 'vue/vueMesContrats.php';
    exit;
}
$stmt->bind_param("i", $idUser);
if (!$stmt->execute()) {
    $erreurContrats = "Erreur SQL (execute) : " . $stmt->error;
    $contrats = [];
    require 'vue/vueMesContrats.php';
    exit;
}
$res = $stmt->get_result();
$contrats = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

require 'vue/vueMesContrats.php';
