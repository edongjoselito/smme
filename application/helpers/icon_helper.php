<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Draw a Lucide icon. The shapes are in application/views/admin/icons.php. */
function icon($name, $class = '')
{
	return '<svg'.($class === '' ? '' : ' class="'.$class.'"').' aria-hidden="true"><use href="#i-'.$name.'"/></svg>';
}
