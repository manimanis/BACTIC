<?php
// Protéger la page contre les accès directs
if (!isset($_POST['cin']) || !isset($_POST['nom']) || !isset($_POST['prenom']) || 
    !isset($_POST['tel']) || !isset($_POST['article']) || !isset($_POST['prix_propose'])) {
    die("Utiliser le formulaire pour accéder à cette page.");
}

// Récupération des données
$cin = $_POST['cin'];
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$tel = $_POST['tel'];
$article = $_POST['article'];
$prixpropose = $_POST['prix_propose'];

// connexion à la base de données
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect("127.0.0.1", "root", "", 'bd_tic_2017');
mysqli_set_charset($mysqli, 'utf8mb4');

// récupérer les informations sur l'article 
// sélectionné par l'utilisateur
$req = "SELECT * FROM article WHERE code = '$article'";
$r_art = mysqli_fetch_array(mysqli_query($mysqli, $req));
if (!$r_art) {
    mysqli_close($mysqli);
    die("<p>Article introuvable</p>");
}

// Prix Proposé < Prix de base
if ($prixpropose < $r_art['prixbase']) {
    echo "<p>Offre rejetée</p>";
    mysqli_close($mysqli);
    die();
}

// Vérifier si le client est déjà enregistré
$req = "SELECT * 
        FROM client 
        WHERE cin='$cin'";
$res = mysqli_query($mysqli, $req);

// Vérifier qu'il s'agisse d'un nouveau client
$nouv_client = (mysqli_num_rows($res) == 0);

// Il est certain qu'un nouveau client
// va déposer une nouvelle offre
$nouv_offre = $nouv_client;

if ($nouv_client) {
    // Insérer le nouveau client
    $req = "INSERT INTO client (cin, nom, prenom, tel) ".
           "VALUES ('$cin', '$nom', '$prenom', '$tel')";
    mysqli_query($mysqli, $req);
} else {
    // Vérifier si le client existant a déposé une offre
    // pour cet article
    $req = "SELECT * FROM offre WHERE cin = '$cin' AND code = '$article'";
    $res = mysqli_query($mysqli, $req);
    
    $nouv_offre = (mysqli_num_rows($res) == 0);
}


if ($nouv_offre) {
    // Insérer une nouvelle offre pour cet article
    // pour ce client
    $req = "INSERT INTO offre (cin, code, prixpropose) ".
           "VALUES ('$cin', '$article', '$prixpropose')";
    mysqli_query($mysqli, $req);
    
    if ($nouv_client) {
        // Première offre pour ce client
        echo "<p>Offre enregistrée pour ce nouveau client</p>";
    } else {
        echo "<p>Nouvelle offre enregistrée</p>";
    }
} else {
    // Mettre à jour l'offre du client
    $req = "UPDATE offre ".
            "SET prixpropose = '$prixpropose' ".
            "WHERE  cin = '$cin' AND code = '$article'";
    mysqli_query($mysqli, $req);
    echo "<p>Mise à jour faite avec succès</p>";
}
mysqli_close($mysqli);


