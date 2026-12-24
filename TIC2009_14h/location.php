<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Location de voitures</title>
  <link rel="stylesheet" href="css.css">
</head>
<body>
  <h1>Location de voitures</h1>
  <?php
  if (!isset($_POST['num_cin']) || !isset($_POST['nom']) || !isset($_POST['prenom']) || !isset($_POST['matricule_voit'])) {
    die("<p>Utiliser le formulaire pour accéder à cette page</p>");
  }

  $num_cin = $_POST['num_cin'];
  $nom = $_POST['nom'];
  $prenom = $_POST['prenom'];
  $matricule_voit = $_POST['matricule_voit'];

  mysqli_report(MYSQLI_REPORT_OFF);
  $mysqli = mysqli_connect('127.0.0.1', 'root', '', 'tic2009_14h');
  if (!$mysqli) {
    die("<p>Impossible de se connecter à la base de données</p>");
  }
  mysqli_set_charset($mysqli, 'utf8mb4');

  $query = "SELECT * FROM inscription WHERE num_cin = '$num_cin'";
  $res = mysqli_query($mysqli, $query);
  if (!$res) {
    mysqli_close($mysqli);
    die("<p>Erreur lors de la requête</p>");
  }
  if (mysqli_num_rows($res) == 0) {
    $query = "INSERT INTO inscription (num_cin, nom, prenom) 
              VALUES ('$num_cin', '$nom', '$prenom')";
    $res = mysqli_query($mysqli, $query);
    if ($res) {
      echo "<p>Ajout d'un nouveau client</p>";
    } else {
      mysqli_close($mysqli);
      die("<p>Echec de l'ajout du nouveau client</p>");
    }
  } else {
    echo "<p>Heureux de vous revoir de nouveau: $nom $prenom</p>";
  }

  $query = "SELECT * FROM voiture WHERE matricule_voit = '$matricule_voit'";
  $res = mysqli_query($mysqli, $query);
  if (!$res) {
    mysqli_close($mysqli);
    die("<p>Erreur lors de la requête</p>");
  }
  if (mysqli_num_rows($res) == 0) {
    mysqli_close($mysqli);
    die("<p>La voiture ayant le matricule $matricule_voit n'existe pas</p>");
  } else {
    $voiture = mysqli_fetch_array($res);
    if ($voiture['disponible'] == 'Non') {
      mysqli_close($mysqli);
      die("<p>La voiture ayant le matricule $matricule_voit n'est pas disponible</p>");
    } else {
      $query = "INSERT INTO location (num_cin, matricule_voit) 
                VALUES ('$num_cin', '$matricule_voit')";
      $res = mysqli_query($mysqli, $query);
      if (!$res) {
        mysqli_close($mysqli);
        die("<p>Impossible de poursuivre l'opération</p>");
      }
      $query = "UPDATE voiture 
                SET disponible = 'Non' 
                WHERE matricule_voit = '$matricule_voit'";
      $res = mysqli_query($mysqli, $query);
      if (!$res) {
        mysqli_close($mysqli);
        die("<p>Impossible de poursuivre l'opération</p>");
      }
      echo "<p>La voiture <b>$matricule_voit</b> a été louée à $nom $prenom avec succès</p>";
    }
  }
  mysqli_close($mysqli);
  ?>
</body>
</html>