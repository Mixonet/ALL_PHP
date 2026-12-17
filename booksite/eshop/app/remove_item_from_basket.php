<?php
$id = Cleaner::uint($_GET['id'] ?? 0);

if ($id) {
    // one=1 уменьшает на одну штуку, без него позиция удаляется целиком
    Eshop::removeItemFromBasket($id, isset($_GET['one']));
}

header('Location: /basket');
exit;