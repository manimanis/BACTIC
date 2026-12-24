<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajout d'un bijou</title>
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
    $desc = isset($_POST['desc']) ? trim($_POST['desc']) : '';
    $prix = isset($_POST['prix']) ? intval($_POST['prix']) : 0;
    $poids = isset($_POST['poids']) ? intval($_POST['poids']) : 0;

    $metaux = [];
    if (isset($_POST['c1'])) {
        $metaux[] = 'A';
    }
    if (isset($_POST['c2'])) {
        $metaux[] = 'R';
    }
    if (isset($_POST['c3'])) {
        $metaux[] = 'P';
    }

    if ($idBij === '' || $desc === '' || count($metaux) === 0) {
        echo "<p>Erreur d'insertion</p>";
    } else {
        $idBijEsc = mysqli_real_escape_string($mysqli, $idBij);
        $descEsc = mysqli_real_escape_string($mysqli, $desc);
        $reqBijou = "INSERT INTO bijou (idBij, description, prixVente, poids) VALUES ('$idBijEsc', '$descEsc', $prix, $poids)";
        $ok = mysqli_query($mysqli, $reqBijou);

        if ($ok) {
            for ($i = 0; $i < count($metaux); $i++) {
                $idMet = mysqli_real_escape_string($mysqli, $metaux[$i]);
                $reqComp = "INSERT INTO composition (idBij, idMet) VALUES ('$idBijEsc', '$idMet')";
                if (!mysqli_query($mysqli, $reqComp)) {
                    $ok = false;
                }
            }
        }

        if ($ok) {
            echo "<p>Ajout effectué avec succès</p>";
        } else {
            echo "<p>Erreur d'insertion</p>";
        }
    }
    mysqli_close($mysqli);
}
?>
</body>
</html>
