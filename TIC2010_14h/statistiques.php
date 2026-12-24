<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des livres empruntés</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Liste des livres empruntés</h1>
  <?php

  if (!isset($_POST['typelivre'])) {
    die("<p>Utiliser le formulaire pour accéder à cette page</p>");
  }

  $typelivre = $_POST['typelivre'];
  
  mysqli_report(MYSQLI_REPORT_OFF);
  $mysqli = mysqli_connect('127.0.0.1', 'root', '', 'tic2010_14h');
  mysqli_set_charset($mysqli, 'utf8mb4');

  echo "<h2>Type livre : {$typelivre}</h2>";

  $query = "SELECT DISTINCT l.numlivre, l.titrelivre, l.nbrexemplairesdisp
            FROM livre AS l, emprunt AS e
            WHERE l.numlivre = e.numlivre AND typelivre = '$typelivre'";
  $res = mysqli_query($mysqli, $query);
  if (mysqli_num_rows($res) == 0) {
    echo "<p>Aucun livre n'a été emprunté de cette catégorie!</p>";
  }

  while ($livre = mysqli_fetch_array($res)) {
    echo "<h3>{$livre['titrelivre']}</h3>";
    echo "<p><b>Numéro livre</b>: {$livre['numlivre']}</p>";
    echo "<p><b>Titre livre</b>: {$livre['titrelivre']}</p>";
    echo "<p><b>Nombre d'exemplaire</b>: {$livre['nbrexemplairesdisp']}</p>";

    $query = "SELECT COALESCE(COUNT(numlivre), 0) AS nbremprunte 
              FROM emprunt 
              WHERE numlivre = '{$livre['numlivre']}' 
              GROUP BY numlivre";
    $res1 = mysqli_query($mysqli, $query);
    $emprunt = mysqli_fetch_array($res1);
    echo "<p><b>Exemplaires empruntés</b>: {$emprunt['nbremprunte']}</p>";
  }
  mysqli_close($mysqli);
  ?>
</body>
</html>