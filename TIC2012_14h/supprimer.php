<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <title>Suppression de commentaires</title>
  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <?php
  mysqli_report(MYSQLI_REPORT_OFF);
  $mysqli = mysqli_connect("127.0.0.1", "root", "", 'tic2012_14h');

  // pour bien afficher les caractères accentués
  mysqli_set_charset($mysqli, 'utf8mb4');
  

  $pseudo = $_POST['pseudo'];
  $num_sujet = $_POST["num_sujet"];

  $res = mysqli_query($mysqli, "SELECT COUNT(*) FROM Membre WHERE pseudo = '$pseudo'");
  $row = mysqli_fetch_array($res);

  if ($row[0] == 0) {
    echo '<p class="error">Pseudo Incorrect.</p>';
    die();
  }

  $res = mysqli_query($mysqli, "SELECT COUNT(*)
                      FROM Commentaire 
                      WHERE pseudo = '$pseudo' 
                        AND numsujet = '$num_sujet'");
  $row = mysqli_fetch_array($res);

  if ($row[0] == 0) {
    echo '<p class="error">Vous n\'avez pas commenté le sujet sélectionné</p>';
    die();
  }

  mysqli_query($mysqli, "DELETE FROM commentaire
            WHERE pseudo = '$pseudo' 
              AND numsujet = '$num_sujet'");
  if (mysqli_affected_rows($mysqli) == -1) {
    echo '<p class="error">La suppression des données a échoué.</p>';
  } else {
    echo '<p class="success">Données suprimées avec succés.</p>';
  }
  ?>
</body>

</html>