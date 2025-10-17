<?php
// Définition des variables de connexion
class Param {
	public static $user = 'root';
	public static $pass = '';
	public static $dsn = 'mysql:host=localhost;dbname=mlr1v2;charset=utf8';
}

// Connexion MySQL
$mysqli = new mysqli("localhost", "root", "", "mlr1v2");

// Vérifie si la connexion marche
if ($mysqli->connect_errno) {
    die("Erreur MySQL : " . $mysqli->connect_error);
}

// Encodage UTF-8
$mysqli->set_charset("utf8");
?>
