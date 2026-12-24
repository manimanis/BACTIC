<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ajout d'un patient</title>
</head>

<body>
  <h1>Ajout d'un patient</h1>
  <?php
  if (!isset($_POST["mat"]) || !isset($_POST["nom"]) || !isset($_POST["prenom"])) {
    echo "<p>Veuillez utiliser le formulaire d'ajout de patient</p>";
  } else {
    $mat = $_POST["mat"];
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];

    mysqli_report(MYSQLI_REPORT_OFF);
    $mysqli = mysqli_connect("127.0.0.1", "root", "", 'TIC2014_08h');
    mysqli_set_charset($mysqli, 'utf8mb4');

    $req = "SELECT * FROM patient WHERE mat = '$mat'";
    $res = mysqli_query($mysqli, $req);
    if (mysqli_num_rows($res) != 0) {
      echo "<p>Patient déjà inscrit</p>";
    } else {
      $req = "INSERT INTO patient (mat, nom, prenom) VALUES ('$mat', '$nom', '$prenom');";
      $res = mysqli_query($mysqli, $req);
      if ($res) {
        echo "<p>Le nouveau patient est inséré avec succès!</p>";
      } else {
        echo "<p>Echec de l'opération</p>";
      }
    }
    mysqli_close($mysqli);
  }
  ?>
</body>

</html>