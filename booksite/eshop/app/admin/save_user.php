<?php
$pageTitle = 'Новый пользователь';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /admin/create_user');
    exit;
}

$login    = Cleaner::str($_POST['login'] ?? '');
$password = (string) ($_POST['password'] ?? '');
$email    = Cleaner::str($_POST['email'] ?? '');

$errors = [];
if ($login === '') {
    $errors[] = 'не указан логин';
}
if (mb_strlen($password) < 6) {
    $errors[] = 'пароль короче 6 символов';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'неверный email';
}

if ($errors) {
    echo "<p class='error'>Ошибка: " . implode(', ', $errors) . ". <a href='/admin/create_user'>Назад</a></p>";
    return;
}

$user = new User($login, $password, $email);

if (Eshop::userAdd($user)) {
    echo "<p class='notice'>Пользователь <b>" . h($login) . "</b> создан. <a href='/admin'>В админку</a></p>";
} else {
    echo "<p class='error'>Логин <b>" . h($login) . "</b> уже занят. <a href='/admin/create_user'>Назад</a></p>";
}