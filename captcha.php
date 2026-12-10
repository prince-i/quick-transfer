<?php
session_start();

$width = 120;
$height = 40;

// Create image
$image = imagecreatetruecolor($width, $height);

// Colors
$bg_color = imagecolorallocate($image, 15, 23, 42); // Match dark theme (#0f172a)
$text_color = imagecolorallocate($image, 6, 182, 212); // Accent cyan
$noise_color = imagecolorallocate($image, 139, 92, 246); // Accent purple

// Fill background
imagefilledrectangle($image, 0, 0, $width, $height, $bg_color);

// Generate random string
$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // No I, O, 1, 0
$captcha_string = '';
for ($i = 0; $i < 5; $i++) {
    $captcha_string .= $chars[rand(0, strlen($chars) - 1)];
}
$_SESSION['captcha'] = $captcha_string;

// Add noise (dots)
for ($i = 0; $i < 50; $i++) {
    imagesetpixel($image, rand(0, $width), rand(0, $height), $noise_color);
}

// Add noise (lines)
for ($i = 0; $i < 3; $i++) {
    imageline($image, rand(0, $width), rand(0, $height), rand(0, $width), rand(0, $height), $noise_color);
}

// Draw text (using built-in font for simplicity, scaled up)
// imagestring($image, $font, $x, $y, $string, $color)
$font = 5; // largest built-in font
$x = 35;
$y = 12;

// To make it slightly harder for bots, write character by character with slight Y offset
for ($i = 0; $i < strlen($captcha_string); $i++) {
    $y_offset = rand(-3, 3);
    imagestring($image, $font, $x + ($i * 15), $y + $y_offset, $captcha_string[$i], $text_color);
}

// Output
header('Content-Type: image/png');
// Prevent caching
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

imagepng($image);
imagedestroy($image);
?>
