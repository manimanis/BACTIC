<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'sti2024_8h30');
if (!$mysqli) {
    die('Erreur de connexion à la base de données.');
}
mysqli_set_charset($mysqli, 'utf8mb4');

$idMem = isset($_POST['idMem']) ? (int) $_POST['idMem'] : 0;
$mdp = isset($_POST['mdp']) ? $_POST['mdp'] : '';
$idJar = isset($_POST['idJar']) ? trim($_POST['idJar']) : '';
$numPar = isset($_POST['numPar']) ? (int) $_POST['numPar'] : 0;

$mdpEsc = mysqli_real_escape_string($mysqli, $mdp);
$idJarEsc = mysqli_real_escape_string($mysqli, $idJar);

$sqlMembre = "SELECT idMem FROM membre WHERE idMem = $idMem AND mdp = '$mdpEsc'";
$resMembre = mysqli_query($mysqli, $sqlMembre);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Résultat d'affectation</title>
  <link href="mesStyles.css" rel="stylesheet" type="text/css">
</head>
<body>
  <fieldset>
    <legend>Résultat</legend>
<?php
if (!$resMembre || mysqli_num_rows($resMembre) === 0) {
    echo '<p>Membre inexistant !</p>';
} else {
    $sqlPar = "SELECT idPar FROM parcelle WHERE numPar = $numPar AND idJar = '$idJarEsc'";
    $resPar = mysqli_query($mysqli, $sqlPar);
    if (!$resPar || mysqli_num_rows($resPar) === 0) {
        echo '<p>Parcelle introuvable !</p>';
    } else {
        $rowPar = mysqli_fetch_assoc($resPar);
        $idPar = (int) $rowPar['idPar'];

        $sqlAff = "SELECT idMem FROM affectation WHERE idMem = $idMem AND idPar = $idPar";
        $resAff = mysqli_query($mysqli, $sqlAff);
        if ($resAff && mysqli_num_rows($resAff) > 0) {
            echo '<p>Affectation existante !</p>';
        } else {
            $sqlInsert = "INSERT INTO affectation (idMem, idPar, dateDeb) VALUES ($idMem, $idPar, CURDATE())";
            if (mysqli_query($mysqli, $sqlInsert)) {
                echo '<p>Affectation réussie</p>';
            } else {
                echo '<p>Erreur lors de l\'affectation.</p>';
            }
        }
    }
}
mysqli_close($mysqli);
?>
    <p><a href="affectation.html">Retour au formulaire</a></p>
  </fieldset>
</body>
</html>
