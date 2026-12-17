<?php $pageTitle = 'Добавить товар'; ?>
<h1>Добавить товар в каталог</h1>
<p><a href='/admin'>Назад в админку</a></p>

<?php if (isset($_GET['added'])): ?>
<p class="notice">Книга добавлена в каталог. Можно добавить следующую.</p>
<?php endif ?>

<form action="/admin/save_item_to_catalog" method="post" enctype="multipart/form-data">
    <div>
        <label>Название:</label> 
        <input type="text" name="title" size="50" required>
    </div>
    <div>
        <label>Автор:</label>
        <input type="text" name="author" size="50" required>
    </div>
    <div>
        <label>Год издания:</label> 
        <input type="text" name="pubyear" size="50" maxlength="4" required>
    </div>
    <div>
        <label>Цена (руб.):</label> 
        <input type="text" name="price" size="50" maxlength="6" required>
    </div>
    <div>
        <label>Описание:</label>
        <textarea name="description" cols="50" rows="8"></textarea>
    </div>
    <div>
        <label>Обложка (JPG, PNG, WEBP):</label>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
    </div>
    <div>
        <input type="submit" value="Добавить">
    </div>
</form>