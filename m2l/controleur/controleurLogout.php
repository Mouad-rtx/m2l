<?php
    session_start();
    session_unset();  // Vide les variables de session
    session_destroy(); // Supprime la session
    header("Location: index.php");
exit();