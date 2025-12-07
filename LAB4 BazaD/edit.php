<?php
include 'connection.php';

function clean($value) {
    return trim(htmlspecialchars($value ?? ''));
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid           = clean($_POST['pid'] ?? '');
    $date          = clean($_POST['data_provedennya'] ?? '');
    $time          = clean($_POST['chas_pochatku'] ?? '');
    $duration      = clean($_POST['tryvalist'] ?? '');
    $scene_id      = clean($_POST['id_sceny'] ?? '');
    $artist_id     = clean($_POST['id_vykonavcya'] ?? '');

    if ($pid === '' || !ctype_digit($pid)) {
        $message = "Некоректний номер виступу.";
    } elseif ($date === '' || $time === '' || $duration === '' || $scene_id === '' || $artist_id === '') {
        $message = "Усі поля обов’язкові для заповнення.";
    } else {

        $sql = "UPDATE Vystupy 
                SET data_provedennya = ?, 
                    chas_pochatku   = ?, 
                    tryvalist       = ?, 
                    id_sceny        = ?, 
                    id_vykonavcya   = ?
                WHERE id_vystupu   = ?";

        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param(
                "sssiii",
                $date,
                $time,
                $duration,
                $scene_id,
                $artist_id,
                $pid
            );
            if ($stmt->execute()) {
                $message = "✅ Дані виступу успішно оновлено.";
            } else {
                $message = "❌ Помилка при оновленні: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "❌ Помилка підготовки запиту: " . $conn->error;
        }
    }
}

