<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Attribution des droits d'accès</title>
    <link rel="stylesheet" href="mesStyles.css">
</head>
<body>
<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'sti2025_8h30');
if (!$mysqli) {
    echo "<p>Erreur de connexion à la base de données.</p>";
} else {
    mysqli_set_charset($mysqli, 'utf8mb4');
    $idUtil = isset($_POST['idUtil']) ? trim($_POST['idUtil']) : '';
    $doc = isset($_POST['doc']) ? trim($_POST['doc']) : '';
    $ecriture = isset($_POST['ecriture']) ? 'O' : 'N';
    $lecture = isset($_POST['lecture']) ? 'O' : 'N';
    $impression = isset($_POST['impression']) ? 'O' : 'N';

    $idUtilEsc = mysqli_real_escape_string($mysqli, $idUtil);
    $docEsc = mysqli_real_escape_string($mysqli, $doc);

    $reqUtil = "SELECT idUtil FROM utilisateur WHERE idUtil = '$idUtilEsc'";
    $resUtil = mysqli_query($mysqli, $reqUtil);

    if (!$resUtil || mysqli_num_rows($resUtil) === 0) {
        echo "<p>Erreur : Utilisateur inexistant</p>";
    } else {
        $reqCheck = "SELECT idDoc, idUtil FROM droit WHERE idDoc = '$docEsc' AND idUtil = '$idUtilEsc'";
        $resCheck = mysqli_query($mysqli, $reqCheck);

        if ($resCheck && mysqli_num_rows($resCheck) > 0) {
            $reqUpdate = "UPDATE droit SET ecriture = '$ecriture', lecture = '$lecture', impression = '$impression' WHERE idDoc = '$docEsc' AND idUtil = '$idUtilEsc'";
            if (mysqli_query($mysqli, $reqUpdate)) {
                echo "<p>Mise à jour des droits d'accès réussie</p>";
            } else {
                echo "<p>Erreur lors de la mise à jour des droits d'accès</p>";
            }
        } else {
            $reqInsert = "INSERT INTO droit (idDoc, idUtil, ecriture, lecture, impression) VALUES ('$docEsc', '$idUtilEsc', '$ecriture', '$lecture', '$impression')";
            if (mysqli_query($mysqli, $reqInsert)) {
                echo "<p>Insertion des droits d'accès réussie</p>";
            } else {
                echo "<p>Erreur lors de l'insertion des droits d'accès</p>";
            }
        }
    }
    mysqli_close($mysqli);
}
?>
</body>
</html>
