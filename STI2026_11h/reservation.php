<?php
require 'connexion.php';

$conn = mysqli_connect($serveur, $utilisateur, $motdepasse, $nombase);

$ti = $_POST["ti"];
$idCl = $_POST["idCl"];
$np = $_POST["np"];
$tel = $_POST["tel"];
$idCro = $_POST["idCro"];
$nbp = $_POST["nbp"];

$np = trim($np);
for ($i = 0; $i < strlen($np); $i++) {
    if ($i == 0 || ($np[$i] != " " && $np[$i - 1] == " ")) {
        $np[$i] = strtoupper($np[$i]);
    }
}

$sql = "SELECT * FROM reservation WHERE idCl = '$idCl' AND idCro = '$idCro'";
$res = mysqli_query($conn, $sql);
if (mysqli_num_rows($res) != 0) {
    die("Réservation déjà faite");
}

$sql = "SELECT * FROM client WHERE idCl = '$idCl'";
$res = mysqli_query($conn, $sql);
if (mysqli_num_rows($res) == 0) {
    $sql = "INSERT INTO client VALUES ('$idCl', '$np', '$tel')";
    $res = mysqli_query($conn, $sql);
    if (!$res) {
        die("Echec de l'insertion " . mysqli_error($conn));
    }
}

$sql = "INSERT INTO reservation VALUES ('$idCl', '$idCro', NOW(), $nbp)";
$res = mysqli_query($conn, $sql);
if (!$res) {
    die("Echec de l'insertion " . mysqli_error($conn));
}
echo "Réservation enregistrée en attente de confirmation";