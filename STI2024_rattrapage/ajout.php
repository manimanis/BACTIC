<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'sti2024_rattrapage');
if (!$mysqli) {
    die('Erreur de connexion à la base de données.');
}
mysqli_set_charset($mysqli, 'utf8mb4');

$depart = isset($_POST['depart']) ? trim($_POST['depart']) : '';
$arrivee = isset($_POST['arrivee']) ? trim($_POST['arrivee']) : '';
$dateDep = isset($_POST['dateDep']) ? trim($_POST['dateDep']) : '';
$heureDep = isset($_POST['heureDep']) ? trim($_POST['heureDep']) : '';
$prix = isset($_POST['prix']) ? (int) $_POST['prix'] : 0;
$immat = isset($_POST['immat']) ? trim($_POST['immat']) : '';
$mdp = isset($_POST['mdp']) ? $_POST['mdp'] : '';

$departEsc = mysqli_real_escape_string($mysqli, $depart);
$arriveeEsc = mysqli_real_escape_string($mysqli, $arrivee);
$dateDepEsc = mysqli_real_escape_string($mysqli, $dateDep);
$heureDepEsc = mysqli_real_escape_string($mysqli, $heureDep);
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
  <title>Résultat d'ajout de trajet</title>
  <link href="mesStyles.css" rel="stylesheet" type="text/css">
</head>
<body>
  <fieldset>
    <legend>Résultat</legend>
<?php
if (!$resAuth || mysqli_num_rows($resAuth) === 0) {
    echo '<p>Authentification erronée !</p>';
} else {
    $sqlInsert = "INSERT INTO trajet (depart, arrivee, dateDep, heureDep, prix, immat) "
        . "VALUES ('$departEsc', '$arriveeEsc', '$dateDepEsc', '$heureDepEsc', $prix, '$immatEsc')";
    if (mysqli_query($mysqli, $sqlInsert)) {
        echo '<p>Trajet ajouté avec succès</p>';
    } else {
        echo '<p>Erreur lors de l\'ajout du trajet.</p>';
    }
}
mysqli_close($mysqli);
?>
    <p><a href="ajout.html">Retour au formulaire</a></p>
  </fieldset>
</body>
</html>
