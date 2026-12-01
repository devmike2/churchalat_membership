<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$route['default_controller'] = 'Member';
$route['404_override'] = 'front/_404';

$route['/view/(any)'] = 'Member/view/$1';
$route['/update'] = 'Member/update';
$route['/categories'] = 'Managements/categories';
$route['/category/update'] = 'Managements/category_update';
$route['/status/(:any)'] = 'Member/status/$1';
$route['/'] = 'member/index';
