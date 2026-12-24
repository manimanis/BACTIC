<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'sti2024_8h30');
if (!$mysqli) {
    die('Erreur de connexion à la base de données.');
}
mysqli_set_charset($mysqli, 'utf8mb4');

$nomMem = isset($_POST['nomMem']) ? trim($_POST['nomMem']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$dateNais = isset($_POST['dateNais']) ? trim($_POST['dateNais']) : '';
$genre = isset($_POST['genre']) ? trim($_POST['genre']) : '';
$mdp = isset($_POST['mdp']) ? $_POST['mdp'] : '';

$nomMemEsc = mysqli_real_escape_string($mysqli, $nomMem);
$emailEsc = mysqli_real_escape_string($mysqli, $email);
$dateNaisEsc = mysqli_real_escape_string($mysqli, $dateNais);
$genreEsc = mysqli_real_escape_string($mysqli, $genre);
$mdpEsc = mysqli_real_escape_string($mysqli, $mdp);

$sqlCheck = "SELECT idMem FROM membre WHERE email = '$emailEsc'";
$resCheck = mysqli_query($mysqli, $sqlCheck);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Résultat d'inscription</title>
  <link href="mesStyles.css" rel="stylesheet" type="text/css">
</head>
<body>
  <fieldset>
    <legend>Résultat</legend>
<?php
if ($resCheck && mysqli_num_rows($resCheck) > 0) {
    echo '<p>Adresse email déjà utilisée !</p>';
} else {
    $sqlInsert = "INSERT INTO membre (nomMem, genre, dateNais, email, mdp) "
        . "VALUES ('$nomMemEsc', '$genreEsc', '$dateNaisEsc', '$emailEsc', '$mdpEsc')";
    if (mysqli_query($mysqli, $sqlInsert)) {
        $idGenere = mysqli_insert_id($mysqli);
        echo '<p>' . $idGenere . ' - Inscription réussie</p>';
    } else {
        echo '<p>Erreur lors de l\'inscription.</p>';
    }
}
mysqli_close($mysqli);
?>
    <p><a href="inscription.html">Retour au formulaire</a></p>
  </fieldset>
</body>
</html>
