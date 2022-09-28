<?php

namespace MolliePayment\classes;

use c_ws_plugin__s2member_admin_notices;
use c_ws_plugin__s2member_menu_pages;
use c_ws_plugin__s2member_utilities;
use c_ws_plugin__s2member_utils_dirs;;
use MolliePayment\mollieSDK\mollieSettings;
use MolliePayment\mollieSDK\mollieResponses;

if (!class_exists('molliePagesLoader')) {
	class molliePagesLoader {
		public static function mollie_option_page() {
			c_ws_plugin__s2member_menu_pages::update_all_options(); // Updates options.

			$logs_dir = $GLOBALS['WS_PLUGIN__']['s2member']['c']['logs_dir'];

			if ( ! is_dir( $logs_dir ) && is_writable( dirname( c_ws_plugin__s2member_utils_dirs::strip_dir_app_data( $logs_dir ) ) ) ) {
				mkdir( $logs_dir, 0777, true ) . clearstatcache();
			}

			$htaccess          = $GLOBALS['WS_PLUGIN__']['s2member']['c']['logs_dir'] . '/.htaccess';
			$htaccess_contents = trim( c_ws_plugin__s2member_utilities::evl( file_get_contents( $GLOBALS['WS_PLUGIN__']['s2member']['c']['logs_dir_htaccess'] ) ) );

			if ( is_dir( $logs_dir ) && is_writable( $logs_dir ) && ! file_exists( $htaccess ) ) {
				file_put_contents( $htaccess, $htaccess_contents ) . clearstatcache();
			}

			if ( $GLOBALS['WS_PLUGIN__']['s2member']['o']['gateway_debug_logs'] ) // Logging enabled?
			{
				if ( ! is_dir( $logs_dir ) ) // If the security-enabled logs directory does not exist yet.
				{
					c_ws_plugin__s2member_admin_notices::display_admin_notice( 'The security-enabled logs directory (<code>' . esc_html( c_ws_plugin__s2member_utils_dirs::doc_root_path( $logs_dir ) ) . '</code>) does not exist. Please create this directory manually &amp; make it writable (chmod 777).', true );
				} else if ( ! is_writable( $logs_dir ) ) // If the logs directory is not writable yet.
				{
					c_ws_plugin__s2member_admin_notices::display_admin_notice( 'Permissions error. The security-enabled logs directory (<code>' . esc_html( c_ws_plugin__s2member_utils_dirs::doc_root_path( $logs_dir ) ) . '</code>) is not writable. Please make this directory writable (chmod 777).', true );
				}

				if ( ! file_exists( $htaccess ) ) // If the .htaccess file has not been created yet.
				{
					c_ws_plugin__s2member_admin_notices::display_admin_notice( 'The .htaccess protection file (<code>' . esc_html( c_ws_plugin__s2member_utils_dirs::doc_root_path( $htaccess ) ) . '</code>) does not exist. Please create this file manually. Inside your .htaccess file, add this:<br /><pre>' . esc_html( $htaccess_contents ) . '</pre>', true );
				} else if ( ! preg_match( '/deny from all/i', file_get_contents( $htaccess ) ) ) // Else if the .htaccess file does not offer the required protection.
				{
					c_ws_plugin__s2member_admin_notices::display_admin_notice( 'Unprotected. The .htaccess protection file (<code>' . esc_html( c_ws_plugin__s2member_utils_dirs::doc_root_path( $htaccess ) ) . '</code>) does not contain <code>deny from all</code>. Inside your .htaccess file, add this:<br /><pre>' . esc_html( $htaccess_contents ) . '</pre>', true );
				}
			}

			include_once MOLLIE_PAYMENT_DIR . 'includes/templates/pages/mollieOptions.php';
		}

		/**
		 * Builds the Forms page for this Payment Gateway.
		 *
		 * @package s2Member\Menu_Pages
		 * @since 140617
		 */
		public static function mollie_forms_page()
		{
			if(mollieResponses::mollie_form_api_validation_errors()) // Report error if Stripe Options are not yet configured.
				c_ws_plugin__s2member_admin_notices::display_admin_notice('Please configure <strong>s2Member → Mollie Options</strong> first. Once all of your Mollie Options are configured, return to this page &amp; generate your Mollie Form(s).', TRUE);

			include_once MOLLIE_PAYMENT_DIR.'includes/templates/pages/mollieForms.php';
		}
	}

}

