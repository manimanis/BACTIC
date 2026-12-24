<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Enregistrement d'un testeur</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'sti2022_8h30');
if (!$mysqli) {
    echo '<p class="msg">Erreur de connexion à la base de données.</p>';
    exit;
}
mysqli_set_charset($mysqli, 'utf8mb4');

if (
    isset($_POST['numPermis']) &&
    isset($_POST['nom']) &&
    isset($_POST['prenom']) &&
    isset($_POST['genre'])
) {
    $numPermis = mysqli_real_escape_string($mysqli, trim($_POST['numPermis']));
    $nom = mysqli_real_escape_string($mysqli, trim($_POST['nom']));
    $prenom = mysqli_real_escape_string($mysqli, trim($_POST['prenom']));
    $genre = mysqli_real_escape_string($mysqli, trim($_POST['genre']));

    $sqlCheck = "SELECT numPermis FROM testeur WHERE numPermis = '$numPermis'";
    $resCheck = mysqli_query($mysqli, $sqlCheck);

    if ($resCheck && mysqli_num_rows($resCheck) > 0) {
        echo '<p class="msg">Numéro de permis déjà existant</p>';
    } else {
        $sqlInsert = "INSERT INTO testeur (numPermis, nom, prenom, genre) VALUES ('$numPermis', '$nom', '$prenom', '$genre')";
        if (mysqli_query($mysqli, $sqlInsert)) {
            echo '<p class="msg">Enregistrement fait avec succès</p>';
        } else {
            echo '<p class="msg">Erreur lors de l\'enregistrement du testeur.</p>';
        }
    }
} else {
    echo '<p class="msg">Données du formulaire manquantes.</p>';
}

mysqli_close($mysqli);
?>
<p><a href="enregistrement.html">Retour</a></p>
</body>
</html>
