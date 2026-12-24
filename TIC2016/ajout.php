<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ajout d'un spectacle</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <h1>Ajout d'un spectacle</h1>
  <?php
  if (!isset($_POST['idpiece']) || !isset($_POST['idsalle']) || !isset($_POST['jj']) || !isset($_POST['mm']) || !isset($_POST['aaaa'])) {
    die("<p>Utiliser le formulaire pour accéder à cette page</p>");
  }

  $idpiece = $_POST["idpiece"];
  $idsalle = $_POST["idsalle"];
  if ((strcmp((string)$idpiece, '1') <> 0 && strcmp((string)$idpiece, '2') <> 0 && strcmp((string)$idpiece, '3') <> 0 && strcmp((string)$idpiece, '4') <> 0 && strcmp((string)$idpiece, '5') <> 0) ||
      (strcmp((string)$idsalle, 'TM') <> 0 && strcmp((string)$idsalle, 'QA') <> 0 && strcmp((string)$idsalle, 'EN') <> 0 && strcmp((string)$idsalle, 'EA') <> 0)) {
    die("<p>Choix de la pièce ou de la salle invalide</p>");
  }
  $jj = (int)($_POST["jj"]);
  $mm = (int)($_POST["mm"]);
  $aaaa = (int)($_POST["aaaa"]);
  if (!checkdate($mm, $jj, $aaaa)) {
    die("<p>Date invalide</p>");
  }
  $date = substr('0000' . $aaaa, -4) . '-' . substr('00' . $mm, -2) . '-' . substr('00' . $jj, -2);

  mysqli_report(MYSQLI_REPORT_OFF);
  $mysqli = mysqli_connect('localhost', 'root', '', 'tic2016');
  mysqli_set_charset($mysqli, 'utf8mb4');

  $query = "SELECT * FROM spectacle WHERE datespectacle='$date' AND idsalle='$idsalle';";
  $res = mysqli_query($mysqli, $query);
  if (mysqli_num_rows($res) != 0) {
    mysqli_close($mysqli);
    die("<p>Salle déja occupée à cette date</p>");
  }

  $query = "SELECT * FROM spectacle WHERE datespectacle='$date' AND idpiece='$idpiece';";
  $res2 = mysqli_query($mysqli, $query);
  if (mysqli_num_rows($res2) != 0) {
    mysqli_close($mysqli);
    die("<p>Piece déja programmée</p>");
  }

  $query = "INSERT INTO spectacle (idpiece, datespectacle, idsalle) 
             VALUES ('$idpiece','$date','$idsalle')";
  $res = mysqli_query($mysqli, $query);
  if ($res) {
    echo "<p>Ajout effectué avec succès.</p>";
  } else {
    echo "<p>Erreur d'ajout des informations.</p>";
  }
  mysqli_close($mysqli);
  ?>
</body>

</html>