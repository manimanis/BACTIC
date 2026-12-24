<?php
$conn = mysqli_connect("127.0.0.1", "root", "", "sujet01");
$sql = "SELECT b.idBij, description, AVG(finition) AS moyenne
        FROM bijou AS b, evaluation AS e
        WHERE b.idBij = e.idBij AND
            originalite = 'O'
        GROUP BY b.idBij";
$res = mysqli_query($conn, $sql);

echo "<table>
        <tr>
          <th>Identifiant</th>
          <th>Description</th>
          <th>Moyenne Finition</th>
        </tr>";
while ($row = mysqli_fetch_array($res)) {
    echo "<tr>";
    echo "<td>".$row["idBij"]."</td>";
    echo "<td>".$row["description"]."</td>";
    echo "<td>".$row["moyenne"]."</td>";
    echo "</tr>";
}
echo "</table>";