<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ajout de livres</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Ajout de livres</h1>
  <?php

  if (!isset($_POST['numlivre']) || !isset($_POST['typelivre']) || !isset($_POST['titrelivre']) || !isset($_POST['nbrexemplaires'])) {
    die("<p>Utiliser le formulaire pour accéder à cette page</p>");
  }

  $numlivre = $_POST['numlivre'];
  $typelivre = $_POST['typelivre'];
  $titrelivre = $_POST['titrelivre'];
  $nbrexemplaires = (int)($_POST['nbrexemplaires']);

  mysqli_report(MYSQLI_REPORT_OFF);
  $mysqli = mysqli_connect('127.0.0.1', 'root', '', 'tic2010_14h');
  mysqli_set_charset($mysqli, 'utf8mb4');

  $query = "SELECT * FROM livre WHERE numlivre = '$numlivre'";
  $res = mysqli_query($mysqli, $query);
  if (mysqli_num_rows($res) != 0) {
    echo ("<p>Transaction échouée : Un livre portant le numéro '$numlivre' est déjà utilisé.</p>");
  } else {
    $query = "INSERT INTO livre (numlivre, typelivre, titrelivre, nbrexemplairesdisp)
              VALUES ('$numlivre', '$typelivre', '$titrelivre', '$nbrexemplaires')";
    $res1 = mysqli_query($mysqli, $query);
    if ($res1) {
      echo "<p>Le livre a été inséré avec succès!</p>";
    } else {
      echo "<p>Echec de l'opération.</p>";
      mysqli_close($mysqli);
      die();
    }
  }

  $query = "SELECT * FROM livre WHERE numlivre = '$numlivre'";
  $res = mysqli_query($mysqli, $query);
  $livre = mysqli_fetch_array($res);

  echo "<p><b>Numéro livre</b>: {$livre['numlivre']}</p>";
  echo "<p><b>Type livre</b>: {$livre['typelivre']}</p>";
  echo "<p><b>Titre livre</b>: {$livre['titrelivre']}</p>";
  echo "<p><b>Nombre d'exemplaire</b>: {$livre['nbrexemplairesdisp']}</p>";
  mysqli_close($mysqli);
  ?>
</body>
</html>