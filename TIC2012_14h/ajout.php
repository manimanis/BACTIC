<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <title>Ajout d'un commentaire</title>
  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <?php
  mysqli_report(MYSQLI_REPORT_OFF);
  $mysqli = mysqli_connect("127.0.0.1", "root", "", 'tic2012_14h');

  // pour bien afficher les caractères accentués
  mysqli_set_charset($mysqli, 'utf8mb4');
  

  $pseudo = $_POST["pseudo"];
  $contenu = $_POST["contenu"];
  $date = date("Y-m-d H:i;s");
  $num_sujet = $_POST["num_sujet"];

  $res = mysqli_query($mysqli, "SELECT COUNT(*) FROM Membre WHERE pseudo = '$pseudo'");
  $row = mysqli_fetch_array($res);

  if ($row[0] == 0) {
    echo '<p class="error">Pseudo Incorrect.</p>';
    die();
  }

  mysqli_query($mysqli, "INSERT INTO Commentaire (contenu, datecom, pseudo, numsujet)
               VALUES ('$contenu','$date','$pseudo','$num_sujet')");

  if (mysqli_affected_rows($mysqli) == -1) {
    echo '<p class="error">L\'insertion des données a échoué.</p>';
  } else {
    echo '<p class="success">Données insérées avec succés.</font></p>';
  }
  ?>
</body>

</html>