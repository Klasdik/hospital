<?php
include_once './session.php';
include_once './db.php';

if (is_authorized()) {
    header("Location: index.php");
    exit();
}

$user_exist = false;
$phone_incorrect = false;
$password_mismatch = false;
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $repeatpass = $_POST['repeatpass'];
    $firstname= $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $lastname = $_POST['lastname'];
    $phone = $_POST['phone'];
    $D_R = $_POST['D_R'];
    $query = "SELECT username FROM users WHERE username = '$username'";
    $result = $mysqli->query($query);
    if ($password !== $repeatpass) {
        $password_mismatch = true;
    }
    if ($result->num_rows == 0) {
        if (!$password_mismatch) {
            if (strlen($phone) == 11) {
                $query = <<<EOL
            INSERT INTO users (username,password,firstname,middlename,lastname,
                phone,D_R,role_id)
            VALUES ('$username','$password','$firstname','$middlename','$lastname',
                '$phone','$D_R','1')
            EOL;
                $result = $mysqli->query($query);
                header("Location: index.php");
                exit();
            } else {
                $phone_incorrect = true;
            }
        }
    } else {
        $user_exist = true;
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php include "./nav.php"; ?>
    <form id="register-form" method="post">
        <input type="text" name="username" required placeholder="Имя пользователя">
        <?php if ($user_exist): ?>
            <p>Пользователь с таким именем уже существует</p>
        <?php endif; ?>
        <input type="password" name="password" required minlength="6" placeholder="Пароль">
        <input type="repeatpass" name="repeatpass" required minlength="6" placeholder="Повторите пароль">
        <?php if ($password_mismatch): ?>
            <p>Пароли не совпадают</p>
        <?php endif; ?>
        <input name="firstname" required placeholder="Имя">
        <input name="middlename" required placeholder="Фамилия">
        <input name="lastname" required placeholder="Отчество">
        <input name="phone" required minlength="10" required placeholder="Телефон">
        <input type="date" name="D_R" required placeholder="Дата рождения">
        <button type="submit">Регистрация</button>
    </form>
</body>

</html>