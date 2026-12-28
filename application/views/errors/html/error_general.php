<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// CodeIgniter's own errors come without a heading of ours. Say what happened in
// plain words, and keep its wording for the developer.
if ($heading === 'An Error Was Encountered')
{
	if (ENVIRONMENT === 'development') $detail = $message;

	$plain = array(
		400 => array('That address does not work', 'It has characters this site does not use. Check the address and try again.'),
		403 => array('This form has expired', 'For your security, a form stops working after a while or once you sign out. Open the page again, then send it once more.'),
	);
	list($heading, $message) = isset($plain[$status_code]) ? $plain[$status_code]
		: array('Something went wrong', 'The problem is on our side, not yours. Please try again in a few minutes.');
	$message = '<p>'.$message.'</p>';
}
require __DIR__.'/page.php';
