<?php
include 'connection.php';
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Пошук виступів</title>
    <style>
        body { font-family: Arial; background-color: #f9f9f9; text-align: center; }
        .menu {
            text-align: center;
            background-color: #0078D7;
            padding: 10px 0;
        }
        .menu a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }
        .menu a:hover { text-decoration: underline; }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        th { background-color: #0078D7; color: white; }
    </style>
</head>
<body>

<div class="menu">
    <a href="index.php">🏠 Головна</a> |
    <a href="search.php">🔍 Пошук</a> |
    <a href="add.php">➕ Додати</a>
</div>

<h1>Пошук виступів за датою</h1>

<form method="GET">
    <input type="text" name="data_provedennya" placeholder="Введіть дату (2025-07-01)">
    <input type="submit" value="Шукати">
</form>

<?php
if (isset($_GET['data_provedennya'])) {
    $date = $_GET['data_provedennya'];
    $sql = "SELECT * FROM Vystupy WHERE data_provedennya = '$date'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table><tr><th>ID виступу</th><th>Дата</th><th>Час</th><th>Тривалість</th><th>ID сцени</th><th>ID виконавця</th></tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id_vystupu']}</td>
                    <td>{$row['data_provedennya']}</td>
                    <td>{$row['chas_pochatku']}</td>
                    <td>{$row['tryvalist']}</td>
                    <td>{$row['id_sceny']}</td>
                    <td>{$row['id_vykonavcya']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>❌ Нічого не знайдено.</p>";
    }
}
$conn->close();
?>

</body>
</html>