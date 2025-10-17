<?php
require_once 'lib/autoLoader.php';
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8" />
    <title>Maison des Ligues de Lorraine</title>
    <style type="text/css">
      @import url(styles/m2l.css);
    </style>
  </head>
  <body>
    <?php
      // --- Mini-routeur simple pour les nouvelles pages ---
      if (isset($_GET['uc'])) {
        switch ($_GET['uc']) {
          case 'bulletins':
            require 'controleur/controleurBulletins.php';
            exit;

          case 'bulletinsRH':            // ✅ AJOUT : espace RH (voir tous les bulletins)
            require 'controleur/controleurBulletinsRH.php';
            exit;

          case 'intervenants':
            require 'controleur/controleurIntervenants.php';
            exit;

          case 'connexion':
            require 'controleur/controleurConnexion.php';
            exit;

		  case 'moncompte':
			require 'controleur/controleurMonCompte.php';
			exit;

    	  case 'contrats':
			require 'controleur/controleurContrats.php';
			exit;
        }
      }
      // Sinon on laisse l'ancien routeur faire le reste
      require_once 'controleur/controleurPrincipal.php';
    ?>
  </body>
</html>
