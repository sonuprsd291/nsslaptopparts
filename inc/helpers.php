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

/* Plain text of a description, with list items and headings kept as sentences. */
function nss_plain_text( $html ) {
    $t = preg_replace( '#(?<=[\w)])\s*</(?:li|h\d)>#i', '. ', (string) $html );
    $t = preg_replace( '#</(?:p|li|h\d|div|tr|td)>|<br[^>]*>#i', ' ', (string) $t );
    return trim( (string) preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) $t ), ENT_QUOTES, 'UTF-8' ) ) );
}

function nss_service_faqs( $product ) {
    if ( ! $product instanceof WC_Product ) return array();
    $phone = function_exists( 'nss_pp_facts' ) ? nss_pp_facts()['phone_display'] : '+91 97113 08884';
    $cities = function_exists( 'nss_pp_cities_text' ) ? nss_pp_cities_text() : 'our branch cities';
    $brand = function_exists( 'nss_get_product_brand' ) ? nss_get_product_brand( $product ) : '';
    $label = function_exists( 'nss_pp_service_label' ) ? strtolower( nss_pp_service_label( $product->get_name(), $brand ) ) : 'repair';
    $warranty = function_exists( 'nss_pp_warranty' ) ? nss_pp_warranty( $product ) : '';
    $price = '' !== $product->get_price()
        ? html_entity_decode( wp_strip_all_tags( wc_price( wc_get_price_to_display( $product ) ) ), ENT_QUOTES, 'UTF-8' )
        : '';
    $named = function_exists( 'nss_pl_repair_of' ) ? nss_pl_repair_of( $product ) : null;
    $what  = $named ? $named['phrase'] : trim( $brand . ' laptop ' . $label ) . ' repair';
    $first = $named ? nss_pf_repair_faqs( $named + array( 'id' => (int) $product->get_id() ), $price ) : array();
    if ( ! $first ) $first = array(
        array( 'q' => 'How much does ' . $what . ' cost?',
            'a' => ( $price ? 'It starts at ' . $price . '. ' : '' ) . 'The final price depends on your exact model and the part needed. A technician checks your laptop and confirms the price with you before starting work.' ),
    );
    return array_merge( $first, array(
        array( 'q' => 'How do I book the repair?',
            'a' => 'Send your laptop model and the problem on WhatsApp or call ' . $phone . '. We will arrange a pickup or you can visit your nearest NSS branch.' ),
        array( 'q' => 'Do you offer doorstep pickup?',
            'a' => function_exists( 'nss_sc_pickup_answer' ) ? nss_sc_pickup_answer() : 'Yes. We offer doorstep pickup and drop in ' . $cities . '.' ),
        array( 'q' => 'How long will the repair take?',
            'a' => 'It depends on the fault and whether the part is in stock. We tell you the expected time when we confirm your price.' ),
        array( 'q' => 'Is there a warranty on the repair?',
            'a' => $warranty ? 'Yes. This repair comes with ' . $warranty . ' warranty.' : 'Warranty depends on the part used. We confirm it along with your price, before the repair starts.' ),
    ) );
}
