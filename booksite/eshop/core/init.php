<?php
const CORE_DIR = 'core/';
const APP_DIR = 'app/';
const ADMIN_DIR = APP_DIR . 'admin/';

/* 
    ////////////////////////////////////
    ////// ЭТОТ БЛОК ДЛЯ ОТЛАДКИ //////
    ///////////////////////////////////
*/
set_include_path(get_include_path() . PATH_SEPARATOR . CORE_DIR . PATH_SEPARATOR . APP_DIR . PATH_SEPARATOR . ADMIN_DIR);
spl_autoload_extensions('.class.php');
spl_autoload_register();

const ERROR_LOG = ADMIN_DIR . 'error.log';
const ERROR_MSG = 'Срочно обратитесь к администратору! admin@email.info';
function errors_log($msg, $file, $line){
    $dt = date('d-m-Y H:i:s');
    $message = "$dt - $msg in $file:$line\n";
    error_log($message, 3, ERROR_LOG);
    echo ERROR_MSG;
}
function error_handler($no, $msg, $file, $line) {
    // ошибки, подавленные через @, не логируем
    if (!(error_reporting() & $no)) {
        return false;
    }
    errors_log($msg, $file, $line);
}
set_error_handler('error_handler');
function exception_handler($e) {
    errors_log($e->getMessage(), $e->getFile(), $e->getLine());
}
set_exception_handler('exception_handler');
/* 
    //////////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////////
*/
const DB = [
    'HOST' => 'localhost',
    'USER' => 'root',
    'PASS' => 'bBwl-sfo1-onadip0502',
    'NAME' => 'eshop',
];

// header() и setcookie() работают только до вывода, поэтому буферизуем
ob_start();
session_start();

function h($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money($value): string {
    return number_format((int) $value, 0, '', ' ');
}

function cover_html(Book $book, string $class = 'cover'): string {
    $src = $book->cover();
    if ($src === null) {
        return "<div class='$class no-cover'>Нет обложки</div>";
    }
    return "<img class='$class' src='" . h($src) . "' alt='" . h($book->title) . "' loading='lazy'>";
}

Eshop::init(DB);
Basket::init();

// Всё, что начинается с /admin, только для залогиненных
$path = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '', '/');
if (($path === '/admin' || str_starts_with($path, '/admin/')) && !Eshop::isAdmin()) {
    header('Location: /enter');
    exit;
}