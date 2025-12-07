<?php
require_once 'connection.php';

function clean($v) {
    return trim(htmlspecialchars($v ?? ''));
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {

    $id     = clean($_POST['id']);
    $pib    = clean($_POST['pib']);
    $posada = clean($_POST['posada']);
    $date   = clean($_POST['data_najmu']);
    $rate   = clean($_POST['stavka']);

    if ($id === '' || !ctype_digit($id)) {
        $message = "❌ Некоректний ID.";
    } elseif ($pib === '' || $posada === '' || $date === '' || $rate === '') {
        $message = "❌ Усі поля обов’язкові.";
    } else {
        $stmt = $conn->prepare("
            UPDATE Personal 
            SET pib = ?, posada = ?, data_najmu = ?, stavka = ?
            WHERE id_pracivnyka = ?
        ");
        $stmt->bind_param("sssdi", $pib, $posada, $date, $rate, $id);

        if ($stmt->execute()) {
            $message = "✅ Організатора успішно оновлено!";
        } else {
            $message = "❌ Помилка оновлення: " . $stmt->error;
        }
        $stmt->close();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {

    $id = clean($_POST['id']);

    if ($id === '' || !ctype_digit($id)) {
        $message = "❌ Некоректний ID.";
    } else {
        $stmt = $conn->prepare("DELETE FROM Personal WHERE id_pracivnyka = ? LIMIT 1");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $message = "🗑 Організатора успішно видалено!";
        } else {
            $message = "❌ Помилка видалення: " . $stmt->error;
        }
        $stmt->close();
    }
}

$list = $conn->query("SELECT * FROM Personal ORDER BY id_pracivnyka");

$edit = null;
if (isset($_GET['edit']) && ctype_digit($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = $conn->query("SELECT * FROM Personal WHERE id_pracivnyka = $id");
    if ($res && $res->num_rows === 1) {
        $edit = $res->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Організатори фестивалю</title>

<style>
body{
    background:#ffeaea;
    font-family:'Segoe UI';
    margin:0;
}
.header{
    background:#b30000;
    padding:20px;
    text-align:center;
    color:white;
    font-size:28px;
    font-weight:bold;
}
.navbar{
    background:#d32f2f;
    padding:15px;
    text-align:center;
}
.navbar a{
    color:white;
    font-weight:bold;
    margin:0 20px;
    text-decoration:none;
    font-size:18px;
}
table{
    width:90%;
    margin:30px auto;
    border-collapse:collapse;
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
}
th{
    background:#d32f2f;
    color:white;
    padding:12px;
}
td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #f0c0c0;
}
tr:nth-child(even){ background:#fff2f2; }
.btn{
    padding:5px 12px;
    border-radius:6px;
    cursor:pointer;
    border:none;
    color:white;
    font-weight:bold;
}
.edit-btn{ background:#ff9800; }
.delete-btn{ background:#e53935; }
.form-box{
    width:420px;
    margin:20px auto;
    padding:20px;
    background:white;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
    border-radius:12px;
}
input{
    width:100%;
    padding:8px;
    margin-bottom:10px;
    border:1px solid #ccc;
    border-radius:6px;
}
.save-btn{
    background:#b30000;
    color:white;
    border:none;
    padding:10px 15px;
    border-radius:6px;
    cursor:pointer;
}
.message{
    text-align:center;
    font-weight:bold;
    margin-top:10px;
    color:#900;
}
</style>
</head>
<body>

<div class="header">Організатори фестивалю</div>

<div class="navbar">
    <a href="index.php">🏠 Головна</a>
    <a href="add.php">➕ Додати виступ</a>
    <a href="performers.php">🎤 Виконавці</a>
    <a href="organizers.php">👥 Організатори</a>
    <a href="tables.php">📑 Таблиці</a>
</div>

<?php if($message): ?>
    <div class="message"><?= $message ?></div>
<?php endif; ?>

<table>
<tr>
    <th>ID</th>
    <th>ПІБ</th>
    <th>Посада</th>
    <th>Дата найму</th>
    <th>Ставка</th>
    <th>Дії</th>
</tr>

<?php while($r = $list->fetch_assoc()): ?>
<tr>
    <td><?= $r['id_pracivnyka'] ?></td>
    <td><?= htmlspecialchars($r['pib']) ?></td>
    <td><?= htmlspecialchars($r['posada']) ?></td>
    <td><?= htmlspecialchars($r['data_najmu']) ?></td>
    <td><?= htmlspecialchars($r['stavka']) ?></td>
    <td>
        <a class="btn edit-btn" href="?edit=<?= $r['id_pracivnyka'] ?>">Редагувати</a>

        <form method="post" style="display:inline">
            <input type="hidden" name="id" value="<?= $r['id_pracivnyka'] ?>">
            <button class="btn delete-btn" name="delete"
                onclick="return confirm('Видалити організатора?')">
                Видалити
            </button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</table>

<?php if($edit): ?>
<div class="form-box">
    <h3>Редагування організатора</h3>

    <form method="post">
        <input type="hidden" name="id" value="<?= $edit['id_pracivnyka'] ?>">

        <label>ПІБ:</label>
        <input name="pib" value="<?= $edit['pib'] ?>">

        <label>Посада:</label>
        <input name="posada" value="<?= $edit['posada'] ?>">

        <label>Дата найму:</label>
        <input type="date" name="data_najmu" value="<?= $edit['data_najmu'] ?>">

        <label>Ставка:</label>
        <input name="stavka" value="<?= $edit['stavka'] ?>">

        <button name="update" class="save-btn">Зберегти</button>
    </form>
</div>
<?php endif; ?>

</body>
</html>