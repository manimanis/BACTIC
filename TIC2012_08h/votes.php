<!doctype html>
<html>
	<head>
		<meta charset="utf-8">
	</head>
	<body>
<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect("127.0.0.1", "root", "", 'tic2012_08h');
mysqli_set_charset($mysqli, 'utf8mb4');

$num = $_POST['num'];
$cf = $_POST['cf'];
$cg = $_POST['cg'];

$req = "SELECT * FROM eleve WHERE num = '$num'";
$res = mysqli_query($mysqli, $req);
if (mysqli_num_rows($res) == 0) {
	echo "<p>Vous n'êtes pas inscrit.</p>";
	exit;
}

$req = "SELECT * FROM vote WHERE nume = '$num'";
$res = mysqli_query($mysqli, $req);
if (mysqli_num_rows($res) != 0) {
	echo "<p>Vous avez déjà voté.</p>";
	exit;
}

$req = "INSERT INTO vote (nume, numc)
		VALUES ('$num', '$cf'), ('$num', '$cg')";
mysqli_query($mysqli, $req);
if (mysqli_affected_rows($mysqli) == -1) {
	echo "<p>Erreur lors du vote!</p>";
	echo mysqli_error($mysqli);
} else {
	echo "Vous avez voté avec succès.";
}
?>
	</body>
</html>