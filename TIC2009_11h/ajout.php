<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription</title>
  <link rel="stylesheet" href="css.css">
</head>

<body>
  <h1>Inscription</h1>
  <?php
  if (!isset($_POST['nom_prenom']) || !isset($_POST['age']) || !isset($_POST['diplome']) || !isset($_POST['specialite']) || !isset($_POST['tel'])) {
    die("<p>Utiliser le formulaire pour accéder à cette page</p>");
  }

  $nom_prenom = $_POST['nom_prenom'];
  $age = (int)($_POST['age']);
  $diplome = $_POST['diplome'];
  $specialite = $_POST['specialite'];
  $tel = $_POST['tel'];

  mysqli_report(MYSQLI_REPORT_OFF);
  $mysqli = mysqli_connect('127.0.0.1', 'root', '', 'tic2009_11h');
  if (!$mysqli) {
    die("<p>Impossible de se connecter à la base de données</p>");
  }
  mysqli_set_charset($mysqli, 'utf8mb4');

  $query = "SELECT * FROM employe WHERE nom_prenom='$nom_prenom' OR tel = '$tel';";
  $res = mysqli_query($mysqli, $query);
  if (!$res) {
    mysqli_close($mysqli);
    die("<p>Erreur lors de la requête</p>");
  }
  if (mysqli_num_rows($res) > 0) {
    $employe = mysqli_fetch_array($res);
    if ($employe['nom_prenom'] == $nom_prenom) {
      echo "<p>Une personne s'est déjà inscrite utilisant le même nom et prénom</p>";
    }
    if ($employe['tel'] == $tel) {
      echo "<p>Une personne s'est déjà inscrite utilisant le même numéro de téléphone</p>";
    }
  } else {
    $query = "INSERT INTO employe (nom_prenom, age, diplome, specialite, tel)
            VALUES ('$nom_prenom', '$age', '$diplome', '$specialite', '$tel')";
    $res = mysqli_query($mysqli, $query);
    if ($res) {
      echo "<p>Vous êtes inscrit.</p>";
    } else {
      echo "<p>Echec de l'inscription.</p>";
    }
  }
  mysqli_close($mysqli);
  ?>
</body>

</html>