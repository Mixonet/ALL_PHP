<?php
class Eshop
{
    const IMAGES_DIR = 'images/';
    const MAX_IMAGE_SIZE = 8 * 1024 * 1024; // 8 МБ
    const IMAGE_TYPES = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_WEBP => 'webp',
    ];

    private static ?PDO $db = null;

    public static function init(array $db): void
    {
        $dsn = "mysql:host={$db['HOST']};dbname={$db['NAME']};charset=utf8mb4";
        self::$db = new PDO($dsn, $db['USER'], $db['PASS'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    /* =Каталог= */

    public static function addItemToCatalog(Book $book): bool
    {
        try {
            self::call('spAddItemToCatalog', [
                $book->title, $book->author, $book->price,
                $book->pubyear, $book->description, $book->image,
            ])->closeCursor();
            return true;
        } catch (PDOException $e) {
            self::log($e);
            return false;
        }
    }

    public static function getItemsFromCatalog(): Iterator
    {
        $stmt = self::call('spGetCatalog');
        $stmt->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Book::class);
        return new IteratorIterator($stmt);
    }

    public static function getItem(int $id): ?Book
    {
        if ($id <= 0) {
            return null;
        }
        $books = self::fetchBooks(self::call('spGetItem', [$id]));
        return $books[0] ?? null;
    }

    /**
     * Сохраняет загруженную обложку в images/ и возвращает имя файла.
     * Если файл не выбран, возвращает пустую строку.
     */
    public static function uploadCover(array $file): string
    {
        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;

        if ($error === UPLOAD_ERR_NO_FILE) {
            return '';
        }
        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            throw new RuntimeException('Файл обложки слишком большой: увеличьте upload_max_filesize в php.ini');
        }
        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException("Файл не загрузился (код ошибки $error)");
        }
        if ($file['size'] > self::MAX_IMAGE_SIZE) {
            throw new RuntimeException('Обложка должна весить не больше 8 МБ');
        }

        // проверяем содержимое, а не расширение: переименовать .php в .png несложно
        $info = @getimagesize($file['tmp_name']);
        if (!$info || !isset(self::IMAGE_TYPES[$info[2]])) {
            throw new RuntimeException('Обложка должна быть картинкой JPG, PNG или WEBP');
        }

        if (!is_dir(self::IMAGES_DIR)) {
            mkdir(self::IMAGES_DIR, 0755, true);
        }

        $name = 'cover_' . bin2hex(random_bytes(6)) . '.' . self::IMAGE_TYPES[$info[2]];
        if (!move_uploaded_file($file['tmp_name'], self::IMAGES_DIR . $name)) {
            throw new RuntimeException('Не удалось сохранить файл, проверьте права на папку images');
        }
        return $name;
    }

    /* =Корзина= */

    public static function addItemToBasket(int $id, int $quantity = 1): void
    {
        Basket::add($id, $quantity);
    }

    public static function removeItemFromBasket(int $id, bool $onlyOne = false): void
    {
        if ($onlyOne) {
            Basket::decrease($id);
        } else {
            Basket::remove($id);
        }
    }

    /**
     * Книги из корзины с проставленным количеством.
     * Если id из куки нет в каталоге, такая позиция просто не попадёт в результат.
     */
    public static function getItemsFromBasket(): array
    {
        $basket = Basket::items();
        if (!$basket) {
            return [];
        }

        $books = self::fetchBooks(self::call('spGetItemsForBasket', [implode(',', array_keys($basket))]));
        foreach ($books as $book) {
            $book->quantity = $basket[$book->id];
        }
        return $books;
    }

    /* =Заказы= */

    public static function saveOrder(Order $order): bool
    {
        if (!$order->items) {
            return false;
        }

        try {
            // либо сохраняется весь заказ, либо ничего
            self::$db->beginTransaction();

            self::call('spSaveOrder', [
                $order->id, $order->customer, $order->email,
                $order->phone, $order->address, $order->created,
            ])->closeCursor();

            foreach ($order->items as $book) {
                self::call('spSaveOrderedItems', [$order->id, $book->id, $book->quantity])->closeCursor();
            }

            self::$db->commit();
        } catch (PDOException $e) {
            if (self::$db->inTransaction()) {
                self::$db->rollBack();
            }
            self::log($e);
            return false;
        }

        Basket::clear();
        return true;
    }

    public static function getOrders(): Iterator
    {
        $stmt = self::call('spGetOrders');
        $orders = $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Order::class);
        $stmt->closeCursor();

        foreach ($orders as $order) {
            $order->items = self::fetchBooks(self::call('spGetOrderedItems', [$order->id]));
        }

        return new ArrayIterator($orders);
    }

    /* =Пользователи= */

    public static function userAdd(User $user): bool
    {
        if (self::userCheck($user)) {
            return false;
        }
        self::call('spSaveAdmin', [$user->login, self::createHash($user->password), $user->email])
            ->closeCursor();
        return true;
    }

    public static function userCheck(User $user): bool
    {
        return self::findUser($user->login) !== null;
    }

    public static function userGet(User $user): User
    {
        $found = self::findUser($user->login);
        if ($found === null) {
            throw new RuntimeException("Пользователь {$user->login} не найден");
        }
        return $found;
    }

    public static function createHash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function isAdmin(): bool
    {
        return isset($_SESSION['admin']);
    }

    public static function logIn(User $user): bool
    {
        if (!self::userCheck($user)) {
            return false;
        }

        $dbUser = self::userGet($user);
        if (!password_verify($user->password, $dbUser->password)) {
            return false;
        }

        // новый id сессии после входа, чтобы старый нельзя было подсунуть
        session_regenerate_id(true);
        $_SESSION['admin'] = $dbUser->login;
        return true;
    }

    public static function logOut(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    /* =Служебное= */

    private static function call(string $procedure, array $params = []): PDOStatement
    {
        $marks = implode(', ', array_fill(0, count($params), '?'));
        $stmt = self::$db->prepare("CALL $procedure($marks)");
        $stmt->execute($params);
        return $stmt;
    }

    private static function fetchBooks(PDOStatement $stmt): array
    {
        $books = $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Book::class);
        $stmt->closeCursor();
        return $books;
    }

    private static function findUser(string $login): ?User
    {
        $stmt = self::call('spGetAdmin', [$login]);
        $stmt->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, User::class);
        $user = $stmt->fetch();
        $stmt->closeCursor();
        return $user ?: null;
    }

    private static function log(Throwable $e): void
    {
        $dt = date('d-m-Y H:i:s');
        error_log("$dt - {$e->getMessage()} in {$e->getFile()}:{$e->getLine()}\n", 3, ERROR_LOG);
    }
}