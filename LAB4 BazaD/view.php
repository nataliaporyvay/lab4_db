<?php
include("connection.php");

$result = mysqli_query($conn, "SELECT * FROM Vystupy");

echo "<h2>Таблиця виступів</h2>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Виконавець</th><th>Сцена</th><th>Дата</th><th>Час</th><th>Актуальність</th></tr>";

while($row = mysqli_fetch_assoc($result)){
  echo "<tr>
          <td>{$row['id_vystupu']}</td>
          <td>{$row['id_vykonavcya']}</td>
          <td>{$row['id_sceny']}</td>
          <td>{$row['data_provedennya']}</td>
          <td>{$row['chas_pochatku']}</td>
          <td>{$row['aktualnist']}</td>
        </tr>";
}
echo "</table>";
?>