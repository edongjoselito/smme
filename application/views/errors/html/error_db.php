<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// Only shown while developing; config/database.php turns it off on the live site.
if (ENVIRONMENT === 'development') $detail = $message;
$heading = 'The database gave an error';
$message = '<p>The page could not be put together. Please try again in a few minutes.</p>';
require __DIR__.'/page.php';
