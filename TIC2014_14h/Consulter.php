<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Consultation des avis</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="conteneur">
    <h1>Consultation des avis</h1>
    <?php
    if (!isset($_POST['idlog']) || trim($_POST['idlog']) === '') {
      echo '<p class="message message-erreur">Veuillez sélectionner un logiciel depuis le formulaire de consultation.</p>';
    } else {
      $idlog = trim($_POST['idlog']);

      mysqli_report(MYSQLI_REPORT_OFF);
      $mysqli = mysqli_connect('127.0.0.1', 'root', '', 'tic2014_14h');

      if (!$mysqli) {
        echo '<p class="message message-erreur">Erreur de connexion à la base de données.</p>';
      } else {
        mysqli_set_charset($mysqli, 'utf8mb4');

        $idlogEsc = mysqli_real_escape_string($mysqli, $idlog);
        $reqLog = "SELECT Libelle, Description FROM logiciel WHERE IdLog = '$idlogEsc'";
        $resLog = mysqli_query($mysqli, $reqLog);

        if (!$resLog || mysqli_num_rows($resLog) === 0) {
          echo '<p class="message message-erreur">Logiciel introuvable.</p>';
        } else {
          $log = mysqli_fetch_assoc($resLog);
          $libelle = htmlspecialchars($log['Libelle'], ENT_QUOTES, 'UTF-8');
          $description = htmlspecialchars($log['Description'], ENT_QUOTES, 'UTF-8');

          echo '<h2>' . $libelle . ' &nbsp; ' . $description . '</h2>';

          $reqAvis = "SELECT a.DateAvis, a.Pseudo, a.Note, a.Commentaire
                      FROM avis a, logiciel l
                      WHERE a.IdLog = l.IdLog AND l.IdLog = '$idlogEsc'
                      ORDER BY a.Note DESC, a.DateAvis DESC";
          $resAvis = mysqli_query($mysqli, $reqAvis);

          if (!$resAvis || mysqli_num_rows($resAvis) === 0) {
            echo '<p class="message message-info">Aucun avis déposé pour ce logiciel.</p>';
          } else {
            echo '<ul class="liste-avis">';
            while ($row = mysqli_fetch_assoc($resAvis)) {
              $dateAvis = htmlspecialchars($row['DateAvis'], ENT_QUOTES, 'UTF-8');
              $pseudo = htmlspecialchars($row['Pseudo'], ENT_QUOTES, 'UTF-8');
              $note = (int)$row['Note'];
              $etoiles = str_repeat('*', $note);
              $commentaire = htmlspecialchars($row['Commentaire'], ENT_QUOTES, 'UTF-8');

              echo '<li>';
              echo '<strong>' . $dateAvis . ' &nbsp; ' . $pseudo . ' &nbsp; <span class="etoiles">' . $etoiles . '</span></strong>';
              if ($commentaire !== '') {
                echo '<span class="commentaire">' . $commentaire . '</span>';
              }
              echo '</li>';
            }
            echo '</ul>';
          }
        }
        mysqli_close($mysqli);
      }
    }
    ?>
    <p class="retour"><a href="Consulter.html">Autre consultation</a> | <a href="index.html">Retour à l'accueil</a></p>
  </div>
</body>

</html>
