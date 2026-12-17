<?php
error_reporting(E_ALL);
chdir(__DIR__);

// Встроенный сервер php
if (PHP_SAPI === 'cli-server') {
    $uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    if (preg_match('~^/(css|images)/[\w.\-]+$~', $uri) && is_file(__DIR__ . $uri)) {
        return false;
    }
}

require_once 'core/init.php';

ob_start();
require_once 'app/__router.php';
$content = ob_get_clean();

require_once 'app/__header.php';
echo $content;
require_once 'app/__footer.php';