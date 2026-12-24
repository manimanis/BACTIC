<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Enregistrement d'un avis</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="conteneur">
    <h1>Dépôt d'un avis</h1>
    <?php
    if (
      !isset($_POST['pseudo']) ||
      !isset($_POST['idlog']) ||
      !isset($_POST['note']) ||
      !isset($_POST['commentaire'])
    ) {
      echo '<p class="message message-erreur">Veuillez passer par le formulaire de dépôt d\'avis.</p>';
    } else {
      $pseudo = trim($_POST['pseudo']);
      $idlog = trim($_POST['idlog']);
      $noteStr = trim($_POST['note']);
      $commentaire = trim($_POST['commentaire']);

      mysqli_report(MYSQLI_REPORT_OFF);
      $mysqli = mysqli_connect('127.0.0.1', 'root', '', 'tic2014_14h');

      if (!$mysqli) {
        echo '<p class="message message-erreur">Erreur de connexion à la base de données.</p>';
      } else {
        mysqli_set_charset($mysqli, 'utf8mb4');

        $pseudoEsc = mysqli_real_escape_string($mysqli, $pseudo);
        $idlogEsc = mysqli_real_escape_string($mysqli, $idlog);
        $commentaireEsc = mysqli_real_escape_string($mysqli, $commentaire);

        if ($pseudo === '' || $idlog === '' || !ctype_digit($noteStr) || (int)$noteStr < 0 || (int)$noteStr > 10) {
          echo '<p class="message message-erreur">Données invalides. Veuillez vérifier le formulaire.</p>';
        } else {
          $note = (int)$noteStr;
          $reqVerif = "SELECT Pseudo FROM internaute WHERE Pseudo = '$pseudoEsc'";
          $resVerif = mysqli_query($mysqli, $reqVerif);

          if (!$resVerif || mysqli_num_rows($resVerif) === 0) {
            echo '<p class="message message-erreur">Pseudo erroné</p>';
          } else {
            $dateAvis = date('Y-m-d H:i:s');
            $reqInsert = "INSERT INTO avis (Pseudo, IdLog, DateAvis, Note, Commentaire)
                          VALUES ('$pseudoEsc', '$idlogEsc', '$dateAvis', $note, '$commentaireEsc')";
            $resInsert = mysqli_query($mysqli, $reqInsert);

            if ($resInsert) {
              echo '<p class="message message-succes">Opération effectuée avec succès ! Votre avis a été enregistré.</p>';
            } else {
              echo '<p class="message message-erreur">Échec de l\'enregistrement de l\'avis.</p>';
            }
          }
        }
        mysqli_close($mysqli);
      }
    }
    ?>
    <p class="retour"><a href="Ajouter.html">Déposer un autre avis</a> | <a href="index.html">Retour à l'accueil</a></p>
  </div>
</body>

</html>
