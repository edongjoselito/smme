<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| https://codeigniter.com/userguide3/general/routing.html
|
| Old static addresses (about.html, smea.html, ...) are redirected to these
| routes in the root .htaccess; add new pages here only.
*/
$route['default_controller']   = 'site';
$route['404_override']         = '';
$route['translate_uri_dashes'] = FALSE;

/* Public pages */
$route['about']     = 'site/about';
$route['functions'] = 'site/functions';
$route['smea']      = 'site/smea';
$route['sbm']       = 'site/sbm';
$route['siif']      = 'site/siif';
$route['sgc']       = 'site/sgc';
$route['resources'] = 'site/resources';
$route['faq']       = 'site/faq';
$route['faq/([a-z0-9-]+)'] = 'site/faq/$1';
$route['updates']   = 'site/updates';

/* Admin */
$route['admin']                       = 'admin/index';
$route['admin/login']                 = 'auth/login';
$route['admin/logout']                = 'auth/logout';
$route['admin/account']               = 'auth/account';
$route['admin/account/profile']       = 'auth/profile';
$route['admin/account/photo']         = 'auth/photo';
$route['admin/settings']              = 'settings/index';
$route['admin/settings/recaptcha-on']  = 'settings/recaptcha_on';
$route['admin/settings/recaptcha-off'] = 'settings/recaptcha_off';
$route['admin/search']                = 'admin/search';
$route['admin/faqs/new']              = 'admin/faq_form';
$route['admin/faqs/(:num)/edit']      = 'admin/faq_form/$1';
$route['admin/faqs/(:num)/move']      = 'admin/faq_move/$1';
$route['admin/faqs/(:num)/publish']   = 'admin/faq_publish/$1';
$route['admin/faqs/(:num)/delete']    = 'admin/faq_delete/$1';
$route['admin/groups/new']            = 'admin/group_form';
$route['admin/groups/(:num)']         = 'admin/group/$1';
$route['admin/groups/(:num)/edit']    = 'admin/group_form/$1';
$route['admin/groups/(:num)/move']    = 'admin/group_move/$1';
$route['admin/groups/(:num)/delete']  = 'admin/group_delete/$1';
