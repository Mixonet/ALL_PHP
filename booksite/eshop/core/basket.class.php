<?php
class Basket
{
    const COOKIE_NAME = 'eshop';
    const ORDER_KEY = 'order-id';
    const LIFETIME = 60 * 60 * 24 * 30; // месяц
    const MAX_QTY = 99;

    private static array $basket = [];

    public static function init(): void
    {
        if (isset($_COOKIE[self::COOKIE_NAME])) {
            self::read();
        } else {
            self::create();
        }
    }

    public static function create(): void
    {
        self::$basket = [self::ORDER_KEY => bin2hex(random_bytes(8))];
        self::save();
    }

    public static function read(): void
    {
        // json, а не serialize: unserialize() на данных от пользователя опасен
        $data = json_decode($_COOKIE[self::COOKIE_NAME], true);
        $orderId = is_array($data) ? preg_replace('/[^a-f0-9]/', '', (string) ($data[self::ORDER_KEY] ?? '')) : '';

        if ($orderId === '') {
            self::create(); // кука битая или подделана, начинаем заново
            return;
        }

        // оставляем только корректные пары "id товара => количество"
        self::$basket = [self::ORDER_KEY => $orderId];
        foreach ($data as $id => $qty) {
            if (is_int($id) && $id > 0 && (int) $qty > 0) {
                self::$basket[$id] = min((int) $qty, self::MAX_QTY);
            }
        }
    }

    public static function save(): void
    {
        setcookie(self::COOKIE_NAME, json_encode(self::$basket), time() + self::LIFETIME, '/');
    }

    public static function add(int $id, int $quantity = 1): void
    {
        self::$basket[$id] = min((self::$basket[$id] ?? 0) + $quantity, self::MAX_QTY);
        self::save();
    }

    public static function decrease(int $id): void
    {
        if (!isset(self::$basket[$id])) {
            return;
        }
        if (--self::$basket[$id] < 1) {
            unset(self::$basket[$id]);
        }
        self::save();
    }

    public static function remove(int $id): void
    {
        unset(self::$basket[$id]);
        self::save();
    }

    public static function clear(): void
    {
        self::create();
    }

    public static function orderId(): string
    {
        return self::$basket[self::ORDER_KEY];
    }

    /** [id товара => количество], без order-id */
    public static function items(): array
    {
        $items = self::$basket;
        unset($items[self::ORDER_KEY]);
        return array_map('intval', $items);
    }

    public static function count(): int
    {
        return array_sum(self::items());
    }
}