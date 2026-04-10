<?php
include_once "./session.php";
include_once "./db.php";

if (!is_authorized()) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $request_id = $_GET['request_id'];
    $query = <<<EOL
    SELECT 
        r.*,
        u.firstname,
        u.middlename,
        u.lastname,
        s.status_name
    FROM requests r
    JOIN users u ON r.user_id = u.id
    LEFT JOIN statuses s ON r.status_id = s.id
    WHERE r.id = '$request_id'
EOL;
    $result = $mysqli->query($query);
    $request = $result ? $result->fetch_assoc() : null;
} else {
    $request_id = $_GET['request_id'];
    $status_id = $_POST['status_id'];
    $reason = isset($_POST['reason']) ? $_POST['reason'] : "";

    $query = <<<EOL
    UPDATE requests
    SET
        status_id = '$status_id',
        reason = '$reason'
    WHERE id = '$request_id'
EOL;
    $mysqli->query($query);
    header("Location: admin.php");
    exit();
}

// Получаем все статусы
$query = "SELECT * FROM statuses";
$result = $mysqli->query($query);
$statuses = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Редактирование заявки</title>
</head>
<body>
    <?php include "./nav.php"; ?>

    <?php if ($request): ?>
        <h2>Редактирование заявки №<?= $request['id'] ?></h2>
        
        <form id="edit-form" method="post">
            <div><strong>ФИО:</strong> <?= $request['lastname'] ?> <?= $request['firstname'] ?> <?= $request['middlename'] ?></div>
            <div><strong>Врач:</strong> <?= $request['Vrach'] ?></div>
            <div><strong>Дата и время:</strong> <?= $request['date'] ?> <?= $request['time'] ?></div>
            
            <select name="status_id" required>
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= $status['id'] ?>" 
                        <?= $status['id'] == $request['status_id'] ? 'selected' : '' ?>>
                        <?= $status['status_name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <input name="reason" placeholder="Причина отказа" value="<?= htmlspecialchars($request['reason'] ?? '') ?>">
            
            <button type="submit">Сохранить изменения</button>
        </form>
    <?php else: ?>
        <p>Заявка не найдена.</p>
    <?php endif; ?>
</body>
</html>