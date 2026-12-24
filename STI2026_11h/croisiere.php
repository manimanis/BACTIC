<?php
require 'connexion.php';

$conn = mysqli_connect($serveur, $utilisateur, $motdepasse, $nombase);

$dest = $_POST["dest"];
$DD = $_POST["DD"];
$DF = $_POST["DF"];

$sql = "SELECT * 
        FROM croisiere c, navire n
        WHERE idDes = '$dest' AND 
            c.idNav = n.idNav AND
            dateDepart BETWEEN '$DD' AND '$DF'
        ORDER BY dateDepart";
$res = mysqli_query($conn, $sql);
if (mysqli_num_rows($res) == 0) {
    die("Aucune croisière programmée pour cette péroide");
}

echo "<table>
        <tr>
            <th>Croisière</th>
            <th>Navire</th>
            <th>Départ</th>";
if (isset($_infos['duree'])) echo "<th>Durée</th>";
if (isset($_infos['prix'])) echo "<th>Prix</th>";
if (isset($_infos['cap'])) echo "<th>Capacité</th>";
echo "  </tr>";

while ($cr = mysqli_fetch_array($res)) {
    echo "<tr>";
    echo "<td>$cr[libCro]</td>";
    echo "<td>$cr[nomNav]</td>";
    echo "<td>$cr[dateDep]</td>";
    if (isset($_infos['duree'])) echo "<td>$cr[duree]</td>";
    if (isset($_infos['prix'])) echo "<td>$cr[prix]</td>";
    if (isset($_infos['cap'])) echo "<td>$cr[capacite]</td>";
    echo "</tr>";
}
echo "</table>";