<?php
$book = Eshop::getItem(Cleaner::uint($_GET['id'] ?? 0));

if ($book === null) {
    require '404.php';
    return;
}

$pageTitle = $book->title;
?>
<p><a href="/catalog">← Назад в каталог</a></p>

<div class="book">
	<div><?= cover_html($book) ?></div>
	<div>
		<h1><?= h($book->title) ?></h1>
		<p class="author">Автор: <b><?= h($book->author) ?></b></p>
		<p>Год издания: <?= (int) $book->pubyear ?></p>
		<p class="price"><?= money($book->price) ?> руб. за печатную книгу</p>
		<p><a class="btn" href="/add_item_to_basket?id=<?= (int) $book->id ?>&back=book">В корзину</a></p>
		<div class="descr-full"><?= nl2br(h($book->description)) ?></div>
	</div>
</div>