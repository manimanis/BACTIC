<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Afficher exercice</title>
  <link rel="stylesheet" href="css.css">
</head>
<body>
  <?php
  if (!isset($_POST['ex'])) {
    die("<p>Utiliser le formulaire pour accéder à cette page</p>");
  }

  $ex = $_POST['ex'];

  mysqli_report(MYSQLI_REPORT_OFF);
  $mysqli = mysqli_connect('127.0.0.1', 'root', '', 'tic2008_14h');
  if (!$mysqli) {
    die("<p>Impossible de se connecter à la base de données</p>");
  }
  mysqli_set_charset($mysqli, 'utf8mb4');

  $query = "SELECT * FROM exercices WHERE num = '$ex'";
  $res = mysqli_query($mysqli, $query);
  if (!$res) {
    mysqli_close($mysqli);
    die("<p>Erreur lors de la requête</p>");
  }
  if (mysqli_num_rows($res) == 0) {
    ?>
    <p>Exercice introuvable <b><?php echo $ex; ?></b></p>
    <?php
  } else {
    $exercice = mysqli_fetch_array($res);
    ?>
    <h3>Enoncé</h3>
    <div><?php echo $exercice['enonce']; ?></div>
    <h3>Solution</h3>
    <div><pre><code><?php echo $exercice['solution']; ?></code></pre></div>
    <?php
  }
  mysqli_close($mysqli);
  ?>
</body>
</html>