<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajout d'un habit</title>
  <link rel="stylesheet" href="mesStyles.css">
</head>
<body>
<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'sti2023_8h30');
if (!$mysqli) {
    echo '<p class="msg">Erreur de connexion à la base de données.</p>';
    exit;
}
mysqli_set_charset($mysqli, 'utf8mb4');

if (
    isset($_POST['codeCat']) &&
    isset($_POST['description']) &&
    isset($_POST['taille']) &&
    isset($_POST['prix'])
) {
    $codeCat = (int) $_POST['codeCat'];
    $description = mysqli_real_escape_string($mysqli, trim($_POST['description']));
    $taille = mysqli_real_escape_string($mysqli, trim($_POST['taille']));
    $prix = (int) $_POST['prix'];

    $sql = "INSERT INTO habit (description, taille, prix, disponible, codeCat)
            VALUES ('$description', '$taille', $prix, 'D', $codeCat)";

    if (mysqli_query($mysqli, $sql)) {
        echo '<p class="msg">Enregistrement réalisé avec succès</p>';
    } else {
        echo '<p class="msg">Erreur lors de l\'enregistrement de l\'habit.</p>';
    }
} else {
    echo '<p class="msg">Données du formulaire manquantes.</p>';
}

mysqli_close($mysqli);
?>
<p><a href="ajout.html">Retour</a></p>
</body>
</html>
