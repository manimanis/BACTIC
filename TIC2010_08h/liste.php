<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des transactions</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Liste des transactions</h1>
  <?php

  if (!isset($_POST['numcompte']) || !isset($_POST['motpasse'])) {
    die("<p>Utiliser le formulaire pour accéder à cette page</p>");
  }

  $motpasse = $_POST['motpasse'];
  $numcompte = $_POST['numcompte'];

  mysqli_report(MYSQLI_REPORT_OFF);
  $mysqli = mysqli_connect('127.0.0.1', 'root', '', 'tic2010_08h');
  mysqli_set_charset($mysqli, 'utf8mb4');

  $query = "SELECT * FROM compte WHERE numcompte = '$numcompte'";
  $res = mysqli_query($mysqli, $query);
  if (mysqli_num_rows($res) == 0) {
    $compte_ok = FALSE;
  } else {
    $compte = mysqli_fetch_array($res);
    $compte_ok = $compte['motpasse'] == $motpasse;
  }
  if (!$compte_ok) {
    mysqli_close($mysqli);
    die("<p>Contacter votre banque pour vérifier les paramètres de votre identification.</p>");
  }
  
  $query = "SElECT * FROM transaction WHERE numcompte = '$numcompte'";
  $res = mysqli_query($mysqli, $query);
  ?>
  <p><b>Numéro de compte : </b> <?php echo $compte['numcompte']; ?></p>
  <p><b>Nom & Prénom : </b> <?php echo $compte['nomprenom']; ?></p>
  <?php
  if (mysqli_num_rows($res) == 0) {
    echo "<p>Aucune transaction actuellement!</p>";
  } else {
  ?>
  <table class="table">
    <tr>
      <th>Id</th>
      <th>Date</th>
      <th>Libellé</th>
      <th>Montant</th>
    </tr>
  <?php 
    while ($trans = mysqli_fetch_array($res)) {
      echo "<tr>";
      echo "<td>" . $trans['idtrans'] . "</td>";
      echo "<td>" . $trans['datetrans'] . "</td>";
      echo "<td>" . $trans['libelletrans'] . "</td>";
      echo "<td>" . $trans['monttrans'] . "</td>";
      echo "</tr>";
    }
    echo "</table>";
  }
  mysqli_close($mysqli);
  ?>
  <p><b>Solde actuel : </b> <?php echo $compte['solde']; ?></p>
</body>
</html>