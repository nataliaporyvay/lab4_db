<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'connection.php';

$scenes = [];
$res = $conn->query("SELECT id_sceny, typ_sceny FROM Sceny ORDER BY typ_sceny");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $scenes[] = $row;
    }
    $res->free();
}

$artists = [];
$res2 = $conn->query("SELECT id_vykonavcya, scenichne_imya FROM Vykonavci ORDER BY scenichne_imya");
if ($res2) {
    while ($row = $res2->fetch_assoc()) {
        $artists[] = $row;
    }
    $res2->free();
}

$successMsg = '';
$errorMsg   = '';

$date = '';
$time = '';
$duration = '';
$sceneId = '';
$artistId = '';
$foto = '';

if (isset($_GET['success']) && $_GET['success'] == '1') {
    $successMsg = '✅ Виступ успішно додано!';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $date     = trim($_POST['date'] ?? '');
    $time     = trim($_POST['time'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $sceneId  = $_POST['scene'] ?? '';
    $artistId = $_POST['artist'] ?? '';
    $foto     = trim($_POST['foto'] ?? '');

    // Перевірка ID (захист від IDOR)
    if (!ctype_digit($sceneId) || !ctype_digit($artistId)) {
        $errorMsg = 'Некоректні ID сцени або виконавця.';

    } elseif ($date === '' || $time === '' || $duration === '' || $sceneId === '' || $artistId === '') {
        $errorMsg = 'Заповніть усі обов’язкові поля.';

    } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        $errorMsg = 'Невірний формат дати. Використовуйте РРРР-ММ-ДД.';

    } elseif (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $time) ||
              !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $duration)) {
        $errorMsg = 'Невірний формат часу або тривалості.';

    } else {

        $stmt = $conn->prepare("
            INSERT INTO Vystupy
                (data_provedennya, chas_pochatku, tryvalist, id_sceny, id_vykonavcya, foto, aktualnist)
            VALUES
                (?, ?, ?, ?, ?, ?, 1)
        ");

        if ($stmt) {
            $stmt->bind_param("sssiss", $date, $time, $duration, $sceneId, $artistId, $foto);

            if ($stmt->execute()) {
                header("Location: add.php?success=1");
                exit;
            } else {
                $errorMsg = 'Помилка при збереженні: ' . htmlspecialchars($stmt->error);
            }

            $stmt->close();
        } else {
            $errorMsg = 'Помилка підготовки запиту: ' . htmlspecialchars($conn->error);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Додати виступ — Festival Live 2025</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: 'Segoe UI', Arial, sans-serif;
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
    font-size: 24px;
    font-weight: 700;
    letter-spacing: 1px;
    display: flex;
    flex-direction: column;
}

.festival-title span:first-child {
    display: flex;
    align-items: center;
    gap: 8px;
}

.festival-sub {
    color: #ffe6e6;
    font-size: 13px;
    margin-top: 3px;
}

.menu {
    display: flex;
    gap: 25px;
    align-items: center;
}

.menu a {
    color: white;
    text-decoration: none;
    font-size: 16px;
    font-weight: 500;
}

.menu a:hover { text-decoration: underline; }

h1 {
    text-align: center;
    color: #1e3a8a;
    margin-top: 25px;
    text-shadow: 1px 1px 2px #cbd5e1;
}

.form-container {
    width: 90%;
    max-width: 700px;
    margin: 20px auto 40px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    padding: 25px 30px 30px;
}

.form-row {
    margin-bottom: 15px;
    display: flex;
    flex-direction: column;
}

label {
    font-weight: 600;
    margin-bottom: 6px;
}

input, select {
    padding: 8px 12px;
    border: 1px solid #ff9999;
    border-radius: 6px;
    font-size: 14px;
}

input:focus, select:focus {
    border-color: #ff4d4d;
    box-shadow: 0 0 0 2px rgba(255, 77, 77, 0.25);
}

.help-text {
    font-size: 12px;
    color: #777;
}

.btn-submit {
    margin-top: 10px;
    background: #ff4d4d;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
}

.btn-submit:hover { background: #e60000; }

.message { margin-bottom: 12px; font-weight: 600; }
.message.success { color: #008000; }
.message.error   { color: #b30000; }

footer {
    text-align: center;
    padding: 20px;
    color: #777;
}
</style>

<script>
function validateAddForm() {
    const date = document.getElementById('date').value.trim();
    const time = document.getElementById('time').value.trim();
    const dur  = document.getElementById('duration').value.trim();
    const sc   = document.getElementById('scene').value;
    const ar   = document.getElementById('artist').value;

    if (!date || !time || !dur || !sc || !ar) {
        alert("Заповніть усі обов’язкові поля!");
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
        <span class="festival-sub">Додавання нового виступу</span>
    </div>

    <div class="menu">
        <a href="index.php">🏠 Головна</a>
        <a href="add.php">➕ Додати</a>
        <a href="tables.php">📋 Про нас</a>
        <a href="edit.php">✏️ Редагувати</a>
        <a href="delete.php">🗑 Видалити</a>
    </div>
</div>

<h1>Додати новий виступ</h1>

<div class="form-container">

    <?php if ($successMsg): ?>
        <div class="message success"><?php echo $successMsg; ?></div>
    <?php endif; ?>

    <?php if ($errorMsg): ?>
        <div class="message error"><?php echo $errorMsg; ?></div>
    <?php endif; ?>

    <form method="post" onsubmit="return validateAddForm();">

        <div class="form-row">
            <label for="date">Дата проведення *</label>
            <input type="date" id="date" name="date"
                   value="<?php echo htmlspecialchars($date); ?>"
                   required>
        </div>

        <div class="form-row">
            <label for="time">Час початку *</label>
            <input type="time" id="time" name="time"
                   value="<?php echo htmlspecialchars($time); ?>"
                   required>
        </div>

        <div class="form-row">
            <label for="duration">Тривалість *</label>
            <input type="time" id="duration" name="duration"
                   value="<?php echo htmlspecialchars($duration); ?>"
                   required>
            <div class="help-text">Наприклад: 01:30</div>
        </div>

        <div class="form-row">
            <label for="scene">Сцена *</label>
            <select id="scene" name="scene" required>
                <option value="">— Обрати сцену —</option>
                <?php foreach ($scenes as $s): ?>
                    <option value="<?php echo $s['id_sceny']; ?>"
                        <?php echo ($sceneId == $s['id_sceny']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($s['typ_sceny']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-row">
            <label for="artist">Виконавець *</label>
            <select id="artist" name="artist" required>
                <option value="">— Обрати виконавця —</option>
                <?php foreach ($artists as $a): ?>
                    <option value="<?php echo $a['id_vykonavcya']; ?>"
                        <?php echo ($artistId == $a['id_vykonavcya']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($a['scenichne_imya']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-row">
            <label for="foto">Фото (шлях до файлу)</label>
            <input type="text" id="foto" name="foto"
                   placeholder="images/foto6.jpg"
                   value="<?php echo htmlspecialchars($foto); ?>">
            <div class="help-text">Якщо є фото — вкажи шлях у папці images/</div>
        </div>

        <button type="submit" class="btn-submit">Зберегти виступ</button>
    </form>
</div>

<footer>
    © Лабораторна робота №4 — Бази даних, ЛПНУ, 2025
</footer>

</body>
</html>і