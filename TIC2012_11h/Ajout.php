<?php
mysqli_report(MYSQLI_REPORT_OFF);

$tel = isset($_POST['tel']) ? trim($_POST['tel']) : '';
$cat = isset($_POST['cat']) ? trim($_POST['cat']) : '';
$desc = isset($_POST['desc']) ? trim($_POST['desc']) : '';

$estErreur = false;
$message = '';

$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'tic2012_11h');

if (!$mysqli) {
    $estErreur = true;
    $message = 'Erreur de connexion à la base de données : ' . htmlspecialchars(mysqli_connect_error(), ENT_QUOTES, 'UTF-8');
} else {
    mysqli_set_charset($mysqli, 'utf8mb4');

    if (strlen($tel) !== 8 || !ctype_digit($tel)) {
        $estErreur = true;
        $message = 'Le numéro de téléphone doit être composé de 8 chiffres.';
    } elseif ($cat === '' || !ctype_digit($cat)) {
        $estErreur = true;
        $message = 'Veuillez choisir une catégorie valide.';
    } else {
        $idCat = intval($cat);
        $telEsc = mysqli_real_escape_string($mysqli, $tel);
        $descEsc = mysqli_real_escape_string($mysqli, $desc);

        // Vérifier que la catégorie existe et si c'est "Autres"
        $reqCat = "SELECT IdCat, Libelle FROM Categorie WHERE IdCat = $idCat";
        $resCat = mysqli_query($mysqli, $reqCat);

        if (!$resCat || mysqli_num_rows($resCat) === 0) {
            $estErreur = true;
            $message = 'La catégorie sélectionnée est introuvable.';
        } else {
            $rowCat = mysqli_fetch_assoc($resCat);
            if ($rowCat['Libelle'] === 'Autres' && $desc === '') {
                $estErreur = true;
                $message = 'Le champ Description doit être non vide pour la catégorie Autres.';
            } else {
                // Vérifier que le client existe
                $reqClient = "SELECT TelClt, Nom, Prenom FROM Client WHERE TelClt = '$telEsc'";
                $resClient = mysqli_query($mysqli, $reqClient);

                if (!$resClient || mysqli_num_rows($resClient) === 0) {
                    $estErreur = true;
                    $message = "Le client portant le numéro $tel n'est pas enregistré dans la base de données.";
                } else {
                    $rowClient = mysqli_fetch_assoc($resClient);

                    // Vérifier s'il a déjà une réclamation non traitée
                    $reqRec = "SELECT NumRec FROM Reclamation WHERE TelClt = '$telEsc' AND Etat = 'N'";
                    $resRec = mysqli_query($mysqli, $reqRec);

                    if ($resRec && mysqli_num_rows($resRec) > 0) {
                        $estErreur = true;
                        $message = 'Ce client admet déjà une réclamation non encore traitée.';
                    } else {
                        // Insertion de la nouvelle réclamation
                        $reqInsert = "INSERT INTO Reclamation (Description, Etat, DateRec, DateRep, TelClt, IdCat) "
                                   . "VALUES ('$descEsc', 'N', NOW(), NULL, '$telEsc', $idCat)";

                        if (mysqli_query($mysqli, $reqInsert)) {
                            $numRec = mysqli_insert_id($mysqli);
                            $nomComplet = htmlspecialchars($rowClient['Prenom'] . ' ' . $rowClient['Nom'], ENT_QUOTES, 'UTF-8');
                            $libelleCat = htmlspecialchars($rowCat['Libelle'], ENT_QUOTES, 'UTF-8');
                            $message = "Réclamation n° $numRec ajoutée avec succès pour le client $nomComplet (Catégorie : $libelleCat).";
                        } else {
                            $estErreur = true;
                            $message = "Erreur lors de l'ajout de la réclamation : " . htmlspecialchars(mysqli_error($mysqli), ENT_QUOTES, 'UTF-8');
                        }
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
  <title>Résultat - Ajout d'une réclamation</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="page-body">
  <div class="card">
    <h1 class="page-title">AJOUT D'UNE RECLAMATION</h1>
    <div class="message <?php echo $estErreur ? 'message-error' : 'message-success'; ?>">
      <?php echo $message; ?>
    </div>
    <div class="back-link">
      <a href="Ajout.html" class="btn btn-primary">Retour au formulaire</a>
    </div>
  </div>
</body>
</html>
