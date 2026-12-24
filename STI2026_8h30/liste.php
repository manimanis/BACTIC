<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des bijoux originaux</title>
    <link rel="stylesheet" href="mesStyles.css">
</head>
<body>
<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'sti2026_8h30');
if (!$mysqli) {
    echo "<p>Erreur de connexion à la base de données.</p>";
} else {
    mysqli_set_charset($mysqli, 'utf8mb4');
    $req = "SELECT b.idBij, b.description, ROUND(AVG(e.finition), 2) AS moyenne
            FROM bijou b, evaluation e
            WHERE b.idBij = e.idBij AND e.originalite = 'O'
            GROUP BY b.idBij, b.description";
    $res = mysqli_query($mysqli, $req);

    if ($res && mysqli_num_rows($res) > 0) {
        echo "<table>";
        echo "<tr><th>Identifiant</th><th>Description</th><th>Moyenne (Finition)</th></tr>";
        while ($row = mysqli_fetch_assoc($res)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['idBij']) . "</td>";
            echo "<td>" . htmlspecialchars($row['description']) . "</td>";
            echo "<td>" . htmlspecialchars(number_format(floatval($row['moyenne']), 2, '.', '')) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Aucun bijou original trouvé.</p>";
    }
    mysqli_close($mysqli);
}
?>
</body>
</html>
