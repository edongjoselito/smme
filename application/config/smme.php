<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| Security limits for the portal.
*/

// Page requests allowed per visitor IP per minute before a 429 response.
// A whole school or office can share one IP, so keep this generous.
$config['requests_per_minute'] = 300;

// Login attempts allowed within login_window seconds.
$config['login_window']        = 900;
$config['login_max_per_user']  = 5;    // same username from the same IP
$config['login_max_per_ip']    = 20;   // any usernames from the same IP

// Admin sessions, in seconds.
$config['admin_idle_timeout']  = 1800;   // signed out after 30 minutes without activity
$config['admin_max_session']   = 28800;  // signed out after 8 hours regardless

$config['password_min_length'] = 12;
