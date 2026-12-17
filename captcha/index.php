<?php
session_start();

$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_SESSION['randStr']) && isset($_POST['str'])) {
        if ($_POST['str'] === $_SESSION['randStr']) {
            $msg = 'Правильно';
        } else {
            $msg = 'Неправильно';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
</head>
<body>
    <h1>Регистрация</h1>
    <form action="" method="post">
        <div>
            <img src="captcha.php" alt="captcha">
        </div>
        <div>
            <label>Введите строку</label>
            <input type="text" name="str" size="10">
        </div>
        <input type="submit" value="OK">
    </form>
    <?php
    if ($msg != '') {
        echo '<p>' . $msg . '</p>';
    }
    ?>
</body>
</html>