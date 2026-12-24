<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques</title>
    <style>
        table {
            border-collapse: collapse;
        }
        th {
            background-color: #333;
            color: #fff;
        }
        td, th {
            border: #000 solid 1px;
            padding: 5px 10px;
        }
    </style>
</head>
<body>
<?php 
if (!isset($_POST['matricule'])) {
    die("<p>Sélectionner un pilote svp!</p>");
}

mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'bd_2015');
mysqli_set_charset($mysqli, 'utf8mb4');

$matricule = $_POST['matricule'];

$query = "SELECT * FROM pilote WHERE  matricule = '$matricule'";
$res = mysqli_query($mysqli, $query);
$pilote = mysqli_fetch_array($res);
if (!$pilote) {
    mysqli_close($mysqli);
    die("<p>Pilote introuvable!</p>");
}

echo "<p><strong>{$pilote['Nom']} {$pilote['Prenom']}</strong> a effectué les vols suivants:</p>";

echo "<table>";
echo "<tr><th>Marque</th><th>Durée Totale</th><th>Nbre de vols</th></tr>";
$query = "SELECT matpilote, a.Marque, SUM(duree) AS total_duree, COUNT(duree) AS nbr_vols
          FROM avion a, vol v
          WHERE a.idavion = v.idavion AND matpilote = '$matricule'
          GROUP BY matpilote, a.Marque";
$res = mysqli_query($mysqli, $query);
while ($row = mysqli_fetch_array($res)) {
    echo "<tr>";
    echo "<td>".$row['Marque']."</td>";
    echo "<td>".$row['total_duree']."</td>";
    echo "<td>".$row['nbr_vols']."</td>";
    echo "</tr>";
}
echo "</table>";
mysqli_close($mysqli);
?>
</body>
</html>