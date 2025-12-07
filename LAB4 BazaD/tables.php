<?php
include 'connection.php';

$vykonavci = $conn->query("SELECT scenichne_imya, telefon, email, honorar, prodyuser FROM Vykonavci");
$personal = $conn->query("SELECT pib, posada, data_najmu, stavka FROM Personal");
?>

<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Таблиці фестивалю</title>

<style>
    body {
        background: linear-gradient(180deg, #ffe5e5 0%, #ffffff 100%);
        font-family: 'Segoe UI', sans-serif;
        margin: 0;
        padding: 0;
    }

    .header {
        background-color: #b30000;
        color: white;
        padding: 20px;
        text-align: center;
        font-size: 26px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .navbar {
        background-color: #d32f2f;
        padding: 15px;
        text-align: right;
    }

    .navbar a {
        color: white;
        font-weight: bold;
        text-decoration: none;
        margin: 0 15px;
        font-size: 18px;
    }

    .navbar a:hover {
        text-decoration: underline;
    }

    h2 {
        text-align: center;
        margin-top: 30px;
        color: #990000;
        text-transform: uppercase;
    }

    table {
        width: 85%;
        margin: 20px auto;
        border-collapse: collapse;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    th {
        background-color: #d32f2f;
        color: white;
        padding: 12px;
        font-size: 16px;
        text-transform: uppercase;
    }

    td {
        text-align: center;
        padding: 10px;
        border-bottom: 1px solid #eee;
    }

    tr:nth-child(even) {
        background: #ffecec;
    }
</style>

</head>
<body>

<div class="header">Таблиці фестивалю</div>

<div class="navbar">
    <a href="index.php">🏠 Головна</a>
    <a href="add.php">➕ Додати</a>
    <a href="tables.php">📑 Про нас</a>
    <a href="organizers.php">Організатори</a>
          <a href="perfomers.php"> Виконавці</a>
    <a href="edit.php">✏️ Редагувати</a>
    <a href="delete.php">🗑 Видалити</a>
</div>

<h2>Виконавці фестивалю</h2>

<table>
<tr>
    <th>Сценічне ім'я</th>
    <th>Телефон</th>
    <th>Email</th>
    <th>Гонорар</th>
    <th>Продюсер</th>
</tr>

<?php
if ($vykonavci->num_rows > 0) {
    while ($row = $vykonavci->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['scenichne_imya'] . "</td>";
        echo "<td>" . $row['telefon'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['honorar'] . " грн</td>";
        echo "<td>" . $row['prodyuser'] . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>Немає даних</td></tr>";
}
?>
</table>


<h2>Організатори фестивалю</h2>

<table>
<tr>
    <th>ПІБ</th>
    <th>Посада</th>
    <th>Дата найму</th>
    <th>Ставка</th>
</tr>

<?php
if ($personal->num_rows > 0) {
    while ($row = $personal->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['pib'] . "</td>";
        echo "<td>" . $row['posada'] . "</td>";
        echo "<td>" . $row['data_najmu'] . "</td>";
        echo "<td>" . $row['stavka'] . " грн</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4'>Немає даних</td></tr>";
}
?>
</table>

</body>
</html>