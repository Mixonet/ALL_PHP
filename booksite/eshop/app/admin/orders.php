<?php
$pageTitle = 'Заказы';
$orders = Eshop::getOrders();
?>
<h1>Поступившие заказы:</h1>
<a href='/admin'>Назад в админку</a>

<?php if (!count($orders)): ?>
<p>Заказов пока нет.</p>
<?php endif ?>

<?php foreach ($orders as $order): ?>
<hr>
<h2>Заказ номер: <?= h($order->id) ?></h2>
<p><b>Заказчик</b>: <?= h($order->customer) ?></p>
<p><b>Email</b>: <?= h($order->email) ?></p>
<p><b>Телефон</b>: <?= h($order->phone) ?></p>
<p><b>Адрес доставки</b>: <?= h($order->address) ?></p>
<p><b>Дата размещения заказа</b>: <?= date('d.m.Y H:i', (int) $order->created) ?></p>

<h3>Купленные товары:</h3>
<table>
<tr>
	<th>N п/п</th>
	<th>Обложка</th>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>Количество</th>
</tr>
<?php foreach ($order->items as $i => $book): ?>
<tr>
	<td><?= $i + 1 ?></td>
	<td><?= cover_html($book, 'cover thumb') ?></td>
	<td><?= h($book->title) ?></td>
	<td><?= h($book->author) ?></td>
	<td><?= (int) $book->pubyear ?></td>
	<td><?= money($book->price) ?></td>
	<td><?= (int) $book->quantity ?></td>
</tr>
<?php endforeach ?>
</table>
<p>Всего товаров в заказе на сумму: <b><?= money($order->total()) ?></b> руб.</p>
<?php endforeach ?>