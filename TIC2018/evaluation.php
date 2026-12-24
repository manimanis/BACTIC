<?php
if (!isset($_POST['h']) || !isset($_POST['acc']) || !isset($_POST['rest'])) {
    die("<p>Veuillez utiliser le formulaire d'évaluation!</p>");
}

mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect("127.0.0.1", "root", "", 'tic_2018');
mysqli_set_charset($mysqli, 'utf8mb4');

$h = $_POST['h'];
$acc = $_POST['acc'];
$rest = $_POST['rest'];
// Extra piscine couverte
$pc = (isset($_POST['pc'])) ? (int)($_POST['pc']) : 0;
// Extra Plage Privée
$pp = (isset($_POST['pp'])) ? (int)($_POST['pp']) : 0;
// Extra Couveture Wifi
$cw = (isset($_POST['cw'])) ? (int)($_POST['cw']) : 0;
// Note Extra
$ne = $pc + $pp + $cw; 
$date = date('Y-m-d');


$req = "SELECT * FROM evaluation WHERE IdHotel='$h' AND DateEval='$date'";
$res = mysqli_query($mysqli, $req);

if (mysqli_num_rows($res) != 0) {
    echo "<p>Cet hôtel est déjà évalué!</p>";
} else {
    $req = "INSERT INTO evaluation (DateEval, IdHotel, NoteAccueil, NoteRest, NoteExtra)
            VALUES ('$date', '$h', '$acc', '$rest', '$ne')";
    $res = mysqli_query($mysqli, $req);
    if ($res) {
        echo "<p>Evaluation enregistrée avec succès!</p>";
    }
}

$req = "SELECT NomHotel, AVG(NoteAccueil) AS n1, AVG(NoteRest) AS n2, AVG(NoteExtra) AS n3
        FROM evaluation AS e, hotel AS h 
        WHERE e.IdHotel = h.IdHotel
        GROUP BY e.IdHotel, NomHotel";
$res = mysqli_query($mysqli, $req);
?>
<table border="1" cellspacing="0">
    <tr>
        <th>N°</th>
        <th>Hôtel</th>
        <th>Accueil</th>
        <th>Restauration</th>
        <th>Extra</th>
    </tr>
<?php
$i = 1;
while ($lig = mysqli_fetch_array($res)) {
?>
    <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $lig['NomHotel']; ?></td>
        <td><?php echo $lig['n1']; ?></td>
        <td><?php echo $lig['n2']; ?></td>
        <td><?php echo $lig['n3']; ?></td>
    </tr>
<?php 
    $i++;
}
mysqli_close($mysqli);
?>
</table>