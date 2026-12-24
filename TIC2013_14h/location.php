<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="utf-8">
	<title>Location d'un équipement</title>
	<link href="css/css.css" rel="stylesheet" type="text/css">
</head>

<body>
	<h1>Location d'un équipement</h1>
	<?php
	if (!isset($_POST["ncin"]) || !isset($_POST["equip"]) || !isset($_POST["duree"])) {
		echo "<p>Veuillez utiliser le formulaire de location</p>";
	} else {
		$ncin = $_POST["ncin"];
		$equip = $_POST["equip"];
		$duree = $_POST["duree"];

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
						FROM equipement
						WHERE ref = '$equip' AND disponible = 'O'";
				$res = mysqli_query($mysqli, $req);
				if (mysqli_num_rows($res) == 0) {
					echo "<p>Equipement non disponible</p>";
				} else {
					$equipement = mysqli_fetch_array($res);
					echo "<ul>";
					echo "<li><b>Libellé : </b> {$equipement['libelle']}</li>";
					echo "<li><b>Prix/heure : </b> {$equipement['prix_heure']} DT</li>";
					echo "<li><b>Heures location : </b> $duree Heures</li>";
					echo "<li><b>Total : </b> " . ($duree * $equipement['prix_heure']) . " DT</li>";

					$t = time();
					$date_loc = date("Y-m-d H:i:s", $t);
					$date_ret = date("Y-m-d H:i:s", $t + 3600 * $duree);

					echo "<li><b>Date de location : </b> $date_loc</li>";
					echo "<li><b>Date de retour : </b> $date_ret</li>";
					echo "</ul>";

					$req = "INSERT INTO location (ncin_client, ref_equipement, date_loc, date_ret) 
							VALUES ('$ncin', '$equip', '$date_loc', '$date_ret')";
					mysqli_query($mysqli, $req);
					if (mysqli_affected_rows($mysqli) == -1) {
						echo "<p>Echec de l'opération</p>";
					} else {
						$req = "UPDATE equipement
								SET disponible = 'N'
								WHERE ref = '$equip'";
						mysqli_query($mysqli, $req);
						if (mysqli_affected_rows($mysqli) == -1) {
							echo "<p>Echec de l'opération</p>";
						} else {
							echo "<p>à bientôt</p>";
						}
					}
				}
			}
			mysqli_close($mysqli);
		}
	}
	?>
</body>

</html>