<?php
mysqli_report(MYSQLI_REPORT_OFF);

$tel = isset($_POST['tel']) ? trim($_POST['tel']) : '';
$dateRep = isset($_POST['dateRep']) ? trim($_POST['dateRep']) : '';

$estErreur = false;
$message = '';

function estDateValidePhp($ch) {
    if (strlen($ch) !== 10 || $ch[4] !== '-' || $ch[7] !== '-') {
        return false;
    }
    $anneeStr = substr($ch, 0, 4);
    $moisStr = substr($ch, 5, 2);
    $jourStr = substr($ch, 8, 2);
    if (!ctype_digit($anneeStr) || !ctype_digit($moisStr) || !ctype_digit($jourStr)) {
        return false;
    }
    return checkdate(intval($moisStr), intval($jourStr), intval($anneeStr));
}

$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'tic2012_11h');

if (!$mysqli) {
    $estErreur = true;
    $message = 'Erreur de connexion à la base de données : ' . htmlspecialchars(mysqli_connect_error(), ENT_QUOTES, 'UTF-8');
} else {
    mysqli_set_charset($mysqli, 'utf8mb4');

    if (strlen($tel) !== 8 || !ctype_digit($tel)) {
        $estErreur = true;
        $message = 'Le numéro de téléphone doit être composé de 8 chiffres.';
    } elseif (!estDateValidePhp($dateRep)) {
        $estErreur = true;
        $message = 'La date de réparation doit respecter le format aaaa-mm-jj.';
    } else {
        $telEsc = mysqli_real_escape_string($mysqli, $tel);
        $dateRepEsc = mysqli_real_escape_string($mysqli, $dateRep);

        // Vérifier l'existence d'une réclamation non traitée pour ce client
        $reqCheck = "SELECT r.NumRec, c.Nom, c.Prenom "
                  . "FROM Reclamation r, Client c "
                  . "WHERE r.TelClt = c.TelClt AND r.TelClt = '$telEsc' AND r.Etat = 'N'";
        $resCheck = mysqli_query($mysqli, $reqCheck);

        if (!$resCheck || mysqli_num_rows($resCheck) === 0) {
            $estErreur = true;
            $message = 'Aucune réclamation non traitée pour ce client';
        } else {
            $row = mysqli_fetch_assoc($resCheck);
            $numRec = intval($row['NumRec']);
            $nomComplet = htmlspecialchars($row['Prenom'] . ' ' . $row['Nom'], ENT_QUOTES, 'UTF-8');

            $reqUpdate = "UPDATE Reclamation SET Etat = 'O', DateRep = '$dateRepEsc' "
                       . "WHERE TelClt = '$telEsc' AND Etat = 'N'";

            if (mysqli_query($mysqli, $reqUpdate)) {
                $message = "Traitement effectué avec succès : la réclamation n° $numRec du client $nomComplet a été marquée comme traitée le $dateRepEsc.";
            } else {
                $estErreur = true;
                $message = 'Erreur lors de la mise à jour : ' . htmlspecialchars(mysqli_error($mysqli), ENT_QUOTES, 'UTF-8');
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
  <title>Résultat - Traitement d'une réclamation</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="page-body">
  <div class="card">
    <h1 class="page-title">TRAITEMENT D'UNE RECLAMATION</h1>
    <div class="message <?php echo $estErreur ? 'message-error' : 'message-success'; ?>">
      <?php echo $message; ?>
    </div>
    <div class="back-link">
      <a href="Traitement.html" class="btn btn-primary">Retour au formulaire</a>
    </div>
  </div>
</body>
</html>
