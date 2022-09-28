<?php

namespace MolliePayment\classes;

use c_ws_plugin__s2member_pro_gateways;

class mollieEnable {

	public static function add_mollie_gateway($arr=null){
		$gateways = array(
			'mollie' => '<strong>Mollie Payment Gateway</strong> <em>(w/ Pro-Forms)</em><br /><span style="font-size:80%;">&uarr; supports Buy Now &amp; Recurring Products.</span>',
		);
		return array_merge($arr,$gateways);
	}

	public static function enable_mollie($gateways){
		$others = array('mollie' => 'Mollie (code: mollie)');
		return array_unique(array_merge((array)$gateways, $others));
	}

	public static function find_mollie(){

		    $gateway = 'mollie';
			if(in_array($gateway, $GLOBALS['WS_PLUGIN__']['s2member']['o']['pro_gateways_enabled'])) {
				include_once MOLLIE_PAYMENT_DIR . "includes/templates/separates/mollie-hooks.inc.php";
				include_once MOLLIE_PAYMENT_DIR . "includes/templates/separates/mollie-funcs.inc.php";
				include_once MOLLIE_PAYMENT_DIR . "includes/templates/separates/mollie-codes.inc.php";
			}

		if(!$GLOBALS['WS_PLUGIN__']['s2member']['o']['pro_gateways_seen'])
			add_action('admin_init', 'c_ws_plugin__s2member_pro_gateways::maybe_draw_attention_to_gateways');


}
	/**
	 * Configures default options array for s2Member Pro.
	 *
	 * **WARNING:** This is a system configuration function, please DO NOT EDIT this function directly.
	 *   Instead, use the plugin options panel in WordPress to override these settings.
	 *
	 * @package s2Member
	 * @since 1.0
	 *
	 * @param array $pro_default_options Expects an array of default options passed in by the Filter.
	 *
	 * @return array Merged with default options from the s2Member Framework.
	 *   All Pro options should be prefixed with `pro_`.
	 */
 public static function add_mollie_pro($pro_default_options=array()){
	 $mollie_default_options = array( // Defaults for the Pro Add-on.

		 'pro_mollie_api_secret_key'          => '', 'pro_mollie_partner_id' => '','pro_mollie_profile_id' => '', 'pro_mollie_sandbox' => '0',
		 'pro_mollie_api_statement_description'    => '', // Use a specific statement descrption that is unique to this WP installation?
		 'pro_mollie_api_validate_zipcode'         => '0', // Validate a customer's zipcode?
		 'pro_mollie_api_billing_address'          => '0', // Collect a customer's billing address also?
		 'pro_mollie_api_shipping_address'         => '0', // Collect a customer's shipping address also?
		 'pro_mollie_api_allow_remember_me'        => '1', // Offer to remember a customer?
		 'pro_mollie_api_reject_prepaid'           => '0', // Reject prepaid card types?

	 );

	 return array_merge($pro_default_options,$mollie_default_options);
 }
	public static function mollie_options_before_checksum(&$options=array())
	{
		$mollie_default_options = mollieEnable::add_mollie_pro();

		foreach($options as $key => &$value /*  */)
		{
			if(isset($mollie_default_options[$key]) || preg_match('/^pro_/', $key))
			{
				if(preg_match('/^pro_mollie_api_(?:secret_key|partner_id|profile_id|statement_description)$/', $key) && (!is_string($value) || !strlen($value)))
					$value = $mollie_default_options[$key];
				else if(preg_match('/^pro_mollie_api_(?:validate_zipcode|billing_address|shipping_address|allow_remember_me|reject_prepaid)$/', $key) && (!is_string($value) || !is_numeric($value)))
					$value = $mollie_default_options[$key];
				else if(preg_match('/^pro_mollie_sandbox$/', $key) && (!is_string($value) || !is_numeric($value)))
					$value = $mollie_default_options[$key];

			}
		}
		return $options; // $GLOBALS['WS_PLUGIN__']['s2member']['o'] by reference.

	}


}

