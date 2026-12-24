<?php
include "connexion.php";

$des = isset($_POST["des"]) ? intval($_POST["des"]) : 0;
$dd = isset($_POST["DD"]) ? trim($_POST["DD"]) : "";
$df = isset($_POST["DF"]) ? trim($_POST["DF"]) : "";
$affDuree = isset($_POST["duree"]);
$affPrix = isset($_POST["prix"]);
$affCapacite = isset($_POST["capacite"]);

$sql = "SELECT c.libCro, n.nomNav, c.dateDepart, c.duree, c.prix, n.capacite
        FROM croisiere c, navire n
        WHERE c.idNav = n.idNav
          AND c.idDes = $des
          AND c.dateDepart BETWEEN '$dd' AND '$df'
        ORDER BY c.dateDepart ASC";

$res = mysqli_query($mysqli, $sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat de la recherche</title>
    <link rel="stylesheet" href="styles2.css">
</head>
<body>
<?php
if (!$res || mysqli_num_rows($res) === 0) {
    echo "<p>Aucune croisière programmée pour cette période</p>";
} else {
    echo "<table border='1'>";
    echo "<tr>";
    echo "<th>Croisière</th>";
    echo "<th>Navire</th>";
    echo "<th>Départ</th>";
    if ($affDuree) {
        echo "<th>Durée</th>";
    }
    if ($affPrix) {
        echo "<th>Prix</th>";
    }
    if ($affCapacite) {
        echo "<th>Capacité</th>";
    }
    echo "</tr>";

    while ($row = mysqli_fetch_array($res)) {
        echo "<tr>";
        echo "<td>" . $row["libCro"] . "</td>";
        echo "<td>" . $row["nomNav"] . "</td>";
        echo "<td>" . $row["dateDepart"] . "</td>";
        if ($affDuree) {
            echo "<td>" . $row["duree"] . "</td>";
        }
        if ($affPrix) {
            echo "<td>" . $row["prix"] . "</td>";
        }
        if ($affCapacite) {
            echo "<td>" . $row["capacite"] . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}
mysqli_close($mysqli);
?>
</body>
</html>
