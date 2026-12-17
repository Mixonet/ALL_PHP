<?php
class Order
{
    public $id;
    public $customer;
    public $email;
    public $phone;
    public $address;
    public $created;
    public $items = []; // массив объектов Book

    public function __construct(string $customer = '', string $email = '', string $phone = '', string $address = '')
    {
        $this->customer = $customer;
        $this->email = $email;
        $this->phone = $phone;
        $this->address = $address;
    }

    public function total(): int
    {
        return array_sum(array_map(fn(Book $book) => $book->sum(), $this->items));
    }
}