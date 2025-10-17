<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Besoin de la connexion MySQL pour vérifier s'il y a des contrats
require_once __DIR__ . '/../modele/dao/param.php';

// Petites aides
$isLogged   = isset($_SESSION['identification']);
$idUser     = isset($_SESSION['id_salarie']) ? (int)$_SESSION['id_salarie'] : 0;
$idt        = isset($_SESSION['idt']) ? (int)$_SESSION['idt'] : 0; // 18 = RH d'après toi
$isRH       = ($idt === 18);

// Détecter s'il y a au moins un contrat pour l'utilisateur connecté
$hasContracts = false;
if ($isLogged && $idUser > 0) {
    if ($stmt = $mysqli->prepare("SELECT COUNT(*) AS nb FROM contrat WHERE IDUSER = ?")) {
        $stmt->bind_param("i", $idUser);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $hasContracts = !empty($res['nb']) && (int)$res['nb'] > 0;
        $stmt->close();
    }
}
?>

<div class='bandeau'>
  <div class="logo">Maison des Ligues</div>
</div>

<nav class="menuPrincipal">
  <ul class="menu">
    <!-- Liens publics (toujours visibles) -->
    <li><a href="index.php">Accueil</a></li>
    <li><a href="index.php?m2lMP=services">Services</a></li>
    <li><a href="index.php?m2lMP=locaux">Locaux</a></li>
    <li><a href="index.php?m2lMP=ligues">Ligues</a></li>

    <?php if ($isLogged): ?>
      <?php if ($isRH): ?>
        <!-- Menu RH -->
        <li><a href="index.php?uc=intervenants&action=listerSalaries">Intervenants</a></li>
      <?php else: ?>
        <!-- Menu salarié/bénévole -->
        <li><a href="index.php?uc=moncompte">Mon compte</a></li>

        <?php if ($hasContracts): ?>
          <!-- Uniquement si l'utilisateur a des contrats -->
          <li><a href="index.php?uc=contrats&action=mes">Mes contrats</a></li>
          <li><a href="index.php?uc=bulletins">Mes bulletins</a></li>
        <?php endif; ?>
      <?php endif; ?>

      <!-- Déconnexion pour tout utilisateur connecté -->
      <li><a href="index.php?m2lMP=logout">Déconnexion</a></li>
    <?php else: ?>
      <!-- Non connecté -->
      <li><a href="index.php?uc=connexion">Se connecter</a></li>
    <?php endif; ?>
  </ul>
</nav>
