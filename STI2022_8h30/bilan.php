<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Bilan des évaluations</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h3>Bilan des évaluations (année en cours)</h3>
<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'sti2022_8h30');
if (!$mysqli) {
    echo '<p class="msg">Erreur de connexion à la base de données.</p>';
    exit;
}
mysqli_set_charset($mysqli, 'utf8mb4');

$sql = "SELECT m.libelle,
               AVG(e.securite) AS moySecurite,
               AVG(e.conduite) AS moyConduite,
               AVG(e.confort) AS moyConfort,
               COUNT(*) AS nbTests
        FROM modeleVoiture m, evaluation e
        WHERE m.idModele = e.idModele
          AND YEAR(e.dateTest) = YEAR(CURDATE())
        GROUP BY m.idModele, m.libelle
        ORDER BY m.libelle";

$res = mysqli_query($mysqli, $sql);

if ($res && mysqli_num_rows($res) > 0) {
    echo '<table>';
    echo '<thead><tr><th>Modèle</th><th>Sécurité</th><th>Conduite</th><th>Confort</th><th>Nbr tests</th></tr></thead>';
    echo '<tbody>';
    while ($row = mysqli_fetch_assoc($res)) {
        $libelle = htmlspecialchars($row['libelle'], ENT_QUOTES, 'UTF-8');
        $moySec = number_format((float) $row['moySecurite'], 2);
        $moyCond = number_format((float) $row['moyConduite'], 2);
        $moyConf = number_format((float) $row['moyConfort'], 2);
        $nb = (int) $row['nbTests'];
        echo '<tr>';
        echo '<td>' . $libelle . '</td>';
        echo '<td>' . $moySec . '</td>';
        echo '<td>' . $moyCond . '</td>';
        echo '<td>' . $moyConf . '</td>';
        echo '<td>' . $nb . '</td>';
        echo '</tr>';
    }
    echo '</tbody></table>';
} else {
    echo '<p class="msg">Aucune évaluation enregistrée pour l\'année en cours.</p>';
}

mysqli_close($mysqli);
?>
</body>
</html>
