<?php
// @codingStandardsIgnoreFile
if(!defined('WPINC')) // MUST have WordPress.
	exit("Do not access this file directly.");
?>

<div id="s2member-pro-mollie-form-billing-method-section" class="s2member-pro-mollie-form-section s2member-pro-mollie-form-billing-method-section">
    <div id="s2member-pro-mollie-form-billing-method-section-title" class="s2member-pro-mollie-form-section-title s2member-pro-mollie-form-billing-method-section-title" style="padding: 20px;">
		<?php echo _x("Billing Method", "s2member-front", "s2member"); ?>
    </div>
    <label for="s2member-pro-mollie-form-card-element" id="s2member-pro-mollie-form-card-element-label" class="s2member-pro-mollie-form-card-element-label">
		<?php echo _x("Checkout By Mollie", "s2member-front", "s2member"); ?>
    </label>

    <div class="mollie-image"></div>

    <!-- Used to display Element errors. -->
    <div id="s2member-pro-mollie-form-card-errors" role="alert"></div>

    <!-- Update with IDs -->
    <input type="hidden" id="s2member-pro-mollie-form-pm-id" name="mollie_pm_id" value="" />
    <input type="hidden" id="s2member-pro-mollie-form-pi-id" name="mollie_pi_id" value="" />
    <input type="hidden" id="s2member-pro-mollie-form-seti-id" name="mollie_seti_id" value="" />
    <input type="hidden" id="s2member-pro-mollie-form-sub-id" name="mollie_sub_id" value="%%sub_id%%" />
    <input type="hidden" id="s2member-pro-mollie-form-pi-secret" name="mollie_pi_secret" value="%%pi_secret%%" />
    <input type="hidden" id="s2member-pro-mollie-form-seti-secret" name="mollie_seti_secret" value="%%seti_secret%%" />

    <div id="s2member-pro-mollie-checkout-form-source-token-summary" class="s2member-pro-mollie-form-source-token-summary s2member-pro-mollie-checkout-form-source-token-summary">
        <!--%%source_token_summary%%-->
    </div>
    <div style="clear:both;"></div>
</div>

<style>
    ."s2member-pro-mollie-form-billing-element {border: 1px solid #b6b6b3; border-radius: 4px; padding: 10px 13px; display:flex; justify-content:space-between; align-items: center; }
    .s2member-pro-mollie-form-card-errors {color: #eb1c26; margin-bottom: 20px;}
    .s2member-pro-mollie-form-disabled {opacity: .5;}
</style>

