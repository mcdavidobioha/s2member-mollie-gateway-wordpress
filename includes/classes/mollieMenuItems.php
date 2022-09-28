<?php
namespace MolliePayment;

if (!class_exists("mollieMenuItems")) {
	class mollieMenuItems {

		/**
		 * Add the pages for this Payment Gateway.
		 *
		 * @package s2Member\Menu_Pages
		 * @since 140617
		 *
		 * @attaches-to ``add_filter('ws_plugin__s2member_during_add_admin_options_add_divider_3');``
		 *
		 * @param bool  $add_divider Expects a boolean value, passed through by the Filter.
		 * @param array $vars Expects an array of defined variables passed through by the Filter.
		 *
		 * @return bool Passes back the original value of ``$add_divider``.
		 */
		public static function mollie_payment_menu($add_divider = TRUE, $vars = array()) {
			add_submenu_page($vars["menu"], "", '<span style="display:block; margin:1px 0 1px -5px; padding:0; height:1px; line-height:1px; background:#CCCCCC;"></span>', "create_users", "#");

			/*
			 * Mollie Options
			 * */
			add_submenu_page($vars["menu"], "s2Member Mollie Options", "Mollie Options", "create_users", "ws-plugin--s2member-pro-mollie-options", "\MolliePayment\classes\molliePagesLoader::mollie_option_page");

			/*
			 * Mollie Forms
			 * */
			add_submenu_page($vars["menu"], "s2Member Mollie Forms", "Mollie Forms", "create_users", "ws-plugin--s2member-pro-mollie-forms", "\MolliePayment\classes\molliePagesLoader::mollie_forms_page");

			return $add_divider; // Now add the divider.
		}
	}

}
