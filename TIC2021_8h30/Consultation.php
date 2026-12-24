<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Consultation des mesures</title>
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

if (isset($_POST['IdStation']) && isset($_POST['Donnee'])) {
    $idStation = (int) $_POST['IdStation'];
    $donnee = $_POST['Donnee'];

    $sqlStation = "SELECT Nom FROM Station WHERE IdStation = $idStation";
    $resStation = mysqli_query($mysqli, $sqlStation);
    $rowStation = $resStation ? mysqli_fetch_assoc($resStation) : null;

    if (!$rowStation) {
        echo '<p class="msg">Station introuvable.</p>';
    } else {
        $nomStation = htmlspecialchars($rowStation['Nom'], ENT_QUOTES, 'UTF-8');
        echo '<h3>Station : ' . $nomStation . '</h3>';

        $sql = "SELECT Mesure.Saison, Mesure.Annee, Mesure.Temperature, Mesure.Pluie
                FROM Station, Mesure
                WHERE Station.IdStation = Mesure.IdStation
                  AND Station.IdStation = $idStation
                ORDER BY Mesure.Annee, Mesure.Saison";
        $res = mysqli_query($mysqli, $sql);

        if ($res && mysqli_num_rows($res) > 0) {
            echo '<table>';
            echo '<thead><tr><th>Saison</th><th>Année</th><th>Mesure enregistrée</th></tr></thead>';
            echo '<tbody>';
            while ($row = mysqli_fetch_assoc($res)) {
                $saison = htmlspecialchars($row['Saison'], ENT_QUOTES, 'UTF-8');
                $annee = (int) $row['Annee'];
                if ($donnee === 'Temperature') {
                    $valeur = htmlspecialchars($row['Temperature'], ENT_QUOTES, 'UTF-8') . ' °C';
                } else {
                    $valeur = (int) $row['Pluie'] . ' mm';
                }
                echo '<tr><td>' . $saison . '</td><td>' . $annee . '</td><td>' . $valeur . '</td></tr>';
            }
            echo '</tbody></table>';
        } else {
            echo '<p class="msg">Aucune mesure enregistrée pour cette station.</p>';
        }
    }
} else {
    echo '<p class="msg">Données du formulaire manquantes.</p>';
}

mysqli_close($mysqli);
?>
<p><a href="Consultation.html">Retour</a></p>
</body>
</html>
