<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="css/css.css">
	<title>Bulletin des notes</title>
</head>

<body>
	<h1>Bulletin des notes</h1>
	<?php
	if (!isset($_POST["num_eleve"])) {
		echo "<p>Utiliser le formulaire pour saisir les données</p>";
		die();
	}

	$num_eleve = $_POST["num_eleve"];

	if ($num_eleve == "") {
		echo "<p>Tous les champs sont obligatoires</p>";
		die();
	}

	mysqli_report(MYSQLI_REPORT_OFF);
	$mysqli = mysqli_connect("127.0.0.1", "root", "", 'bd_8h_2013');
	mysqli_set_charset($mysqli, 'utf8mb4');

	$req = "SELECT * FROM eleve WHERE Numero = '$num_eleve'";
	$res = mysqli_query($mysqli, $req);
	if (mysqli_num_rows($res) == 0) {
		echo "<p>Elève non inscrit</p>";
	} else {
		$eleve = mysqli_fetch_array($res);

		echo "<p><b>Bulletin de notes de l'élève :</b> {$eleve["NomPrenom"]}</p>";

		$req = "SELECT COUNT(*) as nbm FROM matiere";
		$res = mysqli_query($mysqli, $req);
		$ligne = mysqli_fetch_array($res);
		$nbm = $ligne["nbm"];

		$req = "SELECT COUNT(*) as nbn FROM note WHERE NumEleve = '$num_eleve'";
		$res = mysqli_query($mysqli, $req);
		$ligne = mysqli_fetch_array($res);
		$nbn = $ligne["nbn"];

		if ($nbn != $nbm) {
			echo "<p>Saisie incomplète des notes</p>";
		} else {
			$req = "SELECT * 
					FROM note AS n, matiere AS m
					WHERE n.CodeMatiere = m.Code AND NumEleve = '$num_eleve'
					ORDER BY m.Libelle";
			$res = mysqli_query($mysqli, $req);

			echo "<table border='1'>";
			echo "<tr>";
			echo "<th>Libellé</th>" .
				"<th>Coefficient</th>" .
				"<th>Contrôle</th>" .
				"<th>Synthèse</th>" .
				"<th>Moyenne</th>" .
				"<th>Produit</th>";
			echo "</tr>";
			while ($ligne = mysqli_fetch_array($res)) {
				echo "<tr>";
				$moy = round(($ligne["DS"] * 2 + $ligne["DC"]) / 3, 2);
				$prod = round($moy * $ligne["coeff"], 2);
				echo "<td>" . $ligne["libelle"] . "</td>" .
					"<td>" . $ligne["coeff"] . "</td>" .
					"<td>" . $ligne["DC"] . "</td>" .
					"<td>" . $ligne["DS"] . "</td>" .
					"<td>" . $moy . "</td>" .
					"<td>" . $prod . "</td>";
				echo "</tr>";
			}
			echo "</table>";
		}
	}
	mysqli_close($mysqli);
	?>
</body>

</html>