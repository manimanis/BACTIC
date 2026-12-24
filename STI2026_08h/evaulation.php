<?php
$conn = mysqli_connect("127.0.0.1", "root", "", "sujet01");

$idBij = $_POST["idBij"];
$idExp = $_POST["idExp"];
$finition = $_POST["finition"];
$or = $_POST["or"];
$com = $_POST["commentaire"];

$sql = "SELECT * 
        FROM bijou 
        WHERE idBij = '$idBij'";
$res = mysqli_query($conn, $sql);
if (mysqli_num_rows($res) == 0) {
    die("Existe déjà");
}

$sql = "SELECT * 
        FROM evaluation 
        WHERE idBij = '$idBij' AND idExp = '$idExp'";
$res = mysqli_query($conn, $sql);
if (mysqli_num_rows($res) != 0) {
    die("Bijou déjà évalué");
}

$sql = "INSERT INTO evaluation
        VALUES ('$idExp', '$idBij', $finition, '$or', '$com', NOW())";
$res = mysqli_query($conn, $sql);
if (!$res) {
    die("Erreur d'insertion".mysqli_error($conn));
}


echo "Evaluation enregistrée avec succès";

