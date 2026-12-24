<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Liste des logiciels évalués</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="conteneur">
    <h1>Liste des logiciels évalués</h1>
    <?php
    mysqli_report(MYSQLI_REPORT_OFF);
    $mysqli = mysqli_connect('127.0.0.1', 'root', '', 'tic2014_14h');

    if (!$mysqli) {
      echo '<p class="message message-erreur">Erreur de connexion à la base de données.</p>';
    } else {
      mysqli_set_charset($mysqli, 'utf8mb4');

      $req = "SELECT l.Libelle, AVG(a.Note) AS Moyenne
              FROM logiciel l, avis a
              WHERE l.IdLog = a.IdLog
              GROUP BY l.IdLog, l.Libelle
              ORDER BY Moyenne DESC";
      $res = mysqli_query($mysqli, $req);

      if (!$res || mysqli_num_rows($res) === 0) {
        echo '<p class="message message-info">Aucun logiciel évalué pour le moment.</p>';
      } else {
        echo '<table class="tableau">';
        echo '<tr><th>Libellé</th><th>Moyenne des notes</th></tr>';
        while ($row = mysqli_fetch_assoc($res)) {
          $libelle = htmlspecialchars($row['Libelle'], ENT_QUOTES, 'UTF-8');
          $moyenne = number_format((float)$row['Moyenne'], 2, '.', '');
          echo '<tr>';
          echo '<td>' . $libelle . '</td>';
          echo '<td>' . $moyenne . ' / 10</td>';
          echo '</tr>';
        }
        echo '</table>';
      }
      mysqli_close($mysqli);
    }
    ?>
    <p class="retour"><a href="index.html">Retour à l'accueil</a></p>
  </div>
</body>

</html>
