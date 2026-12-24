<!doctype html>
<html>
	<head>
		<meta charset="utf-8">
	</head>
	<body>
<?php
if (!isset($_POST['num']) || !isset($_POST['nom']) || !isset($_POST['prenom']) || !isset($_POST['niv']) || !isset($_POST['genre'])) {
	echo "<p>Veuillez utiliser le formulaire d'inscription.</p>";
} else {
	mysqli_report(MYSQLI_REPORT_OFF);
	$mysqli = mysqli_connect("127.0.0.1", "root", "", 'tic2012_08h');
	mysqli_set_charset($mysqli, 'utf8mb4');

	$num = $_POST['num'];
	$nom = $_POST['nom'];
	$prenom = $_POST['prenom'];
	$niv = $_POST['niv'];
	$genre = $_POST['genre'];

	$req = "SELECT * FROM eleve WHERE num = '$num'";
	$res = mysqli_query($mysqli, $req);
	if (mysqli_num_rows($res) != 0) {
		echo "<p>Elève déjà inscrit.</p>";
	} else {
		$req = "INSERT INTO eleve (num, nom, prenom, genre, niveau, candidat)
				VALUES ('$num', '$nom', '$prenom', '$genre', '$niv', 'N')";
		mysqli_query($mysqli, $req);
		if (mysqli_affected_rows($mysqli) == -1) {
			echo "<p>Erreur lors de l'insertion!</p>";
			echo mysqli_error($mysqli);
		} else {
			echo "L'élève ($num) $nom $prenom est inscrit.";
		}
	}
	mysqli_close($mysqli);
}
?>
	</body>
</html>