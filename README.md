# s2Member Mollie Payment Gateway

A WordPress plugin that adds [Mollie](https://www.mollie.com/) as a payment gateway for **s2Member Pro**, so membership sites can take payments through Mollie checkout.

> **Status:** legacy code, published as-is. It targets the Mollie PHP API v2 and the s2Member Pro of its time, and has not been maintained against current versions. Test on a staging site (use the Mollie sandbox option) before using it with real payments.

## What it does

- Registers Mollie as a selectable gateway in s2Member Pro's gateway settings.
- Adds Mollie options to the Pro add-on: API key, partner ID, profile ID, sandbox mode, statement description, ZIP validation and billing/shipping address collection.
- Handles checkout, specific-post/"Sp" checkout, registration, subscription update and cancellation flows.
- Receives Mollie notifications through an s2Member notify endpoint (`s2member_pro_mollie_notify`).

## Requirements

- WordPress with **s2Member Pro** installed and active
- PHP with Composer for installing dependencies
- A Mollie account and API key
- [`mollie/mollie-api-php`](https://github.com/mollie/mollie-api-php) `^2.0` (installed via Composer, and already present in `vendor/`)

## Installation

1. Copy this folder to `wp-content/plugins/s2member-mollie-gateway/`.
2. If `vendor/` is missing, run `composer install` inside the folder.
3. Activate **S2 Member Mollie Payment Gateway** in the WordPress admin.
4. Open the s2Member Pro gateway settings, choose Mollie and enter your API key. Turn on sandbox mode while testing.

## Layout

| Path | Purpose |
| --- | --- |
| `functions.php` | Plugin header, constants and hook wiring |
| `includes/classes/` | Gateway classes: enable, checkout, registration, update, cancellation, notify, SSL, menu items and assets |
| `includes/txt/iso-3166-1.txt` | Country list |
| `composer.json` | Dependencies and autoloading |

## License

`composer.json` declares MIT. The plugin header does not name a specific license, so confirm the intended license before reusing the code.
