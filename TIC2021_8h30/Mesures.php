<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajout des mesures</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'tic2021_8h30');
if (!$mysqli) {
    echo '<p class="msg">Erreur de connexion à la base de données.</p>';
    exit;
}
mysqli_set_charset($mysqli, 'utf8mb4');

if (
    isset($_POST['IdStation']) &&
    isset($_POST['Annee']) &&
    isset($_POST['Saison']) &&
    isset($_POST['Temperature']) &&
    isset($_POST['Pluie'])
) {
    $idStation = (int) $_POST['IdStation'];
    $annee = (int) $_POST['Annee'];
    $saison = mysqli_real_escape_string($mysqli, $_POST['Saison']);
    $temperature = (float) $_POST['Temperature'];
    $pluie = (int) $_POST['Pluie'];

    $sqlCheck = "SELECT IdStation FROM Mesure WHERE IdStation = $idStation AND Annee = $annee AND Saison = '$saison'";
    $resCheck = mysqli_query($mysqli, $sqlCheck);

    if ($resCheck && mysqli_num_rows($resCheck) > 0) {
        echo '<p class="msg">Mesures déjà enregistrées !</p>';
    } else {
        $sqlInsert = "INSERT INTO Mesure (IdStation, Annee, Saison, Temperature, Pluie) VALUES ($idStation, $annee, '$saison', $temperature, $pluie)";
        if (mysqli_query($mysqli, $sqlInsert)) {
            echo '<p class="msg">Ajout effectué avec succès</p>';
        } else {
            echo '<p class="msg">Erreur lors de l\'ajout des mesures.</p>';
        }
    }
} else {
    echo '<p class="msg">Données du formulaire manquantes.</p>';
}

mysqli_close($mysqli);
?>
<p><a href="Mesures.html">Retour</a></p>
</body>
</html>
