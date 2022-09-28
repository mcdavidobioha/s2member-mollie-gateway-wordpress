<?php
namespace MolliePayment\classes;

if(!defined('WPINC')) // MUST have WordPress.
	exit('Do not access this file directly.');

if(!class_exists('mollieCancellation'))
{
	/**
	 * Stripe Cancellation Form handler.
	 *
	 * @package s2Member\Stripe
	 * @since 140617
	 */
	class mollieCancellation
	{
		/**
		 * Handles processing of Pro-Form cancellations.
		 *
		 * @package s2Member\Stripe
		 * @since 140617
		 *
		 * @attaches-to ``add_action('init');``
		 */
		public static function mollie_cancellation()
		{
			if(!empty($_POST['s2member_pro_mollie_cancellation']))
				mollieCancellationIn::mollie_cancellation();
		}
	}
}
