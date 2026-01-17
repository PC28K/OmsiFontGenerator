<?php
//────OPTIONS START────

	//INPUT
	$font = [
		"name" => "./solar system.ttf",
		"charset" => "charset.txt",
		"size" => 20,
		"height" => 28,
		"baseline" => 24
	];

	//OUTPUT
	$oft = [
		"name" => "solar system font",
		"width" => 1024,
		"comment" => "ナーナナ　ナーナナ　ナーナナ　ナーナー"
	];

//────OPTIONS END────

//ini_set('memory_limit','-1');
putenv('GDFONTPATH=' . realpath('.'));

//WRITE IMAGE
$base = imagecreatetruecolor($oft['width'], $oft['width']);
$charset = mb_str_split(file_get_contents($font['charset']));

$posX = 2;
$posY = 1;
$chars = array();
$count = count($charset);

for($i = 0; $i < $count; $i++){
	$bbox = imagettfbbox($font['size'], 0, $font['name'], $charset[$i]);
	//$width = abs($bbox[0]) + abs($bbox[2]);
	$width = $bbox[2];
	if($width < 1)	$width = floor($font['size'] * 0.5);
	$width++;

	if($posX + $width > $oft['width']){
		$posX = 2;
		$posY = $posY + $font['height'];
	}
	if($posY + $font['height'] > imagesy($base)){
		$new = imagecreatetruecolor($oft['width'], imagesy($base) + $oft['width']);
		imagecopy($new, $base, 0, 0, 0, 0, $oft['width'], imagesy($base));
		$base = $new;
		imagedestroy($new);
	}
	if($posX == 2){
		imagesetpixel($base, 0, $posY, imagecolorallocate($base, 0, 255, 0));
	}

	echo '"'.$charset[$i].'" '.$width.'px'.PHP_EOL;
	$text = imagecreatetruecolor($width, $font['height']);
	$white = imagecolorallocate($text, 255, 255, 255);
	//imagettftext($text, $font['size'], 0, -$bbox[0], $font['baseline'], $white, $font['name'], $charset[$i]);
	imagettftext($text, $font['size'], 0, 0, $font['baseline'], $white, $font['name'], $charset[$i]);

	imagecopy($base, $text, $posX, $posY, 0, 0, $width, $font['height']);
	array_push($chars, [$charset[$i], $posX, $posX + $width - 1, $posY]);

	$posX = $posX + $width;
}
$image = $oft['name'].'.bmp';
imagebmp($base, "./output/$image");

//WRITE OFT
$oftstr = "#####\r\n";
$oftstr.= $oft['comment']."\r\n";
$oftstr.= "#####\r\n";
$oftstr.= "\r\n[newfont]\r\n";
$oftstr.= $oft['name'] ."\r\n";
$oftstr.= $image ."\r\n";
$oftstr.= $image ."\r\n";
$oftstr.= $font['height'] ."\r\n";
$oftstr.= "1\r\n";

$count = count($chars);
for($i = 0; $i < $count; $i++){
	$char = $chars[$i];
	$oftstr.= "\r\n[char]\r\n";
	$oftstr.= $char[0] ."\r\n";
	$oftstr.= $char[1] ."\r\n";
	$oftstr.= $char[2] ."\r\n";
	$oftstr.= $char[3] ."\r\n";
}

$utf16 = mb_convert_encoding($oftstr, 'UTF-16LE', 'UTF-8');
file_put_contents('./output/'.$oft['name'].'.oft', "\xFF\xFE".$utf16);

echo 'COMPLETED';
