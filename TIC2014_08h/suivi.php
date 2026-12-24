<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des consultations</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <h1>Liste des consultations</h1>
  <?php
  $maintenant = time();
  $datecons = date("Y-m-d", $maintenant);
  
  mysqli_report(MYSQLI_REPORT_OFF);
  $mysqli = mysqli_connect("127.0.0.1", "root", "", 'TIC2014_08h');
  mysqli_set_charset($mysqli, 'utf8mb4');

  $req = "SELECT * 
          FROM patient AS p, consultation AS c
          WHERE p.mat = c.mat AND c.datecons = '$datecons'";
  $res = mysqli_query($mysqli, $req);
  if (mysqli_num_rows($res) == 0) {
    echo "<p>Aucune consultation pour le $datecons</p>";
  } else {
    echo '<table class="table">';
    echo '<tr>';
    echo '<th>Nom</th>';
    echo '<th>Prénom</th>';
    echo '<th>Date consultation</th>';
    echo '<th>Détails consultation</th>';
    echo '</tr>';
    while ($cons = mysqli_fetch_array($res)) {
      echo '<tr>';
      echo '<td>' . $cons['nom'] . '</td>';
      echo '<td>' . $cons['prenom'] . '</td>';
      echo '<td>' . $cons['datecons'] . '</td>';
      echo '<td>' . $cons['detailcons'] . '</td>';
      echo '</tr>';
    }
    echo '</table>';
  }
  mysqli_close($mysqli);
  ?>
</body>

</html>