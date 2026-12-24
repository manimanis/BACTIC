<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ajout d'une consultation</title>
</head>

<body>
  <h1>Ajout d'une consultation</h1>
  <?php
  if (!isset($_POST["mat"]) || !isset($_POST["detailcons"]) || !isset($_POST["nbjours"])) {
    echo "<p>Veuillez utiliser le formulaire d'ajout de consultation</p>";
  } else {
    $mat = $_POST["mat"];
    $detailcons = $_POST["detailcons"];
    $nbjours = (int)($_POST["nbjours"]);
    $maintenant = time();
    $datecons = date("Y-m-d", $maintenant);
    if ($nbjours > 0) {
      $daterdv = "'" . date("Y-m-d", $maintenant + 86400 * $nbjours) . "'";
    } else {
      $daterdv = "NULL";
    }

    mysqli_report(MYSQLI_REPORT_OFF);
    $mysqli = mysqli_connect("127.0.0.1", "root", "", 'TIC2014_08h');
    mysqli_set_charset($mysqli, 'utf8mb4');

    $req = "SELECT * FROM patient WHERE mat = '$mat'";
    $res = mysqli_query($mysqli, $req);
    if (mysqli_num_rows($res) == 0) {
      echo "<p>Matricule inexistante</p>";
    } else {
      $req = "INSERT INTO consultation (mat, datecons, daterdv, detailcons) 
              VALUES ('$mat', '$datecons', $daterdv, '$detailcons');";
      $res = mysqli_query($mysqli, $req);
      if ($res) {
        echo "<p>La nouvelle consultation est insérée avec succès!</p>";
      } else {
        echo "<p>Echec de l'opération</p>";
      }
    }
    mysqli_close($mysqli);
  }
  ?>
</body>

</html>