<?php

namespace App\Services;

class ImageStampService
{
	public function stampTimestamp(string $sourcePath, string $destPath, ?string $text = null): bool
	{
		$text = $text ?: now()->format('Y-m-d H:i:s');
		$img = @imagecreatefromjpeg($sourcePath);
		if (!$img) {
			return false;
		}
		$black = imagecolorallocate($img, 0, 0, 0);
		$white = imagecolorallocate($img, 255, 255, 255);
		$padding = 10;
		$fontSize = 3; // small built-in font
		$w = imagesx($img);
		$h = imagesy($img);
		// draw white rectangle background
		imagefilledrectangle($img, 0, $h - 20 - $padding, $w, $h, $white);
		imagestring($img, $fontSize, $padding, $h - 18, $text, $black);
		$ok = imagejpeg($img, $destPath, 90);
		imagedestroy($img);
		return $ok;
	}
}
