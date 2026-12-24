<!DOCTYPE html>
<html lang="fr">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<title>Statistiques</title>
	<link href="css/css.css" rel="stylesheet" type="text/css">
</head>

<body>
	<h1>Statistiques</h1>

	<?php
	mysqli_report(MYSQLI_REPORT_OFF);
	$mysqli = mysqli_connect("127.0.0.1", "root", "", 'bd_14h_2013');
	mysqli_set_charset($mysqli, 'utf8mb4');

	$req = "SELECT *, (UNIX_TIMESTAMP(date_ret) - UNIX_TIMESTAMP(date_loc)) AS duree
		FROM location AS l, equipement AS e
		WHERE l.ref_equipement = e.ref";
	$res = mysqli_query($mysqli, $req);
	if (mysqli_num_rows($res) == 0) {
		echo "<p>Aucune location jusqu'à alors</p>";
	} else {
		echo "<table border='1'>";
		echo "<tr>";
		echo "<th>libelle</th>";
		echo "<th>date de location</th>";
		echo "<th>date de retour</th>";
		echo "<th>duree (heures)</th>";
		echo "<th>prix/heure</th>";
		echo "<th>prix</th>";
		echo "</tr>";
		while ($loc = mysqli_fetch_array($res)) {
			$duree = $loc['duree'] / 3600;
			$prix = $duree * $loc['prix_heure'];
			echo "<tr>";
			echo "<td>{$loc['libelle']}</td>";
			echo "<td>{$loc['date_loc']}</td>";
			echo "<td>{$loc['date_ret']}</td>";
			echo "<td>$duree</td>";
			echo "<td>{$loc['prix_heure']}</td>";
			echo "<td>$prix</td>";
			echo "</tr>";
		}
		echo "</table>";
	}
	mysqli_close($mysqli);
	?>
</body>

</html>