<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bilan des évaluations</title>
    <link rel="stylesheet" href="mesStyles.css">
</head>
<body>
<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'sti2025_rattrapage');
if (!$mysqli) {
    echo "<p>Erreur de connexion à la base de données.</p>";
} else {
    mysqli_set_charset($mysqli, 'utf8mb4');

    $totalDeg = 0;
    $resDeg = mysqli_query($mysqli, "SELECT COUNT(*) AS nb FROM degustateur");
    if ($resDeg && $rowDeg = mysqli_fetch_assoc($resDeg)) {
        $totalDeg = intval($rowDeg['nb']);
    }

    $req = "SELECT c.nomChef, p.nomPla, ROUND(AVG(e.note), 2) AS moy, COUNT(e.idDeg) AS nbEval
            FROM chef c, plat p, evaluation e
            WHERE c.codePla = p.codePla AND c.cinChef = e.cinChef
            GROUP BY c.cinChef, c.nomChef, p.nomPla
            ORDER BY moy DESC";
    $res = mysqli_query($mysqli, $req);

    if ($res && mysqli_num_rows($res) > 0) {
        echo "<table>";
        echo "<tr><th>Nom chef</th><th>Nom plat</th><th>Moyenne notes</th><th>Etat</th></tr>";
        while ($row = mysqli_fetch_assoc($res)) {
            $nbEval = intval($row['nbEval']);
            $etat = ($nbEval >= $totalDeg && $totalDeg > 0) ? "Evaluation terminée" : "Evaluation en cours";
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['nomChef']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nomPla']) . "</td>";
            echo "<td>" . htmlspecialchars(number_format(floatval($row['moy']), 2, '.', '')) . "</td>";
            echo "<td>" . $etat . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Aucune évaluation enregistrée.</p>";
    }
    mysqli_close($mysqli);
}
?>
</body>
</html>
