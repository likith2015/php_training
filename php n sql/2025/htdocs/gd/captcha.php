<?php
session_start();

$captcha = rand(1000, 9999);

$_SESSION["captcha"] = $captcha;

$im = imagecreatetruecolor(70, 34);

$bg = imagecolorallocate($im, 22, 86, 165);

$fg = imagecolorallocate($im, 255, 255, 255);

// Fill background
imagefill($im, 0, 0, $bg);

// Print captcha text in image
imagestring($im, 5, 10,10, $captcha, $fg);

header("Cache-Control: no-store, no-cache, must-revalidate");

header('Content-type: image/png');

for ($i = 0; $i < 10; $i++) {
    $lineColor = imagecolorallocate($im, rand(0, 255), rand(0, 255), rand(0, 255));
    imageline($im, rand(0, 70), rand(0, 34), rand(0, 50), rand(0, 34), $lineColor);
}

for ($i = 0; $i < 100; $i++) {
    $dotColor = imagecolorallocate($im, rand(0, 255), rand(0, 255), rand(0, 255));
    imagesetpixel($im, rand(0, 49), rand(0, 23), $dotColor);
}
imagepng($im);

imagedestroy($im);
?>