$performances = $conn->query("
    SELECT id_vystupu,
           data_provedennya,
           chas_pochatku,
           tryvalist,
           scena,
           vykonavec
    FROM v_festival_vystupy
    WHERE aktualnist = 1
    ORDER BY id_vystupu
");

$edit_row = null;
$scenes   = [];
$artists  = [];

if (isset($_GET['pid']) && ctype_digit($_GET['pid'])) {
    $pid = (int)$_GET['pid'];

    $stmt = $conn->prepare("SELECT * FROM Vystupy WHERE id_vystupu = ?");
    $stmt->bind_param("i", $pid);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows === 1) {
        $edit_row = $result->fetch_assoc();
    }
    $stmt->close();

    $resScenes = $conn->query("SELECT id_sceny, typ_sceny FROM Sceny");
    while ($row = $resScenes->fetch_assoc()) {
        $scenes[] = $row;
    }

    $resArtists = $conn->query("SELECT id_vykonavcya, scenichne_imya FROM Vykonavci");
    while ($row = $resArtists->fetch_assoc()) {
        $artists[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Редагування виступів</title>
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
    .container {
        width: 90%;
        max-width: 1100px;
        margin: 20px auto 40px;
    }
    h2 {
        color: #990000;
        text-transform: uppercase;
        margin-top: 30px;
        margin-bottom: 15px;
        text-align: center;
    }
    .message {
        text-align: center;
        font-weight: bold;
        margin-top: 10px;
        color: #333;
    }
    .message.error { color: #b00020; }
    .message.success { color: #006600; }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    th {
        background-color: #d32f2f;
        color: white;
        padding: 10px;
        font-size: 14px;
        text-transform: uppercase;
    }
    td {
        text-align: center;
        padding: 8px;
        border-bottom: 1px solid #eee;
        font-size: 14px;
    }
    tr:nth-child(even) {
        background: #ffecec;
    }
    .btn-edit {
        display: inline-block;
        padding: 5px 10px;
        background: #ff9800;
        color: white;
        border-radius: 5px;
        text-decoration: none;
        font-size: 13px;
        font-weight: bold;
    }
    .btn-edit:hover {
        background: #ef6c00;
    }

    form.edit-form {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        margin-top: 10px;
    }
    .form-row {
        margin-bottom: 12px;
    }
    label {
        display: block;
        font-weight: bold;
        margin-bottom: 4px;
        color: #990000;
    }
    input[type="date"],
    input[type="time"],
    input[type="text"],
    select {
        width: 100%;
        padding: 7px;
        border-radius: 5px;
        border: 1px solid #ccc;
        font-size: 14px;
    }
    .btn-submit {
        background: #d32f2f;
        color: white;
        padding: 8px 18px;
        border: none;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 10px;
    }
    .btn-submit:hover {
        background: #b71c1c;
    }
</style>
</head>
<body>

<div class="header">✏️ Редагування виступів</div>

<div class="navbar">
    <a href="index.php">🏠 Головна</a>
    <a href="add.php">➕ Додати</a>
    <a href="tables.php">📑 Про нас</a>
    <a href="organizers.php">Організатори</a>
          <a href="perfomers.php"> Виконавці</a>
    <a href="edit.php">✏️ Редагувати</a>
    <a href="delete.php">🗑 Видалити</a>
</div>

<div class="container">

    <?php if ($message): ?>
        <div class="message <?= strpos($message, '✅') !== false ? 'success' : 'error' ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <h2>Список виступів</h2>

    <table>
        <tr>
            <th>№ виступу</th>
            <th>Дата</th>
            <th>Час</th>
            <th>Тривалість</th>
            <th>Сцена</th>
            <th>Виконавець</th>
            <th>Дія</th>
        </tr>
        <?php
        if ($performances && $performances->num_rows > 0) {
            while ($row = $performances->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['id_vystupu']) . "</td>";
                echo "<td>" . htmlspecialchars($row['data_provedennya']) . "</td>";
                echo "<td>" . htmlspecialchars($row['chas_pochatku']) . "</td>";
                echo "<td>" . htmlspecialchars($row['tryvalist']) . "</td>";
                echo "<td>" . htmlspecialchars($row['scena']) . "</td>";
                echo "<td>" . htmlspecialchars($row['vykonavec']) . "</td>";
                echo "<td><a class='btn-edit' href='edit.php?pid=" . (int)$row['id_vystupu'] . "'>Редагувати</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>Немає виступів</td></tr>";
        }
        ?>
    </table>

    <?php if ($edit_row): ?>
        <h2>Редагування виступу № <?= htmlspecialchars($edit_row['id_vystupu']) ?></h2>

        <form method="post" class="edit-form" onsubmit="return validateEditForm();">
            <input type="hidden" name="pid" value="<?= (int)$edit_row['id_vystupu'] ?>">

            <div class="form-row">
                <label for="data_provedennya">Дата проведення</label>
                <input type="date" id="data_provedennya" name="data_provedennya"
                       value="<?= htmlspecialchars($edit_row['data_provedennya']) ?>" required>
            </div>

            <div class="form-row">
                <label for="chas_pochatku">Час початку</label>
                <input type="time" id="chas_pochatku" name="chas_pochatku"
                       value="<?= htmlspecialchars($edit_row['chas_pochatku']) ?>" required>
            </div>

            <div class="form-row">
                <label for="tryvalist">Тривалість (формат 01:30:00)</label>
                <input type="text" id="tryvalist" name="tryvalist"
                       value="<?= htmlspecialchars($edit_row['tryvalist']) ?>" required>
            </div>

            <div class="form-row">
                <label for="id_sceny">Сцена</label>
                <select id="id_sceny" name="id_sceny" required>
                    <option value="">Оберіть сцену</option>
                    <?php foreach ($scenes as $s): ?>
                        <option value="<?= (int)$s['id_sceny'] ?>"
                                <?= $s['id_sceny'] == $edit_row['id_sceny'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s['typ_sceny']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row">
                <label for="id_vykonavcya">Виконавець</label>
                <select id="id_vykonavcya" name="id_vykonavcya" required>
                    <option value="">Оберіть виконавця</option>
                    <?php foreach ($artists as $a): ?>
                        <option value="<?= (int)$a['id_vykonavcya'] ?>"
                                <?= $a['id_vykonavcya'] == $edit_row['id_vykonavcya'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($a['scenichne_imya']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn-submit">Зберегти зміни</button>
        </form>
    <?php endif; ?>

</div>

<script>
function validateEditForm() {
    const duration = document.getElementById('tryvalist').value.trim();
    if (!duration.match(/^\d{2}:\d{2}:\d{2}$/)) {
        alert('Тривалість повинна бути у форматі 01:30:00');
        return false;
    }
    return true;
}
</script>

</body>
</html>