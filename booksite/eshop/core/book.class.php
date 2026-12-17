<?php
class Book
{
    public $id;
    public $title;
    public $author;
    public $price;
    public $pubyear;
    public $description;
    public $image;
    public $quantity = 1; // для корзины и заказов

    public function __construct(
        string $title = '',
        string $author = '',
        int $pubyear = 0,
        int $price = 0,
        string $description = '',
        string $image = ''
    ) {
        $this->title = $title;
        $this->author = $author;
        $this->pubyear = $pubyear;
        $this->price = $price;
        $this->description = $description;
        $this->image = $image;
    }

    public function sum(): int
    {
        return (int) $this->price * (int) $this->quantity;
    }

    /** URL обложки или null, если файла нет */
    public function cover(): ?string
    {
        if ($this->image && is_file(Eshop::IMAGES_DIR . $this->image)) {
            return '/' . Eshop::IMAGES_DIR . rawurlencode($this->image);
        }
        return null;
    }

    public function shortDescription(int $length = 160): string
    {
        $text = (string) $this->description;
        if (mb_strlen($text) <= $length) {
            return $text;
        }
        return rtrim(mb_substr($text, 0, $length)) . '…';
    }
}