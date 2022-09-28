<?php
// @codingStandardsIgnoreFile
if(!defined('WPINC')) // MUST have WordPress.
	exit("Do not access this file directly.");
?>

<div id="s2member-pro-mollie-form-billing-method-section" class="s2member-pro-mollie-form-section s2member-pro-mollie-form-billing-method-section">
    <div id="s2member-pro-mollie-form-billing-method-section-title" class="s2member-pro-mollie-form-section-title s2member-pro-mollie-form-billing-method-section-title">
		<?php echo _x("Billing Method", "s2member-front", "s2member"); ?>
    </div>
    <label for="s2member-pro-mollie-form-card-element" id="s2member-pro-mollie-form-card-element-label" class="s2member-pro-mollie-form-card-element-label">
		<?php echo _x("Credit or Debit Card By Mollie", "s2member-front", "s2member"); ?>
    </label>
    <div class="s2member-pro-mollie-form-card-element-wrapper" style="margin-top: 20px;">

        <!--- cardholder Name -->
        <label for="mollie-card-name" id="s2member-pro-mollie-form-card-element-label" class="s2member-pro-mollie-form-card-element-label">
			<?php echo _x("Card Holder *", "s2member-front", "s2member"); ?>
        </label>
        <div class="mollie-card-name s2member-pro-mollie-form-card-element" id="mollie-card-name" name="mollie-card-name"></div>
        <div id="card-holder-error" class="s2member-pro-mollie-form-card-errors" role="alert"></div>
        <!---Card Number -->
        <label for="s2member-pro-mollie-form-card-element" id="s2member-pro-mollie-form-card-element-label" class="s2member-pro-mollie-form-card-element-label">
			<?php echo _x("Card Number *", "s2member-front", "s2member"); ?>
        </label>
        <div class="mollie-card-number s2member-pro-mollie-form-card-element" id="mollie-card-number" name="mollie-card-number"></div>
        <div id="card-number-error" class="s2member-pro-mollie-form-card-errors" role="alert"></div>
        <!---Card Expiry -->
        <label for="s2member-pro-mollie-form-card-element" id="s2member-pro-mollie-form-card-element-label" class="s2member-pro-mollie-form-card-element-label">
			<?php echo _x("Expiry Date *", "s2member-front", "s2member"); ?>
        </label>
        <div class="mollie-card-expiry s2member-pro-mollie-form-card-element" id="mollie-card-expiry" name="mollie-card-expiry"></div>
        <div id="expiry-date-error" class="s2member-pro-mollie-form-card-errors" role="alert"></div>

        <!---Card CVV -->
        <label for="s2member-pro-mollie-form-card-element" id="s2member-pro-mollie-form-card-element-label" class="s2member-pro-mollie-form-card-element-label">
			<?php echo _x("CVV *", "s2member-front", "s2member"); ?>
        </label>
        <div class="mollie-card-cvv s2member-pro-mollie-form-card-element" id="mollie-card-cvv" name="mollie-card-cvv"></div>
        <div id="verification-code-error" class="s2member-pro-mollie-form-card-errors" role="alert"></div>
        <!-- A mollie Element will be inserted here. -->
    </div>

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
    .s2member-pro-mollie-form-card-element {border: 1px solid #b6b6b3; border-radius: 4px; padding: 10px 13px; }
    .s2member-pro-mollie-form-card-errors {color: #eb1c26; margin-bottom: 20px;}
    .s2member-pro-mollie-form-disabled {opacity: .5;}
</style>