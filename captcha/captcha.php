<?php
session_start();

$chars = 'abdefhiknrstyz23456789';
$length = 5;
$str = '';

for ($i = 0; $i < $length; $i++) {
    $str .= substr($chars, rand(0, strlen($chars) - 1), 1);
}

$_SESSION['randStr'] = $str;

$img = imagecreatefromjpeg('noise.jpg');
$color = imagecolorallocate($img, 64, 64, 64);

$font = __DIR__ . '/shrift.ttf';

$x = 20;
$y = 30;

for ($i = 0; $i < $length; $i++) {
    $size = rand(18, 30);
    $angle = rand(-15, 15);
    imagettftext($img, $size, $angle, $x, $y, $color, $font, $str[$i]);
    $x += 40;
}

header('Content-Type: image/jpeg');
imagejpeg($img);
imagedestroy($img);