<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="css/css.css">
	<title>Saisie des notes</title>
</head>

<body>
	<h1>Saisie des notes</h1>
	<?php
	if (!isset($_POST["num_eleve"]) || !isset($_POST["matiere"]) || !isset($_POST["dc"]) || !isset($_POST["ds"])) {
		echo "<p>Utiliser le formulaire pour saisir les données</p>";
		die();
	}

	$num_eleve = $_POST["num_eleve"];
	$matiere = $_POST["matiere"];
	$dc = $_POST["dc"];
	$ds = $_POST["ds"];

	if ($num_eleve == "" || $dc == "" || $ds == "") {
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
		$req = "SELECT * FROM note WHERE NumEleve = '$num_eleve' AND CodeMatiere = '$matiere'";
		$res = mysqli_query($mysqli, $req);
		if (mysqli_num_rows($res) != 0) {
			echo "<p>Notes déjà saisies</p>";
		} else {
			$req = "INSERT INTO note (NumEleve, CodeMatiere, dc, ds)
					    VALUES ('$num_eleve', '$matiere', '$dc', '$ds')";
			mysqli_query($mysqli, $req);
			if (mysqli_affected_rows($mysqli) == -1) {
				echo "<p>Erreur d'insertion</p>";
			} else {
				echo "<p>Données insérées avec succès</p>";
			}
		}
	}
	mysqli_close($mysqli);
	?>
</body>

</html>