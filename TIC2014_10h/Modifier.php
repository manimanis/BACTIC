<?php
mysqli_report(MYSQLI_REPORT_OFF);

$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'tic2014_10h');
if (!$mysqli) {
    $type = 'message-error';
    $message = 'Erreur de connexion à la base de données.';
} else {
    mysqli_set_charset($mysqli, 'utf8mb4');

    $cin = isset($_POST['cin']) ? trim($_POST['cin']) : '';
    $adresse = isset($_POST['adresse']) ? trim($_POST['adresse']) : '';

    if ($cin === '' || $adresse === '') {
        $type = 'message-error';
        $message = 'Veuillez remplir tous les champs du formulaire.';
    } else {
        $cinEsc = mysqli_real_escape_string($mysqli, $cin);
        $adresseEsc = mysqli_real_escape_string($mysqli, $adresse);

        $resAbonne = mysqli_query($mysqli, "SELECT Cin FROM Abonne WHERE Cin = '$cinEsc'");
        if (!$resAbonne || mysqli_num_rows($resAbonne) === 0) {
            $type = 'message-error';
            $message = 'Abonné inexistant';
        } else {
            $sqlUpdate = "UPDATE Abonne SET Adresse = '$adresseEsc' WHERE Cin = '$cinEsc'";
            if (mysqli_query($mysqli, $sqlUpdate)) {
                $type = 'message-success';
                $message = 'Mise à jour de l\'adresse effectuée avec succès.';
            } else {
                $type = 'message-error';
                $message = 'Erreur lors de la mise à jour de l\'adresse.';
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
    <title>Résultat de la mise à jour</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-container">
        <h2 class="page-title">Mise à jour d'un abonné</h2>
        <div class="message-box <?php echo $type; ?>">
            <?php echo $message; ?>
        </div>
        <div class="actions-center">
            <a href="Modifier.html" class="btn-link">Retour</a>
        </div>
    </div>
</body>
</html>
