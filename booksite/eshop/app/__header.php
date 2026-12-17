<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= isset($pageTitle) ? h($pageTitle) . ' — ' : '' ?>Берлога Выживальщика</title>
	<link rel='stylesheet' href='/css/style.css'>
</head>
<body>
<header class="top">
	<a class="logo" href="/catalog">Берлога Выживальщика<span>мужской книжный магазин</span></a>
	<nav>
		<a href="/catalog">Каталог</a>
		<a href="/basket">Корзина (<?= Basket::count() ?>)</a>
		<?php if (Eshop::isAdmin()): ?>
		<a href="/admin">Админка</a>
		<a href="/admin/logout">Выйти</a>
		<?php else: ?>
		<a href="/enter">Вход</a>
		<?php endif ?>
	</nav>
</header>
<main>