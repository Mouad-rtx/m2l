<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
    <header>
		<?php include 'haut.php' ;?>
	</header>
    <main>
        <div style="max-width:720px;margin:16px auto;font-family:Arial;">
        <h2><?= isset($userEdit) ? "Modifier l’intervenant #".(int)$userEdit['IDUSER'] : "Ajouter un intervenant" ?></h2>

        <!-- Messages flash -->
        <?php if (!empty($_SESSION['erreur'])): ?>
            <p style="color:#b00;"><strong><?= htmlspecialchars($_SESSION['erreur']); unset($_SESSION['erreur']); ?></strong></p>
        <?php endif; ?>
        <?php if (!empty($_SESSION['info'])): ?>
            <p style="color:green;"><strong><?= htmlspecialchars($_SESSION['info']); unset($_SESSION['info']); ?></strong></p>
        <?php endif; ?>

        <form method="post" action="index.php?uc=intervenants&action=<?= isset($userEdit) ? 'updateUser' : 'createUser' ?>">
            <?php if (isset($userEdit)): ?>
            <input type="hidden" name="iduser" value="<?= (int)$userEdit['IDUSER'] ?>">
            <?php endif; ?>

            <div style="margin:8px 0;">
            <label>Login :</label><br>
            <input type="text" name="login" required value="<?= htmlspecialchars($userEdit['LOGIN'] ?? '') ?>">
            </div>

            <div style="margin:8px 0;">
            <label>Nom :</label><br>
            <input type="text" name="nom" required value="<?= htmlspecialchars($userEdit['NOM'] ?? '') ?>">
            </div>

            <div style="margin:8px 0;">
            <label>Prénom :</label><br>
            <input type="text" name="prenom" required value="<?= htmlspecialchars($userEdit['PRENOM'] ?? '') ?>">
            </div>

            <div style="margin:8px 0;">
            <label>Rôle (IDT) :</label><br>
            <select name="idt" required>
                <option value="">— choisir —</option>
                <?php foreach ($roles as $r): ?>
                <option value="<?= (int)$r['IDT'] ?>" <?= isset($userEdit) && (int)$userEdit['IDT'] === (int)$r['IDT'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($r['LIBELLEUSER']) ?> (<?= (int)$r['IDT'] ?>)
                </option>
                <?php endforeach; ?>
            </select>
            </div>

            <div style="margin:8px 0;">
            <label>ID Ligue :</label><br>
            <input type="number" name="idligue" value="<?= isset($userEdit) ? (int)$userEdit['IDLIGUE'] : 0 ?>">
            </div>

            <div style="margin:8px 0;">
            <label>ID Club :</label><br>
            <input type="number" name="idclub" value="<?= isset($userEdit) ? (int)$userEdit['IDCLUB'] : 0 ?>">
            </div>

            <button type="submit" style="margin-top:8px;">
            <?= isset($userEdit) ? "Enregistrer" : "Créer" ?>
            </button>
            <a href="index.php?uc=intervenants&action=listerSalaries" style="margin-left:10px;">Annuler</a>
        </form>
        </div>
    </main>
	<footer>
		<?php include 'bas.php' ;?>
	</footer>

