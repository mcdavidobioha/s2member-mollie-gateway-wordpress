<?php

/*
Plugin Name: S2 Member Mollie Payment Gateway
Plugin URI: https://yoodule.com
Description: Mollie Payment Gateway for S2 Member Pro.
Version: 1.0
Author: Sunday Johnson
Author URI: https://yoodule.com
License: A "Slug" license name e.g. GPL2
text-domain: mollie-payment
*/
if(!defined('WPINC')) // MUST have WordPress.
	exit ('Do not access this file directly.');


/*
 * Define directories
 * */
define('MOLLIE_PAYMENT_DIR', plugin_dir_path(__FILE__));
define('S2_MEMBER_DIR', WP_PLUGIN_DIR.'s2member/');
define('S2_MEMBER_PRO_DIR',  WP_PLUGIN_DIR . 's2member-pro/');
if (!function_exists('is_plugin_active')) {
	include_once(ABSPATH . 'wp-admin/includes/plugin.php');
}

/*
 * Include S2member classes
 * */
$strings = S2_MEMBER_DIR. 'src/includes/classes/utils-strings.inc.php';
if (file_exists($strings)) {
	include $strings;
}
$utilities = S2_MEMBER_DIR . 'src/includes/classes/utilities.inc.php';
if (file_exists($utilities)) {
	include $utilities;
}
/*
 * Include mollie classes
 * */
require_once MOLLIE_PAYMENT_DIR.'vendor/autoload.php';
require_once MOLLIE_PAYMENT_DIR.'includes/templates/separates/mollie-funcs.inc.php';
require_once MOLLIE_PAYMENT_DIR.'includes/templates/separates/mollie-hooks.inc.php';


