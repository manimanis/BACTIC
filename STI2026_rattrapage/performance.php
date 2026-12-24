<?php
include "connexion.php";

$sql = "SELECT m.nomMod, AVG(p.valPre) AS moyenne
        FROM modele m, version v, performance p
        WHERE m.idMod = v.idMod
          AND v.idVer = p.idVer
        GROUP BY m.idMod, m.nomMod";

$res = mysqli_query($mysqli, $sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Performance des modèles</title>
    <link rel="stylesheet" href="mesStyles.css">
</head>
<body>
    <h1>Performance des modèles</h1>
<?php
if (!$res || mysqli_num_rows($res) === 0) {
    echo "<p>Aucune mesure de performance enregistrée.</p>";
} else {
    echo "<table border='1'>";
    echo "<tr><th>Modèle</th><th>Moyenne de la précision</th></tr>";
    while ($row = mysqli_fetch_assoc($res)) {
        $moy = round((float)$row["moyenne"], 2);
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["nomMod"]) . "</td>";
        echo "<td style='text-align: center;'>" . htmlspecialchars((string)$moy) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}
mysqli_close($mysqli);
?>
</body>
</html>
