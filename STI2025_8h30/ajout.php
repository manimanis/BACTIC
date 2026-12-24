<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajout d'un utilisateur</title>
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
    $nomPrenom = isset($_POST['nomPrenom']) ? trim($_POST['nomPrenom']) : '';

    if ($idUtil === '' || $nomPrenom === '') {
        echo "<p>Erreur d'insertion des données</p>";
    } else {
        $idUtilEsc = mysqli_real_escape_string($mysqli, $idUtil);
        $nomPrenomEsc = mysqli_real_escape_string($mysqli, $nomPrenom);
        $req = "INSERT INTO utilisateur (idUtil, nomPrenom) VALUES ('$idUtilEsc', '$nomPrenomEsc')";
        if (mysqli_query($mysqli, $req)) {
            echo "<p>Utilisateur ajouté avec succès</p>";
        } else {
            echo "<p>Erreur d'insertion des données</p>";
        }
    }
    mysqli_close($mysqli);
}
?>
</body>
</html>
