<?php
$id = Cleaner::uint($_GET['id'] ?? 0);

if ($id && Eshop::getItem($id)) {
    Eshop::addItemToBasket($id);
}

$back = match ($_GET['back'] ?? '') {
    'basket' => '/basket',
    'book'   => '/book?id=' . $id,
    default  => '/catalog',
};

header('Location: ' . $back);
exit;