<?php
$conn = mysqli_connect("127.0.0.1", "root", "", "sujet01");

$idBij = $_POST["idBij"];
$desc = $_POST["desc"];
$prix= $_POST["prix"];
$poids = $_POST["poids"];

/* Non demandée */
$sql = "SELECT * 
        FROM bijou 
        WHERE idBij = '$idBij'";
$res = mysqli_query($conn, $sql);
if (mysqli_num_rows($res) != 0) {
    die("Existe déjà");
}

$sql = "INSERT INTO bijou
        VALUES ('$idBij', '$desc', $prix, $poids)";
$res = mysqli_query($conn, $sql);
if (!$res) {
    die("Erreur d'insertion");
}

for ($i = 1; $i <= 3; $i++) {
    if (isset($_POST["c" . $i])) {
        $cmp = $_POST["c" . $i];
        $sql = "INSERT INTO composition
                VALUES ('$idBij', '$cmp')";
        $res = mysqli_query($conn, $sql);
        if (!$res) {
            die("Erreur d'insertion");
        }
    }
}

echo "Ajout effectué avec succès";