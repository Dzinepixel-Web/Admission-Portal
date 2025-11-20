<?php
session_start();
$random_code = rand(100000, 999999); 
$_SESSION['captcha_code'] = $random_code;
$image = imagecreatetruecolor(100, 30);
$bg_color = imagecolorallocate($image, 111, 126, 111);
$text_color = imagecolorallocate($image, 0, 0, 0);

imagefill($image, 0, 0, $bg_color);

imagestring($image, 5, 10, 5, $random_code, $text_color);
header("Content-type: image/png");
imagepng($image);
imagedestroy($image);
?>
