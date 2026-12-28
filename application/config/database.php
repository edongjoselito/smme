<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| The login for this server lives in database.local.php, which is git-ignored
| so the password never reaches GitHub. Copy database.local.example.php to
| create it on a new server.
*/
$local = is_file(APPPATH.'config/database.local.php')
	? require APPPATH.'config/database.local.php'
	: array();

// PHP 8.1+ throws on every MySQL error by default. CodeIgniter checks return
// values instead, so without this a stopped database would take down every page.
mysqli_report(MYSQLI_REPORT_OFF);

$active_group = 'default';
$query_builder = TRUE;

$db['default'] = $local + array(
	'dsn'	=> '',
	'hostname' => '127.0.0.1',
	'username' => '',
	'password' => '',
	'database' => '',
	'dbdriver' => 'mysqli',
	'dbprefix' => '',
	'pconnect' => FALSE,
	'db_debug' => (ENVIRONMENT !== 'production'),
	'cache_on' => FALSE,
	'cachedir' => '',
	'char_set' => 'utf8mb4',
	'dbcollat' => 'utf8mb4_unicode_ci',
	'swap_pre' => '',
	'encrypt' => FALSE,
	'compress' => FALSE,
	'stricton' => TRUE,
	'failover' => array(),
	'save_queries' => (ENVIRONMENT !== 'production')
);
