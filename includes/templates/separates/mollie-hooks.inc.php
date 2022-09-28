<?php

if (!defined('WPINC')) { // MUST have.
    exit('Do not access this file directly.');
}
/*
Add the plugin Actions/Filters here.
*/
/*
 * Call Filters
 * */
add_filter('ws_plugin__s2member_during_add_admin_options_add_divider_3', '\MolliePayment\mollieMenuItems::mollie_payment_menu', 10, 2);



/*
 *Actions
 * */
add_action('init', '\MolliePayment\classes\mollieNotify::mollie_notify', 4);
add_action('init', '\MolliePayment\classes\mollieUpdate::mollie_update');
add_action('init', '\MolliePayment\classes\mollieCheckoutIn::mollie_checkout');
add_action('init', '\MolliePayment\classes\mollieSpCheckout::mollie_sp_checkout');
add_action('init', '\MolliePayment\classes\mollieRegistration::stripe_registration');
add_action('init', '\MolliePayment\classes\mollieCancellation::mollie_cancellation');
add_filter('ws_plugin__s2member_during_constants_c', '\MolliePayment\classes\mollieConstants::mollie_constants', 10, 2);
add_action('wp_ajax_ws_plugin__s2member_pro_mollie_ajax_tax', '\MolliePayment\mollieSDK\mollieUtilities::mollie_ajax_tax()');
add_action('wp_ajax_nopriv_ws_plugin__s2member_pro_mollie_ajax_tax', '\MolliePayment\mollieSDK\mollieUtilities::mollie_ajax_tax()');
//Process payement
$msdk = new \MolliePayment\mollieSDK\mollieUtilities();

add_action('wp_ajax_mollieCheckout_ajax', [$msdk,'mollieCheckout']);
add_action('wp_ajax_nopriv_mollieCheckout_ajax',[$msdk,'mollieCheckout']);

add_action('ws_plugin__s2member_during_css', '\MolliePayment\classes\mollieCssJs::mollie_css');
add_action('ws_plugin__s2member_during_js_w_globals', '\MolliePayment\classes\mollieCssJs::mollie_js_w_globals');
add_action('ws_plugin__s2member_during_menu_pages_js', '\MolliePayment\classes\mollieAdminCssJs::mollie_menu_pages_js');
add_filter('ws_plugin__s2member_check_force_ssl', '\MolliePayment\classes\mollieSSL::mollie_form_auto_force_ssl', 10, 2);
add_filter('ws_plugin__s2member_pro_available_gateways', '\MolliePayment\classes\mollieEnable::add_mollie_gateway', 9, 2);
add_filter('ws_plugin__s2member_pro_profile_subscr_gateways', '\MolliePayment\classes\mollieEnable::enable_mollie',11);
add_action('ws_plugin__s2member_after_loaded','\MolliePayment\classes\mollieEnable::find_mollie',99);
add_action('init','\MolliePayment\classes\mollieCheckoutIn::after_payment_checkout',99);
add_filter('ws_plugin__s2member_default_options', '\MolliePayment\classes\mollieEnable::add_mollie_pro',9);
add_filter('ws_plugin__s2member_options_before_checksum', '\MolliePayment\classes\mollieEnable::mollie_options_before_checksum',99,1);


