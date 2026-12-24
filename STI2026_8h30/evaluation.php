<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Evaluation d'un bijou</title>
    <link rel="stylesheet" href="mesStyles.css">
</head>
<body>
<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'sti2026_8h30');
if (!$mysqli) {
    echo "<p>Erreur de connexion à la base de données.</p>";
} else {
    mysqli_set_charset($mysqli, 'utf8mb4');
    $idBij = isset($_POST['idBij']) ? trim($_POST['idBij']) : '';
    $idExp = isset($_POST['idExp']) ? trim($_POST['idExp']) : '';
    $finition = isset($_POST['finition']) ? intval($_POST['finition']) : 0;
    $originalite = isset($_POST['originalite']) ? trim($_POST['originalite']) : '';
    $commentaire = isset($_POST['commentaire']) ? trim($_POST['commentaire']) : '';

    $idBijEsc = mysqli_real_escape_string($mysqli, $idBij);
    $idExpEsc = mysqli_real_escape_string($mysqli, $idExp);
    $origEsc = mysqli_real_escape_string($mysqli, $originalite);
    $commEsc = mysqli_real_escape_string($mysqli, $commentaire);

    $reqBij = "SELECT idBij FROM bijou WHERE idBij = '$idBijEsc'";
    $resBij = mysqli_query($mysqli, $reqBij);

    if (!$resBij || mysqli_num_rows($resBij) === 0) {
        echo "<p>Bijou inexistant</p>";
    } else {
        $reqCheck = "SELECT idExp, idBij FROM evaluation WHERE idExp = '$idExpEsc' AND idBij = '$idBijEsc'";
        $resCheck = mysqli_query($mysqli, $reqCheck);

        if ($resCheck && mysqli_num_rows($resCheck) > 0) {
            echo "<p>Bijou déjà évalué par cet expert</p>";
        } else {
            $reqInsert = "INSERT INTO evaluation (idExp, idBij, finition, originalite, commentaire, dateEv)
                          VALUES ('$idExpEsc', '$idBijEsc', $finition, '$origEsc', '$commEsc', NOW())";
            if (mysqli_query($mysqli, $reqInsert)) {
                echo "<p>Evaluation enregistrée avec succès</p>";
            } else {
                echo "<p>Erreur lors de l'enregistrement de l'évaluation.</p>";
            }
        }
    }
    mysqli_close($mysqli);
}
?>
</body>
</html>
