<?php
require_once 'connection.php';

$counterFile = __DIR__ . '/counter_main.txt';
$visits = file_exists($counterFile) ? (int)file_get_contents($counterFile) : 0;
$visits++;
file_put_contents($counterFile, (string)$visits);

$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$filterError = '';

$baseSql = "
    SELECT 
        id_vystupu,
        data_provedennya,
        chas_pochatku,
        tryvalist,
        scena AS nazva_sceny,
        vykonavec,
        foto
    FROM v_festival_vystupy
    WHERE aktualnist = 1
";

if ($search !== '') {

    if (mb_strlen($search) < 1) {
        $filterError = 'Введіть хоча б 1 символ.';
        $result = $conn->query($baseSql . " ORDER BY data_provedennya, chas_pochatku");

    } else {
        $sql = $baseSql . "
            AND (
                vykonavec LIKE ?
                OR scena LIKE ?
                OR data_provedennya LIKE ?
            )
            ORDER BY data_provedennya, chas_pochatku
        ";
        $stmt = $conn->prepare($sql);
        $pattern = '%' . $search . '%';
        $stmt->bind_param("sss", $pattern, $pattern, $pattern);
        $stmt->execute();
        $result = $stmt->get_result();
    }

} else {
    $result = $conn->query($baseSql . " ORDER BY data_provedennya, chas_pochatku");
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Festival Live 2025</title>

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    margin: 0;
    background: linear-gradient(180deg, #ffe5e5 0%, #ffffff 100%);
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #b30000;
    padding: 18px 40px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.25);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.festival-title {
    color: white;
    font-size: 28px;
    font-weight: 700;
    letter-spacing: 1px;
    display: flex;
    flex-direction: column;
}

.festival-title span:first-child {
    display: flex;
    align-items: center;
    gap: 10px;
}

.festival-sub {
    color: #ffe6e6;
    font-size: 14px;
    margin-top: 3px;
}

.counter {
    color: #ffe0e0;
    font-size: 13px;
    margin-top: 3px;
}

.menu {
    display: flex;
    align-items: center;
    gap: 25px;
}

.menu a {
    color: white;
    text-decoration: none;
    font-size: 17px;
    font-weight: 500;
}

.menu a:hover {
    text-decoration: underline;
}

.search-wrapper {
    width: 90%;
    max-width: 700px;
    margin: 25px auto;
    text-align: center;
}

.search-form {
    display: flex;
    gap: 10px;
    justify-content: center;
}

.search-form input {
    flex: 1;
    padding: 9px 14px;
    border: 1px solid #ff9999;
    border-radius: 20px;
    outline: none;
}

.search-form button {
    padding: 9px 18px;
    border-radius: 20px;
    border: none;
    background: #ff4d4d;
    color: white;
    font-weight: bold;
    cursor: pointer;
}

.search-form button:hover { background: #e60000; }

.error-msg { 
    color: #b30000; 
    margin-top: 8px;
    min-height: 18px;
}

table {
    width: 90%;
    margin: 0 auto 40px;
    border-collapse: collapse;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ffe0e0;
}

th {
    background: #ff4d4d;
    color: white;
    text-transform: uppercase;
}

tr:nth-child(even) {
    background: #fff4f4;
}

td img {
    width: 140px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
    transition: 0.3s;
}

td img:hover {
    transform: scale(1.1);
}

h1 {
    text-align: center;
    color: #1e3a8a;
    margin-top: 15px;
    text-shadow: 1px 1px 2px #cbd5e1;
}

footer {
    text-align: center;
    padding: 20px;
    color: #777;
}
</style>

<script>
function validateSearch() {
    const q = document.getElementById('q').value.trim();
    if (q.length < 1) {
        alert("Введіть хоча б 1 символ для пошуку.");
        return false;
    }
    return true;
}
</script>

</head>
<body>

<div class="header">

    <div class="festival-title">
        <span>🎵 FESTIVAL LIVE 2025</span>
        <span class="festival-sub">Lviv Music Fest — виступи, сцени, виконавці</span>
        <span class="counter">Відвідувань: <?php echo $visits; ?></span>
    </div>

    <div class="menu">
        <a href="index.php">🏠 Головна</a>
        <a href="add.php">➕ Додати</a>
        <a href="tables.php">📋 Про нас</a>
         <a href="organizers.php">Організатори</a>
          <a href="performers.php">Виконавці</a>
        <a href="edit.php">✏️ Редагувати</a>
        <a href="delete.php">🗑 Видалити</a>
    </div>

</div>

<h1>Список виступів фестивалю</h1>

<div class="search-wrapper">
    <form class="search-form" method="get" onsubmit="return validateSearch();">
        <input type="text" id="q" name="q" placeholder="Пошук за виконавцем, сценою або датою"
               value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">🔍 Пошук</button>
    </form>

    <div class="error-msg"><?php echo htmlspecialchars($filterError); ?></div>
</div>

<table>
    <tr>
        <th>№ виступу</th>
        <th>Дата</th>
        <th>Час</th>
        <th>Тривалість</th>
        <th>Сцена</th>
        <th>Виконавець</th>
        <th>Фото</th>
    </tr>

<?php
$n = 1;
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$n++."</td>";
        echo "<td>".htmlspecialchars($row['data_provedennya'])."</td>";
        echo "<td>".htmlspecialchars($row['chas_pochatku'])."</td>";
        echo "<td>".htmlspecialchars($row['tryvalist'])."</td>";
        echo "<td>".htmlspecialchars($row['nazva_sceny'])."</td>";
        echo "<td>".htmlspecialchars($row['vykonavec'])."</td>";

        $foto = htmlspecialchars($row['foto']);
        echo "<td>";
        if ($foto) {
            echo "<img src=\"$foto\" alt=\"Фото виступу\">";
        } else {
            echo "—";
        }
        echo "</td>";

        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='7'>Немає даних для відображення</td></tr>";
}
?>
</table>

<footer>
    © Лабораторна робота №4 — Бази даних, ЛПНУ, 2025
</footer>

</body>
</html>