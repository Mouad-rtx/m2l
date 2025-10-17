<?php
	require_once 'modele/dao/param.php'; // contient $mysqli
    // $requete = "insert into commune values ('99998','99999','Alphavilla') ,  ('99999','99999','Alphavilla')";
    // $retour = $connex->exec($requete);
    // if ($retour ===  FALSE){
 	// 	die ("Erreur dans la requête");
 	// }elseif($retour === 0){
 	// 	echo "Aucune insertion effectuée";
 	// }else {
 	// 	echo $retour . " lignes ajoutées <br/>";
    // }

	function getUserByLogin($mysqli, $login) {
		// Préparation de la requête
		$stmt = $mysqli->prepare("SELECT * FROM salarie AS s JOIN type_user AS ts ON ts.IDT = s.IDT WHERE s.login = ?");
		if (!$stmt) {
			// Gérer l'erreur de préparation
			throw new Exception("Erreur de préparation : " . $mysqli->error);
		}
	
		// On lie le paramètre, ici on suppose que login est une chaîne (string)
		$stmt->bind_param("s", $login);
	
		$stmt->execute();
		$result = $stmt->get_result();
		$user = $result->fetch_assoc();
		$stmt->close();
	
		return $user;
	}
	
	function getAllFormations($mysqli) {
    $stmt = $mysqli->prepare("SELECT * FROM formation");
    if (!$stmt) {
        throw new Exception("Erreur de préparation : " . $mysqli->error);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $formations = [];

    while ($row = $result->fetch_assoc()) {
        $formations[] = $row;
    }

    $stmt->close();
    return $formations;
}

function deleteFormation($mysqli, $id) {
    $stmt = $mysqli->prepare("DELETE FROM formation WHERE IDFORMA = ?");
    if (!$stmt) {
        throw new Exception("Erreur de préparation : " . $mysqli->error);
    }

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

function insertFormation($mysqli, $intitule, $descriptif, $duree, $dateOuvert, $dateCloture) {
    $stmt = $mysqli->prepare("INSERT INTO formation (INTITULE, DESCRIPTIF, DUREE, DATEOUVERTINSCRIPTIONS, DATECLOTUREINSCRIPTIONS) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        throw new Exception("Erreur de préparation : " . $mysqli->error);
    }

    $stmt->bind_param("ssiss", $intitule, $descriptif, $duree, $dateOuvert, $dateCloture);
    $stmt->execute();
    $stmt->close();
}

function getFormations($mysqli) {
    $stmt = $mysqli->prepare("SELECT * FROM formation");
    $stmt->execute();
    $result = $stmt->get_result();
    $formations = [];

    while ($row = $result->fetch_assoc()) {
        $formations[] = $row;
    }

    $stmt->close();
    return $formations;
}

function getUserRole($mysqli, $login) {
    $stmt = $mysqli->prepare("SELECT ts.libelleuser FROM salarie AS s JOIN type_user AS ts ON ts.IDT = s.IDT WHERE s.login = ?");
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $result = $stmt->get_result();
    $role = $result->fetch_assoc()['libelleuser'];
    $stmt->close();
    return $role;
}

function isUserInscrit($mysqli, $idForma, $login) {
    $role = getUserRole($mysqli, $login);
    $table = ($role === "Membre actif") ? "demanders" : "demanderb";
    $champUser = ($role === "Membre actif") ? "idUserS" : "idUserB";

    $idUser = getUserId($mysqli, $login); // ✅ récupérer l'ID numérique
    if (!$idUser) return false;

    $stmt = $mysqli->prepare("SELECT 1 FROM $table WHERE idForma = ? AND $champUser = ?");
    $stmt->bind_param("ii", $idForma, $idUser);
    $stmt->execute();
    $result = $stmt->get_result();
    $isInscrit = $result->num_rows > 0;
    $stmt->close();
    return $isInscrit;
}

function getUserId($mysqli, $login) {
    $stmt = $mysqli->prepare("SELECT IDUSER FROM salarie WHERE login = ?");
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $result = $stmt->get_result();
    $id = $result->fetch_assoc()['IDUSER'] ?? null;
    $stmt->close();
    return $id;
}

function inscrireUser($mysqli, $idForma, $login) {
    $role = getUserRole($mysqli, $login);
    $table = ($role === "Membre actif") ? "demanders" : "demanderb";
    $champUser = ($role === "Membre actif") ? "idUserS" : "idUserB";

    $idUser = getUserId($mysqli, $login);
    if (!$idUser) return;

    // ✅ Vérifier si déjà inscrit
    $stmt = $mysqli->prepare("SELECT 1 FROM $table WHERE idForma = ? AND $champUser = ?");
    $stmt->bind_param("ii", $idForma, $idUser);
    $stmt->execute();
    $result = $stmt->get_result();
    $already = $result->num_rows > 0;
    $stmt->close();

    if ($already) return; // ✅ Ne pas réinscrire

    // ✅ Inscription si pas déjà inscrit
    $stmt = $mysqli->prepare("INSERT INTO $table (idForma, $champUser, codeEtat, Incription) VALUES (?, ?, 'ENCOURS', NOW())");
    $stmt->bind_param("ii", $idForma, $idUser);
    $stmt->execute();
    $stmt->close();
}



function desinscrireUser($mysqli, $idForma, $login) {
    $role = getUserRole($mysqli, $login);
    $table = ($role === "Membre actif") ? "demanders" : "demanderb";
    $champUser = ($role === "Membre actif") ? "idUserS" : "idUserB";

    $idUser = getUserId($mysqli, $login);
    if (!$idUser) return;

    $stmt = $mysqli->prepare("DELETE FROM $table WHERE idForma = ? AND $champUser = ?");
    $stmt->bind_param("ii", $idForma, $idUser);
    $stmt->execute();
    $stmt->close();
}

function getDemandesPourFormation($mysqli, $idForma) {
    $demandes = [];

    // Salariés
    $stmt = $mysqli->prepare("SELECT d.idForma, d.idUserS AS idUser, s.nom, s.prenom, d.codeEtat, 'salarie' AS type FROM demanders d JOIN salarie s ON d.idUserS = s.IDUSER WHERE d.idForma = ?");
    $stmt->bind_param("i", $idForma);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $demandes[] = $row;
    }
    $stmt->close();

    // Bénévoles
    $stmt = $mysqli->prepare("SELECT d.idForma, d.idUserB AS idUser, b.nom, b.prenom, d.codeEtat, 'benevole' AS type FROM demanderb d JOIN benevole b ON d.idUserB = b.IDUSER WHERE d.idForma = ?");
    $stmt->bind_param("i", $idForma);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $demandes[] = $row;
    }
    $stmt->close();

    return $demandes;
}
function getNombreInscritsAcceptes($mysqli, $idForma) {
    $total = 0;

    $stmt = $mysqli->prepare("SELECT COUNT(*) AS total FROM demanders WHERE idForma = ? AND codeEtat = 'ACCEPTE'");
    $stmt->bind_param("i", $idForma);
    $stmt->execute();
    $result = $stmt->get_result();
    $total += $result->fetch_assoc()['total'];
    $stmt->close();

    $stmt = $mysqli->prepare("SELECT COUNT(*) AS total FROM demanderb WHERE idForma = ? AND codeEtat = 'ACCEPTE'");
    $stmt->bind_param("i", $idForma);
    $stmt->execute();
    $result = $stmt->get_result();
    $total += $result->fetch_assoc()['total'];
    $stmt->close();

    return $total;
}

function updateEtatDemande($mysqli, $idForma, $idUser, $type, $etat) {
    $table = ($type === 'salarie') ? 'demanders' : 'demanderb';
    $champUser = ($type === 'salarie') ? 'idUserS' : 'idUserB';

    $stmt = $mysqli->prepare("UPDATE $table SET codeEtat = ? WHERE idForma = ? AND $champUser = ?");
    $stmt->bind_param("sii", $etat, $idForma, $idUser);
    $stmt->execute();
    $stmt->close();
}

function getEffectifFormation($mysqli, $idForma) {
    $stmt = $mysqli->prepare("SELECT EFFECTIF FROM formation WHERE IDFORMA = ?");
    $stmt->bind_param("i", $idForma);
    $stmt->execute();
    $result = $stmt->get_result();
    $effectif = $result->fetch_assoc()['EFFECTIF'] ?? 0;
    $stmt->close();
    return $effectif;
}
