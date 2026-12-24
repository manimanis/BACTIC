<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Location d'un habit</title>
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
    isset($_POST['codeHab']) &&
    isset($_POST['cin']) &&
    isset($_POST['duree'])
) {
    $codeHab = (int) $_POST['codeHab'];
    $cin = mysqli_real_escape_string($mysqli, trim($_POST['cin']));
    $duree = (int) $_POST['duree'];

    $sqlHabit = "SELECT disponible FROM habit WHERE codeHab = $codeHab";
    $resHabit = mysqli_query($mysqli, $sqlHabit);
    $rowHabit = $resHabit ? mysqli_fetch_assoc($resHabit) : null;

    if (!$rowHabit) {
        echo '<p class="msg">Erreur : habit inexistant</p>';
    } elseif ($rowHabit['disponible'] === 'N') {
        echo '<p class="msg">Erreur : habit déjà loué</p>';
    } else {
        $sqlClient = "SELECT cin FROM client WHERE cin = '$cin'";
        $resClient = mysqli_query($mysqli, $sqlClient);

        if (!$resClient || mysqli_num_rows($resClient) === 0) {
            echo '<p class="msg">Erreur : client inexistant</p>';
        } else {
            $sqlInsert = "INSERT INTO location (dateLoc, codeHab, cin, duree)
                          VALUES (CURDATE(), $codeHab, '$cin', $duree)";
            $sqlUpdate = "UPDATE habit SET disponible = 'N' WHERE codeHab = $codeHab";

            if (mysqli_query($mysqli, $sqlInsert) && mysqli_query($mysqli, $sqlUpdate)) {
                echo '<p class="msg">Location effectuée avec succès</p>';
            } else {
                echo '<p class="msg">Erreur lors de la location de l\'habit.</p>';
            }
        }
    }
} else {
    echo '<p class="msg">Données du formulaire manquantes.</p>';
}

mysqli_close($mysqli);
?>
<p><a href="location.html">Retour</a></p>
</body>
</html>
