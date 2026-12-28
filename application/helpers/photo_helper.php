<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Make a small square JPEG from the middle of an uploaded photo.
 *
 * Only the redrawn picture is kept, so anything else hidden in the uploaded
 * file, such as code or the place it was taken, is left behind.
 *
 * @return string|null the JPEG data, or NULL when the file is not a usable photo
 */
function square_photo($path, $size = 256)
{
	$open = array(IMAGETYPE_JPEG => 'imagecreatefromjpeg', IMAGETYPE_PNG => 'imagecreatefrompng');
	$info = @getimagesize($path);

	// The pixel limit keeps a small file from unpacking into a huge picture.
	if ( ! $info OR ! isset($open[$info[2]]) OR ! function_exists($open[$info[2]]) OR $info[0] * $info[1] > 24000000) return NULL;

	$source = @$open[$info[2]]($path);
	if ( ! $source) return NULL;

	$side  = min($info[0], $info[1]);
	$photo = imagecreatetruecolor($size, $size);
	imagefill($photo, 0, 0, imagecolorallocate($photo, 255, 255, 255));
	imagecopyresampled($photo, $source, 0, 0, intdiv($info[0] - $side, 2), intdiv($info[1] - $side, 2), $size, $size, $side, $side);

	ob_start();
	imagejpeg($photo, NULL, 86);
	return ob_get_clean();
}
