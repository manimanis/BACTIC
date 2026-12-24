<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="utf-8">
	<title>Retour d'un équipement</title>
	<link href="css/css.css" rel="stylesheet" type="text/css">
</head>

<body>
	<h1>Retour d'un équipement</h1>

	<?php
	if (!isset($_POST["ncin"]) || !isset($_POST["equip"])) {
		echo "<p>Veuillez utiliser le formulaire de retour</p>";
	} else {
		$ncin = $_POST["ncin"];
		$equip = $_POST["equip"];

		if ($ncin == '') {
			echo "<p>Indiquez le numéro de CIN du client</p>";
		} else {
			mysqli_report(MYSQLI_REPORT_OFF);
			$mysqli = mysqli_connect("127.0.0.1", "root", "", 'bd_14h_2013');
			mysqli_set_charset($mysqli, 'utf8mb4');

			$req = "SELECT *
				FROM client
				WHERE ncin = '$ncin'";
			$res = mysqli_query($mysqli, $req);
			if (mysqli_num_rows($res) == 0) {
				echo "<p>Numéro de CIN inexistant</p>";
			} else {
				$client = mysqli_fetch_array($res);
				echo "<ul>";
				echo "<li><b>Nom & prénom : </b> {$client['nom']} {$client['prenom']}</li>";
				echo "<li><b>Téléphone : </b> {$client['tel']}</li>";
				echo "</ul>";

				$req = "SELECT *
					FROM location
					WHERE ref_equipement = '$equip' AND ncin_client = '$ncin'";
				$res = mysqli_query($mysqli, $req);
				if (mysqli_num_rows($res) == 0) {
					echo "<p>Le client n'a pas encore loué cet équipement</p>";
				} else {
					$req = "UPDATE equipement
						SET disponible = 'O'
						WHERE ref = '$equip'";
					mysqli_query($mysqli, $req);
					if (mysqli_affected_rows($mysqli) == -1) {
						echo "<p>Echec de l'opération</p>";
					} else {
						echo "<p>à bientôt</p>";
					}
				}
			}
			mysqli_close($mysqli);
		}
	}
	?>
</body>

</html>