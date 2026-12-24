<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande de pizza</title>
</head>
<body>
  <h1>Commande de pizza</h1>
  <?php

  if (!isset($_POST['idpizza']) || !isset($_POST['tel']) || !isset($_POST['qtecmd']) || !isset($_POST['motpass'])) {
    die("<p>Utiliser le formulaire pour accéder à cette page</p>");
  }

  $idpizza = $_POST['idpizza'];
  $qtecmd = $_POST['qtecmd'];
  $tel = $_POST['tel'];
  $motpass = $_POST['motpass'];

  mysqli_report(MYSQLI_REPORT_OFF);
  $mysqli = mysqli_connect('127.0.0.1', 'root', '', 'tic2020');
  mysqli_set_charset($mysqli, 'utf8mb4');

  $query = "SELECT * FROM client WHERE tel = '$tel' AND motpass = '$motpass'";
  $res = mysqli_query($mysqli, $query);
  if (mysqli_num_rows($res) == 0) {
    echo "<p>N° de téléphone ou mot de passe erroné!</p>";
  } else {
    $datecmd = date('Y-m-d H:i:s');
    $query = "INSERT INTO commande (idpizza, tel, datecmd, qtecmd)
              VALUES ('$idpizza', '$tel', '$datecmd', '$qtecmd')";
    $res = mysqli_query($mysqli, $query);
    if ($res) {
      echo "<p>Opération réussie!</p>";
    } else {
      echo "<p>Echec de l'opération!</p>";
    }
  }
  mysqli_close($mysqli);
  
  ?>
</body>
</html>