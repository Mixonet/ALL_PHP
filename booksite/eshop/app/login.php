<?php
if (Eshop::isAdmin()) {
    header('Location: /admin');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = new User;
    $user->login = $_POST['login'] ?? '';
    $user->password = $_POST['password'] ?? '';

    if (Eshop::logIn($user)) {
        header('Location: /admin');
        exit;
    }
    $error = 'Неверный логин или пароль';
}

$pageTitle = 'Вход';
?>
<h1>Вход в админку</h1>
<?php if (isset($error)): ?>
    <p style="color: red;"><?= h($error) ?></p>
<?php endif; ?>
<p>Вернуться в <a href='/catalog'>каталог</a></p>
<form action="/login" method="post">
    <div>
        <label>Логин:</label>
        <input type="text" name="login" size="25" required>
    </div>
    <div>
        <label>Пароль:</label>
        <input type="password" name="password" size="25" required>
    </div>
    <div>
        <input type="submit" value="Войти">
    </div>
</form>
