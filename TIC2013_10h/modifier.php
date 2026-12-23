<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8" />
	<title>Changement de la ville</title>
	<link href="css.css" rel="stylesheet" type="text/css" />
</head>

<body>
	<h1>Changement de la ville </h1>
	<p>
		<?php
		if (!isset($_POST["ncin"]) || !isset($_POST["nville"])) {
			echo "<p>Utiliser le formulaire de changement de ville</p>";
			echo "<p><a href='menu.html'>Retour</a></p>";
			die();
		}

		$ncin = $_POST["ncin"];
		$nville = $_POST["nville"];

		if ($ncin == "" || $nville == "") {
			echo "<p>Tous les champs sont obligatoires</p>";
			echo "<p><a href='menu.html'>Retour</a></p>";
			die();
		}

		mysqli_report(MYSQLI_REPORT_OFF);
		$mysqli = mysqli_connect("127.0.0.1", "root", "", 'bd_10h_2013');
		mysqli_set_charset($mysqli, 'utf8mb4');

		$req = "SELECT *
			FROM demandeur
			WHERE ncin = '$ncin'";
		$res = mysqli_query($mysqli, $req);
		if (mysqli_num_rows($res) == 0) {
			echo "<p>Vous n'êtes pas inscrit, veuillez vous inscrire</p>";
			echo "<p><a href='menu.html'>Retour</a></p>";
			die();
		}
		$demandeur = mysqli_fetch_array($res);

		$req = "UPDATE demandeur SET ville = '$nville' WHERE ncin = '$ncin'";
		mysqli_query($mysqli, $req);

		if (mysqli_affected_rows($mysqli) == -1) {
			echo "<p>Erreur lors de la mise à jour</p>";
			echo "<p><a href='menu.html'>Retour</a></p>";
			die();
		}

		echo "<p>Succés de l'opération</p>";
		?>
	</p>
	<p><a href='menu.html'>Retour</a></p>
</body>

</html>