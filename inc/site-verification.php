<?php
/**
 * Google site verification tag.
 *
 * Google Merchant Center checks this tag to confirm we own the store. It used
 * to be printed by the Google for WooCommerce plugin; keep it here so the
 * verification does not depend on that plugin.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_head', 'nss_google_site_verification', 1 );
function nss_google_site_verification() {
    echo '<meta name="google-site-verification" content="bViPL7VtUGNqzjd7JEPUmb_TRxOgeQP03MGv_QnHLH4" />' . "\n";
}
