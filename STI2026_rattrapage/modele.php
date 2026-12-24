<?php
include "connexion.php";

$idMod = isset($_POST["idMod"]) ? mysqli_real_escape_string($mysqli, trim($_POST["idMod"])) : "";
$nomMod = isset($_POST["nomMod"]) ? mysqli_real_escape_string($mysqli, trim($_POST["nomMod"])) : "";
$idType = isset($_POST["idType"]) ? mysqli_real_escape_string($mysqli, trim($_POST["idType"])) : "";
$libVer = isset($_POST["libVer"]) ? mysqli_real_escape_string($mysqli, trim($_POST["libVer"])) : "";
$dateVer = isset($_POST["dateVer"]) ? mysqli_real_escape_string($mysqli, trim($_POST["dateVer"])) : "";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat d'ajout</title>
    <link rel="stylesheet" href="mesStyles.css">
</head>
<body>
<?php
$resVer = mysqli_query($mysqli, "SELECT idVer FROM version WHERE libVer = '$libVer'");
if ($resVer && mysqli_num_rows($resVer) > 0) {
    echo "<p>Erreur: la version existe déjà!</p>";
} else {
    $resId = mysqli_query($mysqli, "SELECT idMod FROM modele WHERE idMod = '$idMod'");
    $resNom = mysqli_query($mysqli, "SELECT idMod FROM modele WHERE nomMod = '$nomMod'");
    $idExiste = ($resId && mysqli_num_rows($resId) > 0);
    $nomExiste = ($resNom && mysqli_num_rows($resNom) > 0);

    if (!$idExiste && !$nomExiste) {
        $insMod = mysqli_query($mysqli, "INSERT INTO modele (idMod, nomMod, idType) VALUES ('$idMod', '$nomMod', '$idType')");
        $insVer = $insMod && mysqli_query($mysqli, "INSERT INTO version (libVer, dateVer, idMod) VALUES ('$libVer', '$dateVer', '$idMod')");
        if ($insVer) {
            echo "<p>Ajout du modèle et sa version avec succès</p>";
        } else {
            echo "<p>Vérifier les données</p>";
        }
    } else if ($idExiste && $nomExiste) {
        $resBoth = mysqli_query($mysqli, "SELECT idMod FROM modele WHERE idMod = '$idMod' AND nomMod = '$nomMod'");
        if ($resBoth && mysqli_num_rows($resBoth) > 0) {
            $insVer = mysqli_query($mysqli, "INSERT INTO version (libVer, dateVer, idMod) VALUES ('$libVer', '$dateVer', '$idMod')");
            if ($insVer) {
                echo "<p>Ajout de la version du modèle avec succès</p>";
            } else {
                echo "<p>Vérifier les données</p>";
            }
        } else {
            echo "<p>Vérifier les données</p>";
        }
    } else {
        echo "<p>Vérifier les données</p>";
    }
}
mysqli_close($mysqli);
?>
</body>
</html>
