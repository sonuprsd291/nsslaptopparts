<?php
/** Shared product and site data, safe before the WooCommerce loop starts. */
if ( ! defined( 'ABSPATH' ) ) exit;

function nss_is_product() {
    return function_exists( 'is_product' ) && is_product();
}

function nss_is_shop() {
    return function_exists( 'is_shop' ) && is_shop();
}

function nss_is_product_category() {
    return function_exists( 'is_product_category' ) && is_product_category();
}

function nss_get_current_product() {
    if ( ! function_exists( 'wc_get_product' ) ) return false;
    // In wp_head, the global product can still be a WP_Post or unset.
    if ( nss_is_product() ) {
        $current = wc_get_product( get_queried_object_id() );
        return $current instanceof WC_Product ? $current : false;
    }
    return isset( $GLOBALS['product'] ) && $GLOBALS['product'] instanceof WC_Product
        ? $GLOBALS['product'] : false;
}

function nss_logo_url() {
    $logo = wp_get_attachment_image_url( (int) get_theme_mod( 'custom_logo' ), 'full' );
    // Existing NSS logo verified in the live site's header, not a missing theme asset.
    return $logo ?: content_url( '/uploads/2023/10/nss-logo-new.png' );
}

function nss_service_faqs( $product ) {
    if ( ! $product instanceof WC_Product ) return array();
    $part = nss_get_part_type( $product->get_name() );
    $price = $product->get_price();
    $price_text = '' !== $price
        ? html_entity_decode( wp_strip_all_tags( wc_price( wc_get_price_to_display( $product ) ) ), ENT_QUOTES, 'UTF-8' )
        : 'available on request';
    return array(
        array( 'q' => 'How much does this ' . $part . ' repair cost?',
            'a' => 'The listed price is ' . $price_text . '. Contact us with your exact laptop model to confirm compatibility, parts availability, and the final service quote.' ),
        array( 'q' => 'How do I arrange a repair?',
            'a' => 'Contact NSS Laptop Parts on +91 9560998071 or use the repair enquiry link on this page. Share your laptop model and describe the problem.' ),
        array( 'q' => 'How long will the repair take?',
            'a' => 'Turnaround depends on diagnosis and parts availability. Our support team will confirm the estimated completion time before you book.' ),
        array( 'q' => 'What warranty applies?',
            'a' => 'Warranty coverage depends on the part and service. Please confirm the applicable warranty with our support team before booking.' ),
        array( 'q' => 'Is pickup available in my location?',
            'a' => 'Share your postcode with our support team to confirm service coverage, pickup availability, and any delivery charges.' ),
    );
}
