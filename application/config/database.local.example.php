<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Copy to database.local.php on each server and fill in that server's login.
// Use a MySQL user that can only SELECT, INSERT, UPDATE and DELETE on this
// one database, never root.
return array(
	'hostname' => 'localhost',
	'username' => '',
	'password' => '',
	'database' => '',
);
