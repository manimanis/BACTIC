<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'sti2023_rattrapage');
if (!$mysqli) {
    die('Erreur de connexion à la base de données.');
}
mysqli_set_charset($mysqli, 'utf8mb4');

$dateDeb = isset($_POST['dateDeb']) ? trim($_POST['dateDeb']) : '';
$dateFin = isset($_POST['dateFin']) ? trim($_POST['dateFin']) : '';
$nonLivre = isset($_POST['nonLivre']);
$livre = isset($_POST['livre']);

$conditions = array();

if ($dateDeb !== '' && $dateFin !== '') {
    $dateDebEsc = mysqli_real_escape_string($mysqli, $dateDeb);
    $dateFinEsc = mysqli_real_escape_string($mysqli, $dateFin);
    $conditions[] = "DATE(c.dateColis) BETWEEN '$dateDebEsc' AND '$dateFinEsc'";
} elseif ($dateDeb !== '') {
    $dateDebEsc = mysqli_real_escape_string($mysqli, $dateDeb);
    $conditions[] = "DATE(c.dateColis) >= '$dateDebEsc'";
} elseif ($dateFin !== '') {
    $dateFinEsc = mysqli_real_escape_string($mysqli, $dateFin);
    $conditions[] = "DATE(c.dateColis) <= '$dateFinEsc'";
}

$etats = array();
if ($nonLivre) {
    $etats[] = '0';
}
if ($livre) {
    $etats[] = '1';
}

if (count($etats) > 0) {
    $conditions[] = 'c.etat IN (' . implode(',', $etats) . ')';
} else {
    $conditions[] = '1 = 0';
}

$sql = "SELECT c.idColis, c.dateColis, c.nomDest, c.adrDest, c.codePostal, c.etat "
    . "FROM colis c "
    . "WHERE " . implode(' AND ', $conditions) . " "
    . "ORDER BY c.dateColis DESC";

$res = mysqli_query($mysqli, $sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Liste des colis</title>
  <link rel="stylesheet" href="mesStyles.css">
</head>
<body>
  <fieldset>
    <legend>Liste des colis</legend>
<?php
if ($res && mysqli_num_rows($res) > 0) {
    echo '<table>';
    echo '<tr><th>Colis</th><th>Date dépôt</th><th>Destinataire</th><th>Adresse destinataire</th><th>Etat</th></tr>';
    while ($row = mysqli_fetch_assoc($res)) {
        $etatTxt = ((int) $row['etat'] === 1) ? 'Livré' : 'Non livré';
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['idColis']) . '</td>';
        echo '<td>' . htmlspecialchars($row['dateColis']) . '</td>';
        echo '<td>' . htmlspecialchars($row['nomDest']) . '</td>';
        echo '<td>' . htmlspecialchars($row['adrDest'] . ' - ' . $row['codePostal']) . '</td>';
        echo '<td>' . $etatTxt . '</td>';
        echo '</tr>';
    }
    echo '</table>';
} else {
    echo '<p>Aucun colis ne correspond aux critères sélectionnés.</p>';
}
mysqli_close($mysqli);
?>
    <p><a href="suivi.html">Retour à la recherche</a></p>
  </fieldset>
</body>
</html>
