<div class="conteneur">
	<header>
		<?php include 'haut.php' ;?>
	</header>
	
	<main class="m2l-admin-main">
		<h2>📋 Gestion des demandes d’inscription</h2>
		<?php if (isset($message)) echo "<p class='admin-message'>$message</p>"; ?>
		<?php echo $contenuListeDemande; ?>
	</main>

	<footer>
		<?php include 'bas.php' ;?>
	</footer>
</div>