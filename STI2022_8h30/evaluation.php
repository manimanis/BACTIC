<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Evaluation d'un modèle</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect('127.0.0.1', 'root', '', 'sti2022_8h30');
if (!$mysqli) {
    echo '<p class="msg">Erreur de connexion à la base de données.</p>';
    exit;
}
mysqli_set_charset($mysqli, 'utf8mb4');

if (
    isset($_POST['numPermis']) &&
    isset($_POST['idModele']) &&
    isset($_POST['securite']) &&
    isset($_POST['conduite']) &&
    isset($_POST['confort'])
) {
    $numPermis = mysqli_real_escape_string($mysqli, trim($_POST['numPermis']));
    $idModele = (int) $_POST['idModele'];
    $securite = (int) $_POST['securite'];
    $conduite = (int) $_POST['conduite'];
    $confort = (int) $_POST['confort'];

    $sqlTesteur = "SELECT numPermis FROM testeur WHERE numPermis = '$numPermis'";
    $resTesteur = mysqli_query($mysqli, $sqlTesteur);

    if (!$resTesteur || mysqli_num_rows($resTesteur) === 0) {
        echo '<p class="msg">Testeur non inscrit</p>';
    } else {
        $sqlEval = "SELECT numPermis FROM evaluation WHERE numPermis = '$numPermis' AND idModele = $idModele";
        $resEval = mysqli_query($mysqli, $sqlEval);

        if ($resEval && mysqli_num_rows($resEval) > 0) {
            echo '<p class="msg">Vous avez déjà testé ce modèle</p>';
        } else {
            $sqlInsert = "INSERT INTO evaluation (numPermis, idModele, dateTest, securite, conduite, confort)
                          VALUES ('$numPermis', $idModele, NOW(), $securite, $conduite, $confort)";
            if (mysqli_query($mysqli, $sqlInsert)) {
                echo '<p class="msg">Evaluation enregistrée avec succès</p>';
            } else {
                echo '<p class="msg">Erreur lors de l\'enregistrement de l\'évaluation.</p>';
            }
        }
    }
} else {
    echo '<p class="msg">Données du formulaire manquantes.</p>';
}

mysqli_close($mysqli);
?>
<p><a href="evaluation.html">Retour</a></p>
</body>
</html>
