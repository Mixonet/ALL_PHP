<?php
$pageTitle = 'Добавление товара';
$backLink = "<a href='/admin/add_item_to_catalog'>Вернуться к форме</a>";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /admin/add_item_to_catalog');
    exit;
}

// если запрос больше post_max_size, PHP молча отдаёт пустой $_POST
if (!$_POST && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    echo "<p class='error'>Файл слишком большой: превышен post_max_size в php.ini. $backLink</p>";
    return;
}

$title       = Cleaner::str($_POST['title'] ?? '');
$author      = Cleaner::str($_POST['author'] ?? '');
$pubyear     = Cleaner::uint($_POST['pubyear'] ?? 0);
$price       = Cleaner::uint($_POST['price'] ?? 0);
$description = Cleaner::str($_POST['description'] ?? '');

$errors = [];
if ($title === '') {
    $errors[] = 'не указано название';
}
if ($author === '') {
    $errors[] = 'не указан автор';
}
if ($pubyear < 1800 || $pubyear > (int) date('Y') + 1) {
    $errors[] = 'неверный год издания';
}
if (!$price) {
    $errors[] = 'не указана цена';
}

if ($errors) {
    echo "<p class='error'>Ошибка: " . implode(', ', $errors) . ". $backLink</p>";
    return;
}

try {
    $image = Eshop::uploadCover($_FILES['image'] ?? []);
} catch (RuntimeException $e) {
    echo "<p class='error'>" . h($e->getMessage()) . ". $backLink</p>";
    return;
}

$book = new Book($title, $author, $pubyear, $price, $description, $image);

if (Eshop::addItemToCatalog($book)) {
    header('Location: /admin/add_item_to_catalog?added=1');
    exit;
}

// книга не сохранилась, загруженная обложка больше не нужна
if ($image !== '' && is_file(Eshop::IMAGES_DIR . $image)) {
    unlink(Eshop::IMAGES_DIR . $image);
}

echo "<p class='error'>Книгу сохранить не удалось, подробности в error.log. $backLink</p>";