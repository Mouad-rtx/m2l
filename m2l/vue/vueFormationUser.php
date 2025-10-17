<div class="conteneur">
	<header>
		<?php include 'haut.php' ;?>
	</header>
	<main class="m2l-formation-main">
        <h2>📚 Formations disponibles</h2>
        <p>Bienvenue, 
        <?php echo htmlspecialchars($_SESSION['identification']); ?> !</p>
        <?php echo $contenuUserFormation; ?>
    </main>
	<footer>
		<?php include 'bas.php' ;?>
	</footer>
</div>