<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'sti2024_rattrapage');
if (!$mysqli) {
    die('Erreur de connexion à la base de données.');
}
mysqli_set_charset($mysqli, 'utf8mb4');

$nbPlace = isset($_POST['nbPlace']) ? (int) $_POST['nbPlace'] : 0;
$mobRed = isset($_POST['mobRed']) ? 'O' : 'N';
$siegBb = isset($_POST['siegBb']) ? 'O' : 'N';
$wifi = isset($_POST['wifi']) ? 'O' : 'N';
$immat = isset($_POST['immat']) ? trim($_POST['immat']) : '';
$mdp = isset($_POST['mdp']) ? $_POST['mdp'] : '';

$immatEsc = mysqli_real_escape_string($mysqli, $immat);
$mdpEsc = mysqli_real_escape_string($mysqli, $mdp);

$sqlAuth = "SELECT t.immat FROM taxi t, chauffeur c "
    . "WHERE t.idChauf = c.idChauf AND t.immat = '$immatEsc' AND c.mdp = '$mdpEsc'";
$resAuth = mysqli_query($mysqli, $sqlAuth);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Résultat de mise à jour</title>
  <link href="mesStyles.css" rel="stylesheet" type="text/css">
</head>
<body>
  <fieldset>
    <legend>Résultat</legend>
<?php
if (!$resAuth || mysqli_num_rows($resAuth) === 0) {
    echo '<p>Authentification erronée!</p>';
} else {
    $sqlUpdate = "UPDATE taxi SET nbPlace = $nbPlace, mobRed = '$mobRed', siegBb = '$siegBb', wifi = '$wifi' "
        . "WHERE immat = '$immatEsc'";
    if (mysqli_query($mysqli, $sqlUpdate)) {
        echo '<p>Mise à jour effectuée avec succès</p>';
    } else {
        echo '<p>Erreur lors de la mise à jour du taxi.</p>';
    }
}
mysqli_close($mysqli);
?>
    <p><a href="majTaxi.html">Retour au formulaire</a></p>
  </fieldset>
</body>
</html>
