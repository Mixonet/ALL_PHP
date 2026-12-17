<?php
class User
{
    public $id;
    public $login;
    public $password;
    public $email;
    public $created;

    public function __construct(string $login = '', string $password = '', string $email = '')
    {
        $this->login = $login;
        $this->password = $password;
        $this->email = $email;
    }
}