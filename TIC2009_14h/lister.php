<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des voitures disponibles</title>
  <link rel="stylesheet" href="css.css">
</head>
<body>
  <h1>Liste des voitures disponibles</h1>
  <table class="table">
    <tr>
      <th>Matricule Voiture</th>
      <th>Marque</th>
      <th>Couleur</th>
      <th>Disponible</th>
    </tr>
  <?php
  mysqli_report(MYSQLI_REPORT_OFF);
  $mysqli = mysqli_connect('127.0.0.1', 'root', '', 'tic2009_14h');
  if (!$mysqli) {
    die("</table><p>Impossible de se connecter à la base de données</p>");
  }
  mysqli_set_charset($mysqli, 'utf8mb4');

  $query = "SELECT * FROM voiture WHERE disponible = 'Oui'";
  $res = mysqli_query($mysqli, $query);
  if (!$res) {
    mysqli_close($mysqli);
    die("</table><p>Erreur lors de la requête</p>");
  }
  while ($voiture = mysqli_fetch_array($res)) {
    echo "<tr>";
    echo "<td>{$voiture['matricule_voit']}</td>";
    echo "<td>{$voiture['marque']}</td>";
    echo "<td>{$voiture['couleur']}</td>";
    echo "<td>{$voiture['disponible']}</td>";
    echo "</tr>";
  }
  mysqli_close($mysqli);
  ?>
  </table>
</body>
</html>