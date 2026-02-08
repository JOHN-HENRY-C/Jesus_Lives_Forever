<?
session_start(); 
//$text = rand(10000,99999);
$chars = "abcdefghijkmnpqrstuvwxyz23456789";
srand((double)microtime()*1000000);
$i = 0;
$text = '' ;

while ($i <= 6) {
	$num = rand() % 33;
	$tmp = substr($chars, $num, 1);
	$text = $text . $tmp;
	$i++;
}

$_SESSION["vercode"] = $text;


$height = 30;
$width = 100;
  
$image_p = imagecreate($width, $height);
$black = imagecolorallocate($image_p, 255,255,255); 
$white = imagecolorallocate($image_p, 0x00, 0x00, 0x00);
$font_size =25;  

imagestring($image_p, $font_size, 5, 5, $text, $white); 
imagejpeg($image_p, null, 80);
?> 


