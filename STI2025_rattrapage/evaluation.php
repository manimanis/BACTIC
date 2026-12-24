<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat de l'évaluation</title>
    <link rel="stylesheet" href="mesStyles.css">
</head>
<body>
<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'sti2025_rattrapage');
if (!$mysqli) {
    echo "<p>Erreur de connexion à la base de données.</p>";
} else {
    mysqli_set_charset($mysqli, 'utf8mb4');
    $cinChef = isset($_POST['cinChef']) ? trim($_POST['cinChef']) : '';
    $idDeg = isset($_POST['idDeg']) ? trim($_POST['idDeg']) : '';
    $orig = isset($_POST['orig']) ? floatval($_POST['orig']) : 0;
    $pres = isset($_POST['pres']) ? floatval($_POST['pres']) : 0;
    $gout = isset($_POST['gout']) ? floatval($_POST['gout']) : 0;

    $cinChefEsc = mysqli_real_escape_string($mysqli, $cinChef);
    $idDegEsc = mysqli_real_escape_string($mysqli, $idDeg);

    $reqChef = "SELECT cinChef FROM chef WHERE cinChef = '$cinChefEsc'";
    $resChef = mysqli_query($mysqli, $reqChef);

    if (!$resChef || mysqli_num_rows($resChef) === 0) {
        echo "<p>Erreur : Chef inexistant !</p>";
    } else {
        $reqCheck = "SELECT idDeg, cinChef FROM evaluation WHERE idDeg = '$idDegEsc' AND cinChef = '$cinChefEsc'";
        $resCheck = mysqli_query($mysqli, $reqCheck);

        if ($resCheck && mysqli_num_rows($resCheck) > 0) {
            echo "<p>Erreur : Chef déjà évalué par ce dégustateur.</p>";
        } else {
            $note = round(($orig + $pres + $gout) / 3, 2);
            $reqInsert = "INSERT INTO evaluation (idDeg, cinChef, note) VALUES ('$idDegEsc', '$cinChefEsc', $note)";
            if (mysqli_query($mysqli, $reqInsert)) {
                echo "<p>L'évaluation du plat est effectuée avec succès.</p>";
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
