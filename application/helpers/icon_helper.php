<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Draw a Lucide icon. The shapes are in application/views/admin/icons.php. */
function icon($name, $class = '')
{
	return '<svg'.($class === '' ? '' : ' class="'.$class.'"').' aria-hidden="true"><use href="#i-'.$name.'"/></svg>';
}

/** An admin's photo, or the first letter of their name on a plain circle. */
function avatar($admin)
{
	if ($admin->photo_at === NULL)
	{
		$name = (string) $admin->full_name !== '' ? $admin->full_name : $admin->username;
		return '<span class="avatar" aria-hidden="true">'.html_escape(mb_strtoupper(mb_substr($name, 0, 1))).'</span>';
	}

	return '<img class="avatar" src="'.site_url('admin/account/photo').'?v='.$admin->id.'-'.strtotime($admin->photo_at).'" alt="" width="96" height="96" />';
}
