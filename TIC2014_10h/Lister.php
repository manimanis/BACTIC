<?php
mysqli_report(MYSQLI_REPORT_OFF);

$revues = array();
$erreur = '';

$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'tic2014_10h');
if (!$mysqli) {
    $erreur = 'Erreur de connexion à la base de données.';
} else {
    mysqli_set_charset($mysqli, 'utf8mb4');

    $sql = "SELECT Titre, PrixMens FROM Revue ORDER BY Titre";
    $res = mysqli_query($mysqli, $sql);
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $revues[] = $row;
        }
    } else {
        $erreur = 'Erreur lors de la récupération des revues.';
    }

    mysqli_close($mysqli);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des revues</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-container">
        <h2 class="page-title">Liste des revues disponibles</h2>
        <?php if ($erreur !== '') { ?>
            <div class="message-box message-error">
                <?php echo htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php } elseif (count($revues) === 0) { ?>
            <div class="message-box message-info">
                Aucune revue disponible.
            </div>
        <?php } else { ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th class="num-col">Prix mensuel (DT)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($revues as $revue) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($revue['Titre'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="num-col"><?php echo number_format((float) $revue['PrixMens'], 3, '.', ' '); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } ?>
    </div>
</body>
</html>
