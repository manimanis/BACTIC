<!doctype html>
<html>
	<head>
		<meta charset="utf-8">
	</head>
	<body>
		<table border="1" cellpadding="2" cellspacing="0">
			<tr>
				<td>Numéro</td>
				<td>Nom & Prénom</td>
				<td>Niveau</td>
				<td>Genre</td>
				<td>Nombre de votes</td>
			</tr>
<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect("127.0.0.1", "root", "", 'tic2012_08h');
mysqli_set_charset($mysqli, 'utf8mb4');

$req = "SELECT * FROM eleve WHERE candidat = 'O' ORDER BY niveau, genre, nom, prenom";
$res = mysqli_query($mysqli, $req);
while ($arr = mysqli_fetch_array($res)) {
	$req1 = "SELECT COUNT(nume) AS nbr FROM vote WHERE numc = '{$arr['num']}'";
	$nbr = mysqli_fetch_array(mysqli_query($mysqli, $req1));
	echo "<tr>";
	echo "<td>".$arr['num']."</td>";
	echo "<td>".$arr['nom']." ".$arr["prenom"]."</td>";
	echo "<td>".$arr['niveau']."</td>";
	echo "<td>".$arr['genre']."</td>";
	echo "<td>".$nbr['nbr']."</td>";
	echo "</tr>";
}
mysqli_close($mysqli);
?>
		</table>
	</body>
</html>