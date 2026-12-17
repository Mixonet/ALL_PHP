<?php
$pageTitle = 'Каталог';
$books = Eshop::getItemsFromCatalog();
$empty = true;
?>
<h1>Каталог товаров</h1>
<p>Товаров в <a href='/basket'>корзине</a>: <?= Basket::count() ?></p>

<div class="catalog">
<?php foreach ($books as $book): $empty = false; ?>
	<div class="card">
		<a href="/book?id=<?= (int) $book->id ?>"><?= cover_html($book) ?></a>
		<h3><a href="/book?id=<?= (int) $book->id ?>"><?= h($book->title) ?></a></h3>
		<p class="author"><?= h($book->author) ?>, <?= (int) $book->pubyear ?></p>
		<p class="descr"><?= h($book->shortDescription()) ?></p>
		<div class="buy">
			<span class="price"><?= money($book->price) ?> руб.</span>
			<a class="btn" href="/add_item_to_basket?id=<?= (int) $book->id ?>">В корзину</a>
		</div>
	</div>
<?php endforeach ?>
</div>

<?php if ($empty): ?>
<p>Каталог пока пуст.</p>
<?php endif ?>