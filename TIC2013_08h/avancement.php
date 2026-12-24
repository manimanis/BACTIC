<html>

<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" type="text/css" href="css/css.css">
	<title>Avancement de la Saisie</title>
</head>

<body>
	<h1>Avancement de la Saisie</h1>
	<?php
	mysqli_report(MYSQLI_REPORT_OFF);
	$mysqli = mysqli_connect("127.0.0.1", "root", "", 'bd_8h_2013');
	mysqli_set_charset($mysqli, 'utf8mb4');

	$req = "SELECT COUNT(*) as nbe FROM eleve";
	$res = mysqli_query($mysqli, $req);
	$ligne = mysqli_fetch_array($res);
	$nbe = $ligne["nbe"];

	$req = "SELECT COUNT(*) as nbm FROM matiere";
	$res = mysqli_query($mysqli, $req);
	$ligne = mysqli_fetch_array($res);
	$nbm = $ligne["nbm"];

	$req = "SELECT COUNT(*) as nbn FROM note";
	$res = mysqli_query($mysqli, $req);
	$ligne = mysqli_fetch_array($res);
	$nbn = $ligne["nbn"];

	if ($nbe * $nbm == 0) {
		$p = 0;
	} else {
		$p = (int)($nbn * 100 / ($nbe * $nbm));
	}

	echo "<p><b>Pourcentage d'avancement :</b> $p%</p>";
	mysqli_close($mysqli);
	?>
</body>

</html>