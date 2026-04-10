<?php
include_once './session.php';
include_once './db.php';

if (!is_authorized()) {
    header("Location: login.php");
    exit();
}

$user_id = get_session_user_id();

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $vrach   = $_POST['vrach'] ?? '';
    $date    = $_POST['date'] ?? '';
    $time    = $_POST['time'] ?? '';

    $query = <<<EOL
    INSERT INTO requests 
        (user_id, Vrach, date, time, status_id)
    VALUES 
        ('$user_id', '$vrach', '$date', '$time', 1)
EOL;

    $mysqli->query($query);
    header("Location: account.php");
    exit();
}

// Получаем уникальных врачей для выбора
$query = "SELECT DISTINCT Vrach FROM requests WHERE Vrach IS NOT NULL";
$result = $mysqli->query($query);
$vrachi = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новая заявка</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    
    <script>
        function onCheckboxClick(){
            const checkbox = document.getElementById("agreed");
            const btn = document.getElementById("submit-button");
            btn.disabled = !checkbox.checked;
        }
    </script>
</head>
<body>
    <?php include "./nav.php"; ?>

    <h2>Новая заявка</h2>

    <form id="add-form" method="post">
        <label>Врач / Специалист</label>
        <select name="vrach" required>
            <option value="">Выберите врача</option>
            <?php foreach ($vrachi as $v): ?>
                <option value="<?= htmlspecialchars($v['Vrach']) ?>">
                    <?= htmlspecialchars($v['Vrach']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="date">Дата</label>
        <input type="date" name="date" required>

        <label for="time">Время</label>
        <input type="time" name="time" required>

        <div>
            <input type="checkbox" id="agreed" onclick="onCheckboxClick()">
            <label for="agreed">Ознакомлен с условиями</label>
        </div>

        <button type="submit" id="submit-button" disabled class="btn btn-primary">
            Отправить заявку
        </button>
    </form>
</body>
</html>