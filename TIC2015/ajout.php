<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout d'un pilote</title>
</head>
<body>
<?php
if (!isset($_POST['matricule']) || !isset($_POST['nom']) || !isset($_POST['prenom'])
    || !isset($_POST['genre']) || !isset($_POST['email'])) {
        die("<p>Remplir le formulaire d'ajout d'un pilote convenablement!</p>");
}

mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'bd_2015');
mysqli_set_charset($mysqli, 'utf8mb4');

$matricule = $_POST['matricule'];
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$genre = $_POST['genre'];
$email = $_POST['email'];

$query = "SELECT COUNT(*) AS nb_pilotes FROM pilote WHERE Matricule = '$matricule'";
$row = mysqli_fetch_array(mysqli_query($mysqli, $query));
$nb_pilotes = $row['nb_pilotes'];
if ($nb_pilotes != 0) {
    mysqli_close($mysqli);
    die("<p>Pilote existant!</p>");
}

$query = "INSERT INTO pilote (matricule, nom, prenom, genre, email)  
          VALUES ('$matricule', '$nom', '$prenom', '$genre', '$email')";
$res = mysqli_query($mysqli, $query);
if ($res) {
    echo "Données insérées avec succès!";
} else {
    echo "Erreur lors de l'insertion des données";
}
mysqli_close($mysqli);
?>    
</body>
</html>
