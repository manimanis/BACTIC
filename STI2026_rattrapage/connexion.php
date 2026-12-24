<?php
mysqli_report(MYSQLI_REPORT_OFF);
$serveur = "127.0.0.1";
$utilisateur = "root";
$motdepasse = "";
$nombase = "sti2026_rattrapage";

$mysqli = mysqli_connect($serveur, $utilisateur, $motdepasse, $nombase);
if (!$mysqli) {
    die("Erreur de connexion à la base de données : " . mysqli_connect_error());
}
mysqli_set_charset($mysqli, "utf8mb4");
?>
