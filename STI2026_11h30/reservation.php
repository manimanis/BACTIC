<?php
include "connexion.php";

$idCl = isset($_POST["idCl"]) ? mysqli_real_escape_string($mysqli, trim($_POST["idCl"])) : "";
$nomClRaw = isset($_POST["nomCl"]) ? trim($_POST["nomCl"]) : "";
$nomCl = mysqli_real_escape_string($mysqli, ucwords(strtolower($nomClRaw)));
$telCl = isset($_POST["telCl"]) ? intval($_POST["telCl"]) : 0;
$idCro = isset($_POST["idCro"]) ? mysqli_real_escape_string($mysqli, trim($_POST["idCro"])) : "";
$nbPlace = isset($_POST["nbPlace"]) ? intval($_POST["nbPlace"]) : 1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat de la réservation</title>
    <link rel="stylesheet" href="styles2.css">
</head>
<body>
<?php
if ($idCl === "" || $idCro === "") {
    echo "<p>Données incomplètes</p>";
} else {
    $sqlVerifRes = "SELECT idCl FROM reservation WHERE idCl = '$idCl' AND idCro = '$idCro'";
    $resVerifRes = mysqli_query($mysqli, $sqlVerifRes);

    if ($resVerifRes && mysqli_num_rows($resVerifRes) > 0) {
        echo "<p>Réservation déjà faite</p>";
    } else {
        $sqlVerifCl = "SELECT idCl FROM client WHERE idCl = '$idCl'";
        $resVerifCl = mysqli_query($mysqli, $sqlVerifCl);

        if (!$resVerifCl || mysqli_num_rows($resVerifCl) === 0) {
            $sqlInsCl = "INSERT INTO client (idCl, nomCl, telCl) VALUES ('$idCl', '$nomCl', $telCl)";
            mysqli_query($mysqli, $sqlInsCl);
        }

        $sqlInsRes = "INSERT INTO reservation (idCl, idCro, dateRes, nbPlace)
                      VALUES ('$idCl', '$idCro', NOW(), $nbPlace)";
        if (mysqli_query($mysqli, $sqlInsRes)) {
            echo "<p>Réservation enregistrée dans l'attente de confirmation</p>";
        } else {
            echo "<p>Erreur lors de l'enregistrement de la réservation : " . htmlspecialchars(mysqli_error($mysqli)) . "</p>";
        }
    }
}
mysqli_close($mysqli);
?>
</body>
</html>
