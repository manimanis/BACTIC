<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Affichage des droits d'accès</title>
    <link rel="stylesheet" href="mesStyles.css">
</head>
<body>
<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'sti2025_8h30');
if (!$mysqli) {
    echo "<p>Erreur de connexion à la base de données.</p>";
} else {
    mysqli_set_charset($mysqli, 'utf8mb4');
    $doc = isset($_POST['doc']) ? trim($_POST['doc']) : '';
    $docEsc = mysqli_real_escape_string($mysqli, $doc);

    $req = "SELECT nomDoc FROM document WHERE idDoc = '$docEsc'";
    $res = mysqli_query($mysqli, $req);

    if ($res && mysqli_num_rows($res) !== 0) {
        $enreg = mysqli_fetch_assoc($res);
        echo "<h2>Les droits d'accès relatifs au document : " . htmlspecialchars($enreg['nomDoc']) . "</h2>";

        $reqDroits = "SELECT u.nomPrenom, dr.ecriture, dr.lecture, dr.impression FROM utilisateur u, droit dr WHERE u.idUtil = dr.idUtil AND dr.idDoc = '$docEsc'";
        $resDroits = mysqli_query($mysqli, $reqDroits);

        if ($resDroits && mysqli_num_rows($resDroits) > 0) {
            echo "<table>";
            echo "<tr><th>Utilisateur</th><th>Ecriture</th><th>Lecture</th><th>Impression</th></tr>";
            while ($row = mysqli_fetch_assoc($resDroits)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['nomPrenom']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ecriture']) . "</td>";
                echo "<td>" . htmlspecialchars($row['lecture']) . "</td>";
                echo "<td>" . htmlspecialchars($row['impression']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>Aucun droit d'accès enregistré pour ce document.</p>";
        }
    } else {
        echo "<p>Document introuvable.</p>";
    }
    mysqli_close($mysqli);
}
?>
</body>
</html>
