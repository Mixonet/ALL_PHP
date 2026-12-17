<?php
$pageTitle = 'Корзина';
$books = Eshop::getItemsFromBasket();
$total = 0;
$n = 0;
?>
<p>Вернуться в <a href='/catalog'>каталог</a></p>
<h1>Ваша корзина</h1>

<?php if (!$books): ?>
<p>Корзина пуста. Загляните в каталог: там есть что почитать перед концом света.</p>
<?php else: ?>
<table>
<tr>
	<th>N п/п</th>
	<th>Обложка</th>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>Количество</th>
	<th>Сумма, руб.</th>
	<th>Удалить</th>
</tr>
<?php foreach ($books as $book): $total += $book->sum(); ?>
<tr>
	<td><?= ++$n ?></td>
	<td><?= cover_html($book, 'cover thumb') ?></td>
	<td><a href="/book?id=<?= (int) $book->id ?>"><?= h($book->title) ?></a></td>
	<td><?= h($book->author) ?></td>
	<td><?= (int) $book->pubyear ?></td>
	<td><?= money($book->price) ?></td>
	<td class="qty">
		<a href='/remove_item_from_basket?id=<?= (int) $book->id ?>&one=1' title="Убрать одну">−</a>
		<?= (int) $book->quantity ?>
		<a href='/add_item_to_basket?id=<?= (int) $book->id ?>&back=basket' title="Добавить ещё">+</a>
	</td>
	<td><?= money($book->sum()) ?></td>
	<td><a href='/remove_item_from_basket?id=<?= (int) $book->id ?>'>Удалить</a></td>
</tr>
<?php endforeach ?>
</table>

<p class="total">Всего товаров в корзине на сумму: <b><?= money($total) ?></b> руб.</p>

<div style="text-align:center">
	<input type="button" value="Оформить заказ!"
                      onclick="location.href='/create_order'" />
</div>
<?php endif ?>