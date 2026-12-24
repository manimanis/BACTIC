<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription d'un assuré</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Inscription d'un assuré</h1>
  <?php

  if (!isset($_POST['matricule']) || !isset($_POST['ncin']) || !isset($_POST['nom']) || !isset($_POST['prenom']) || !isset($_POST['etatcivil']) || !isset($_POST['typeassurance']) || !isset($_POST['nbrenfant'])) {
    die("<p>Utiliser le formulaire pour accéder à cette page</p>");
  }

  $matricule = $_POST["matricule"];
  $ncin = $_POST['ncin'];
  $nom = $_POST['nom'];
  $prenom = $_POST['prenom'];
  $etatcivil = $_POST['etatcivil'];
  $typeassurance = $_POST['typeassurance'];
  $nbrenfant = (int)($_POST['nbrenfant']);

  mysqli_report(MYSQLI_REPORT_OFF);
  $mysqli = mysqli_connect('127.0.0.1', 'root', '', 'tic2010_11h');
  mysqli_set_charset($mysqli, 'utf8mb4');

  $query = "SELECT * FROM assure WHERE matricule = '$matricule' OR ncin = '$ncin'";
  $res = mysqli_query($mysqli, $query);
  if (mysqli_num_rows($res) != 0) {
    echo ("<p>Transaction échouée : Numéro de matricule '$matricule' et/ou le numéro CIN '$ncin' déjà utilisées</p>");
    while ($abonne = mysqli_fetch_array($res)) {
      echo "<p><b>Matricule</b>: {$abonne['matricule']}</p>";
      echo "<p><b>N° CIN</b>: {$abonne['ncin']}</p>";
      echo "<p><b>Nom & Prénom</b>: {$abonne['nom']} {$abonne['prenom']}</p>";
      echo "<p><b>Etat civil</b>: {$abonne['etatcivil']}</p>";
      echo "<p><b>Type d'assurance</b>: {$abonne['typeassurance']}</p>";
      echo "<p><b>Nombre d'enfants</b>: {$abonne['nbrenfant']}</p>";
    }
    mysqli_close($mysqli);
    die();
  }
  
  $query = "INSERT INTO assure (matricule, ncin, nom, prenom, etatcivil, typeassurance, nbrenfant)
            VALUES ('$matricule', '$ncin', '$nom', '$prenom', '$etatcivil', '$typeassurance', '$nbrenfant')";
  $res1 = mysqli_query($mysqli, $query);
  if ($res1) {
    echo "<p>L'abonné est inséré avec succès!</p>";
  } else {
    echo "<p>Echec de l'opération.</p>";
  }
  mysqli_close($mysqli);
  ?>
</body>
</html>