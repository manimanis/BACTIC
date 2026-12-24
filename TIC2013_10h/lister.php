<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="utf-8" />
	<title>Recherche d'offres</title>
	<link href="css.css" rel="stylesheet" type="text/css" />
</head>

<body>
	<h1>Recherche d'offres</h1>
	<?php
	if (!isset($_POST["domaine"]) || !isset($_POST["ville"])) {
		echo "<p>Utiliser le formulaire de recherche d'offre</p>";
	} else {
		$domaine = $_POST["domaine"];
		$ville = $_POST["ville"];

		if ($domaine == "" && $ville == "") {
			echo "<p>Un des deux champs est obligatoire</p>";
		} else {
			mysqli_report(MYSQLI_REPORT_OFF);
			$mysqli = mysqli_connect("127.0.0.1", "root", "", 'bd_10h_2013');
			mysqli_set_charset($mysqli, 'utf8mb4');

			$req = "SELECT *
				FROM offre
				WHERE domaine_offre = '$domaine' OR ville_entreprise = '$ville'";
			$res = mysqli_query($mysqli, $req);
			if (mysqli_num_rows($res) == 0) {
				echo "<p>Désolé, il n'y a pas d'offres pour ce domaine et/ou cette ville</p>";
			} else {
				echo "<table border='1'>";
				echo "<tr>";
				echo "<td>Référence</td>";
				echo "<td>Entreprise</td>";
				echo "<td>Domaine</td>";
				echo "<td>Postes</td>";
				echo "<td>Villes</td>";
				echo "</tr>";

				while ($offre = mysqli_fetch_array($res)) {
					echo "<tr>";
					echo "<td>{$offre['ref']}</td>";
					echo "<td>{$offre['libelle_entreprise']}</td>";
					echo "<td>{$offre['domaine_offre']}</td>";
					echo "<td>{$offre['nombre_poste']}</td>";
					echo "<td>{$offre['ville_entreprise']}</td>";
					echo "</tr>";
				}
				echo "</table>";
			}
			mysqli_close($mysqli);
		}
	}
	?>
	<p><a href="menu.html">Retour</a></p>
</body>

</html>