<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$ci =& get_instance();
$ci->load->helper('url');

$base_url = base_url();

if (strpos($base_url, 'localhost') !== false) {
    $active_group = 'local';
} else {
    $active_group = 'live';
}
$query_builder = TRUE;

$db['live'] = array(
	'dsn'	=> '',
	'hostname' => 'localhost',
	'username' => 'linxdb',
	'password' => 'SecureDB2022@',
	'database' => 'church_members',
	'dbdriver' => 'mysqli',
	'port'=>'3306',
	'dbprefix' => 'ca_',
	'pconnect' => FALSE,
	'db_debug' => (ENVIRONMENT !== 'production'),
	'cache_on' => FALSE,
	'cachedir' => '',
	'char_set' => 'utf8mb4',
	'dbcollat' => 'utf8mb4_unicode_ci',
	'swap_pre' => '',
	'encrypt' => FALSE,
	'compress' => FALSE,
	'stricton' => FALSE,
	'failover' => array(),
	'save_queries' => TRUE
);

$db['local'] = array(
	'dsn'	=> '',
	'hostname' => 'localhost',
	'username' => 'root',
	'password' => 'DMUserP@1',
	'database' => 'mychurchalat_members',
	'dbdriver' => 'mysqli',
	// 'port'=>'3308',
	'dbprefix' => 'ca_',
	'pconnect' => FALSE,
	'db_debug' => (ENVIRONMENT !== 'production'),
	'cache_on' => FALSE,
	'cachedir' => '',
	'char_set' => 'utf8mb4',
	'dbcollat' => 'utf8mb4_unicode_ci',
	'swap_pre' => '',
	'encrypt' => FALSE,
	'compress' => FALSE,
	'stricton' => FALSE,
	'failover' => array(),
	'save_queries' => TRUE
);
