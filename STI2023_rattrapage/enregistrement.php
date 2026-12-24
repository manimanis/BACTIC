<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'sti2023_rattrapage');
if (!$mysqli) {
    die('Erreur de connexion à la base de données.');
}
mysqli_set_charset($mysqli, 'utf8mb4');

$cinExp = isset($_POST['cinExp']) ? trim($_POST['cinExp']) : '';
$nomDest = isset($_POST['nomDest']) ? trim($_POST['nomDest']) : '';
$adrDest = isset($_POST['adrDest']) ? trim($_POST['adrDest']) : '';
$codePostal = isset($_POST['codePostal']) ? trim($_POST['codePostal']) : '';
$fragile = isset($_POST['fragile']) ? trim($_POST['fragile']) : '';
$idTrans = isset($_POST['idTrans']) ? trim($_POST['idTrans']) : '';

$cinExpEsc = mysqli_real_escape_string($mysqli, $cinExp);
$nomDestEsc = mysqli_real_escape_string($mysqli, $nomDest);
$adrDestEsc = mysqli_real_escape_string($mysqli, $adrDest);
$codePostalInt = (int) $codePostal;
$fragileEsc = mysqli_real_escape_string($mysqli, $fragile);
$idTransEsc = mysqli_real_escape_string($mysqli, $idTrans);

$sqlCheck = "SELECT cinExp FROM expediteur WHERE cinExp = '$cinExpEsc'";
$resCheck = mysqli_query($mysqli, $sqlCheck);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Résultat d'enregistrement</title>
  <link rel="stylesheet" href="mesStyles.css">
</head>
<body>
  <fieldset>
    <legend>Résultat</legend>
<?php
if (!$resCheck || mysqli_num_rows($resCheck) === 0) {
    echo '<p>Erreur : Expéditeur inexistant !</p>';
} else {
    $sqlInsert = "INSERT INTO colis (dateColis, nomDest, adrDest, codePostal, fragile, etat, cinExp, idTrans) "
        . "VALUES (NOW(), '$nomDestEsc', '$adrDestEsc', $codePostalInt, '$fragileEsc', 0, '$cinExpEsc', '$idTransEsc')";
    if (mysqli_query($mysqli, $sqlInsert)) {
        echo '<p>Enregistrement réalisé avec succès</p>';
    } else {
        echo '<p>Erreur lors de l\'enregistrement du colis.</p>';
    }
}
mysqli_close($mysqli);
?>
    <p><a href="enregistrement.html">Retour au formulaire</a></p>
  </fieldset>
</body>
</html>
