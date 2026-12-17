<?php
$pageTitle = 'Заказ';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /create_order');
    exit;
}

$customer = Cleaner::str($_POST['customer'] ?? '');
$email    = Cleaner::str($_POST['email'] ?? '');
$phone    = Cleaner::str($_POST['phone'] ?? '');
$address  = Cleaner::str($_POST['address'] ?? '');

if ($customer === '' || $phone === '' || $address === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<p class='error'>Заполните все поля и проверьте email. <a href='/create_order'>Назад к форме</a></p>";
    return;
}

$order = new Order($customer, $email, $phone, $address);
$order->id = Basket::orderId();
$order->created = time();
$order->items = Eshop::getItemsFromBasket();

if (!$order->items) {
    echo "<p class='error'>Корзина пуста. Вернуться в <a href='/catalog'>каталог</a></p>";
    return;
}

if (Eshop::saveOrder($order)): ?>
<h1>Спасибо за заказ!</h1>
<p class="notice">Номер заказа: <b><?= h($order->id) ?></b>, сумма: <b><?= money($order->total()) ?></b> руб.</p>
<p>Мы свяжемся с вами по телефону <?= h($order->phone) ?>.</p>
<p>Вернуться в <a href='/catalog'>каталог</a></p>
<?php else: ?>
<p class="error">Не удалось сохранить заказ, попробуйте позже. <a href='/basket'>В корзину</a></p>
<?php endif;