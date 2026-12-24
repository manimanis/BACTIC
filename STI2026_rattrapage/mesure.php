<?php
include "connexion.php";

$libVer = isset($_POST["libVer"]) ? trim($_POST["libVer"]) : "";
$idSec = isset($_POST["idSec"]) ? intval($_POST["idSec"]) : 0;
$valPre = isset($_POST["valPre"]) ? intval($_POST["valPre"]) : 0;
$latence = isset($_POST["latence"]) ? trim($_POST["latence"]) : "";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat de la mesure</title>
    <link rel="stylesheet" href="mesStyles.css">
</head>
<body>
<?php
$resVer = mysqli_query($mysqli, "SELECT idVer FROM version WHERE libVer = '$libVer'");
if (!$resVer || mysqli_num_rows($resVer) === 0) {
    echo "<p>Version inexistante</p>";
} else {
    $row = mysqli_fetch_array($resVer);
    $idVer = intval($row["idVer"]);
    $sql = "INSERT INTO performance (idVer, idSec, datePer, valPre, latence)
            VALUES ($idVer, $idSec, NOW(), $valPre, '$latence')";
    if (mysqli_query($mysqli, $sql)) {
        echo "<p>Mesure enregistrée avec succès</p>";
    } else {
        echo "<p>Erreur lors de l'enregistrement de la mesure : " . mysqli_error($mysqli) . "</p>";
    }
}
mysqli_close($mysqli);
?>
</body>
</html>
