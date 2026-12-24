<?php
mysqli_report(MYSQLI_REPORT_OFF);

$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'tic2014_10h');
if (!$mysqli) {
    $type = 'message-error';
    $message = 'Erreur de connexion à la base de données.';
} else {
    mysqli_set_charset($mysqli, 'utf8mb4');

    $cin = isset($_POST['cin']) ? trim($_POST['cin']) : '';
    $code = isset($_POST['code']) ? trim($_POST['code']) : '';
    $duree = isset($_POST['duree']) ? (int) $_POST['duree'] : 0;

    if ($cin === '' || $code === '' || ($duree !== 3 && $duree !== 6 && $duree !== 12)) {
        $type = 'message-error';
        $message = 'Veuillez remplir tous les champs du formulaire correctement.';
    } else {
        $cinEsc = mysqli_real_escape_string($mysqli, $cin);
        $codeEsc = mysqli_real_escape_string($mysqli, $code);

        $resAbonne = mysqli_query($mysqli, "SELECT Cin, Nom, Prenom FROM Abonne WHERE Cin = '$cinEsc'");
        if (!$resAbonne || mysqli_num_rows($resAbonne) === 0) {
            $type = 'message-error';
            $message = 'Abonné inexistant';
        } else {
            $resRevue = mysqli_query($mysqli, "SELECT Code, Titre, PrixMens FROM Revue WHERE Code = '$codeEsc'");
            if (!$resRevue || mysqli_num_rows($resRevue) === 0) {
                $type = 'message-error';
                $message = 'Revue inexistante';
            } else {
                $revue = mysqli_fetch_assoc($resRevue);
                $resCheck = mysqli_query(
                    $mysqli,
                    "SELECT DateEch FROM Abonnement WHERE Cin = '$cinEsc' AND Code = '$codeEsc' AND DateEch > CURDATE()"
                );

                if ($resCheck && mysqli_num_rows($resCheck) > 0) {
                    $type = 'message-error';
                    $message = 'Vous êtes déjà abonné à cette revue';
                } else {
                    $dateAbon = date('Y-m-d');
                    $dateEch = date('Y-m-d', strtotime('+' . $duree . ' months'));
                    $montant = (float) $revue['PrixMens'] * $duree;

                    $sqlInsert = "INSERT INTO Abonnement (Cin, Code, DateAbon, DateEch) VALUES ('$cinEsc', '$codeEsc', '$dateAbon', '$dateEch')";
                    if (mysqli_query($mysqli, $sqlInsert)) {
                        $type = 'message-success';
                        $titreHtml = htmlspecialchars($revue['Titre'], ENT_QUOTES, 'UTF-8');
                        $montantFmt = number_format($montant, 3, '.', ' ');
                        $message = 'Abonnement ajouté avec succès pour la revue <strong>' . $titreHtml . '</strong>.<br>'
                            . 'Montant à payer : <strong>' . $montantFmt . ' DT</strong><br>'
                            . 'Date d\'échéance : <strong>' . htmlspecialchars($dateEch, ENT_QUOTES, 'UTF-8') . '</strong>';
                    } else {
                        $type = 'message-error';
                        $message = 'Erreur lors de l\'enregistrement de l\'abonnement.';
                    }
                }
            }
        }
    }

    mysqli_close($mysqli);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat de l'ajout</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-container">
        <h2 class="page-title">Ajout d'un abonnement</h2>
        <div class="message-box <?php echo $type; ?>">
            <?php echo $message; ?>
        </div>
        <div class="actions-center">
            <a href="Ajouter.html" class="btn-link">Retour</a>
        </div>
    </div>
</body>
</html>
