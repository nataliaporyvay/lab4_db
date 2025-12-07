<?php
include 'connection.php';

function clean($value) {
    return trim(htmlspecialchars($value ?? ''));
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid = clean($_POST['pid'] ?? '');

    if ($pid === '' || !ctype_digit($pid)) {
        $message = "Некоректний номер виступу.";
    } else {
        $sql = "UPDATE Vystupy 
                SET aktualnist = 0 
                WHERE id_vystupu = ? 
                LIMIT 1";

        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $id = (int)$pid;
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    $message = "✅ Виступ № {$id} успішно позначено як неактивний.";
                } else {
                    $message = "ℹ️ Запис не знайдено або вже неактивний.";
                }
            } else {
                $message = "❌ Помилка при видаленні: " . $stmt->error;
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
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Видалення виступів</title>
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
    .btn-delete {
        display: inline-block;
        padding: 5px 10px;
        background: #f44336;
        color: white;
        border-radius: 5px;
        text-decoration: none;
        font-size: 13px;
        font-weight: bold;
        border: none;
        cursor: pointer;
    }
    .btn-delete:hover {
        background: #d32f2f;
    }
    form.inline-form {
        display: inline;
    }
</style>
</head>
<body>

<div class="header">🗑 Видалення виступів</div>

<div class="navbar">
    <a href="index.php">🏠 Головна</a>
    <a href="add.php">➕ Додати</a>
    <a href="tables.php">📑 Про нас</a>
    <a href="edit.php">✏️ Редагувати</a>
    <a href="delete.php">🗑 Видалити</a>
</div>

<div class="container">

    <?php if ($message): ?>
        <div class="message <?= strpos($message, '✅') !== false ? 'success' : 'error' ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <h2>Активні виступи</h2>

    <table>
        <tr>
            <th>№</th>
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
                ?>
                <tr>
                    <td><?= htmlspecialchars($row['id_vystupu']) ?></td>
                    <td><?= htmlspecialchars($row['data_provedennya']) ?></td>
                    <td><?= htmlspecialchars($row['chas_pochatku']) ?></td>
                    <td><?= htmlspecialchars($row['tryvalist']) ?></td>
                    <td><?= htmlspecialchars($row['scena']) ?></td>
                    <td><?= htmlspecialchars($row['vykonavec']) ?></td>

                    <td>
                        <form method="post" class="inline-form"
                              onsubmit="return confirmDelete(<?= (int)$row['id_vystupu'] ?>);">
                            <input type="hidden" name="pid" value="<?= (int)$row['id_vystupu'] ?>">
                            <button type="submit" class="btn-delete">Видалити</button>
                        </form>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='7'>Немає активних виступів</td></tr>";
        }
        ?>
    </table>

</div>

<script>
function confirmDelete(id) {
    return confirm("Видалити виступ № " + id + "?\nЗапис буде позначено як неактивний.");
}
</script>

</body>
</html>