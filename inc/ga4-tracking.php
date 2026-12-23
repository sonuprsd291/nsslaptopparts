<?php
/**
 * GA4 tag and conversion events.
 *
 * Events: generate_lead (enquiry forms), whatsapp_click, call_click and
 * purchase. js/nss-ga4.js sends the first three; purchase data is printed on
 * the order received page.
 *
 * Customer details are only ever sent through Google's user_data field, as
 * SHA-256 hashes (names, email, phone). They are never put in event
 * parameters or URLs, which Google's policy does not allow.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function nss_ga4_id() {
    $id = (string) apply_filters( 'nss_ga4_measurement_id', 'G-6PQ9KJQV75' );
    return preg_match( '/^G-[A-Z0-9]+$/', $id ) ? $id : '';
}

/* Shop staff are left out so their own visits do not skew the numbers. */
function nss_ga4_enabled() {
    if ( is_admin() || '' === nss_ga4_id() ) return false;
    if ( function_exists( 'is_preview' ) && is_preview() ) return false;
    return ! ( current_user_can( 'edit_posts' ) || current_user_can( 'manage_woocommerce' ) );
}

/* =====================================================
   CUSTOMER DATA (hashed)
   ===================================================== */
function nss_ga4_hash( $value ) {
    $value = trim( (string) $value );
    $value = function_exists( 'mb_strtolower' ) ? mb_strtolower( $value, 'UTF-8' ) : strtolower( $value );
    return '' === $value ? '' : hash( 'sha256', $value );
}

/* Phone in E.164. Numbers without a country code are Indian mobiles. */
function nss_ga4_phone( $phone, $country = 'IN' ) {
    $raw = trim( (string) $phone );
    $d   = preg_replace( '/\D+/', '', $raw );
    if ( '' !== $raw && '+' === $raw[0] ) return strlen( $d ) >= 11 && strlen( $d ) <= 15 ? '+' . $d : '';
    if ( '' !== $country && 'IN' !== $country ) return '';
    $d = preg_replace( '/^(?:0091|91(?=\d{10}$)|0(?=\d{10}$))/', '', $d );
    return preg_match( '/^[6-9]\d{9}$/', $d ) ? '+91' . $d : '';
}

/* $c: email, phone, first_name, last_name, city, region, postal_code, country */
function nss_ga4_user_data( $c ) {
    $c += array( 'email' => '', 'phone' => '', 'first_name' => '', 'last_name' => '', 'city' => '', 'region' => '', 'postal_code' => '', 'country' => '' );
    $country = strtoupper( trim( (string) $c['country'] ) );
    $out = array();
    if ( false !== strpos( (string) $c['email'], '@' ) ) $out['sha256_email_address'] = nss_ga4_hash( $c['email'] );
    $phone = nss_ga4_phone( $c['phone'], $country );
    if ( '' !== $phone ) $out['sha256_phone_number'] = nss_ga4_hash( $phone );
    $address = array_filter( array(
        'sha256_first_name' => nss_ga4_hash( $c['first_name'] ),
        'sha256_last_name'  => nss_ga4_hash( $c['last_name'] ),
        'city'              => trim( (string) $c['city'] ),
        'region'            => trim( (string) $c['region'] ),
        'postal_code'       => trim( (string) $c['postal_code'] ),
        'country'           => $country,
    ), 'strlen' );
    if ( isset( $address['sha256_first_name'] ) || isset( $address['postal_code'] ) ) $out['address'] = $address;
    return $out;
}

function nss_ga4_order_user_data( $order ) {
    return nss_ga4_user_data( array(
        'email'       => $order->get_billing_email(),
        'phone'       => $order->get_billing_phone(),
        'first_name'  => $order->get_billing_first_name(),
        'last_name'   => $order->get_billing_last_name(),
        'city'        => $order->get_billing_city(),
        'region'      => $order->get_billing_state(),
        'postal_code' => $order->get_billing_postcode(),
        'country'     => $order->get_billing_country(),
    ) );
}

function nss_ga4_account_user_data() {
    if ( ! is_user_logged_in() ) return array();
    $u = wp_get_current_user();
    $m = function ( $key ) use ( $u ) { return (string) get_user_meta( $u->ID, $key, true ); };
    return nss_ga4_user_data( array(
        'email'       => $u->user_email,
        'phone'       => $m( 'billing_phone' ),
        'first_name'  => $m( 'billing_first_name' ) ?: $u->first_name,
        'last_name'   => $m( 'billing_last_name' ) ?: $u->last_name,
        'city'        => $m( 'billing_city' ),
        'region'      => $m( 'billing_state' ),
        'postal_code' => $m( 'billing_postcode' ),
        'country'     => $m( 'billing_country' ),
    ) );
}

/* =====================================================
   PURCHASE
   ===================================================== */
/* The order on the order received page, only when the order key matches. */
function nss_ga4_received_order() {
    if ( ! function_exists( 'is_order_received_page' ) || ! is_order_received_page() ) return null;
    $id    = absint( get_query_var( 'order-received' ) );
    $order = $id ? wc_get_order( $id ) : null;
    $key   = isset( $_GET['key'] ) ? sanitize_text_field( wp_unslash( $_GET['key'] ) ) : '';
    if ( ! $order || '' === $key || ! hash_equals( (string) $order->get_order_key(), $key ) ) return null;
    /* Unpaid, failed and cancelled orders are not sales. Paid orders are "processing". */
    return $order->has_status( array( 'processing', 'on-hold', 'completed' ) ) ? $order : null;
}

function nss_ga4_purchase( $order ) {
    $items = array();
    $value = 0;
    foreach ( $order->get_items() as $item ) {
        $qty   = max( 1, (int) $item->get_quantity() );
        $total = (float) $item->get_total(); /* after discounts, before tax */
        $value += $total;
        $product = $item->get_product();
        $row = array(
            'item_id'   => (string) ( $item->get_variation_id() ?: $item->get_product_id() ),
            'item_name' => wp_strip_all_tags( $item->get_name() ),
            'price'     => round( $total / $qty, 2 ),
            'quantity'  => $qty,
        );
        if ( $product && function_exists( 'nss_pp_type' ) ) $row['item_category'] = nss_pp_type( $product );
        $items[] = $row;
    }
    return array(
        'transaction_id' => (string) $order->get_order_number(),
        'value'          => round( $value, 2 ),
        'currency'       => $order->get_currency(),
        'tax'            => round( (float) $order->get_total_tax(), 2 ),
        'shipping'       => round( (float) $order->get_shipping_total(), 2 ),
        'coupon'         => implode( ',', $order->get_coupon_codes() ),
        'payment_type'   => (string) $order->get_payment_method(),
        'items'          => $items,
    );
}

/* =====================================================
   FORM LEADS
   Gravity Forms confirms a saved entry by setting a short-lived cookie, which
   the browser turns into one generate_lead event. This works for on-page
   messages and for redirects, and never counts failed or spam submissions.
   ===================================================== */
add_action( 'gform_after_submission', 'nss_ga4_form_saved', 10, 2 );
function nss_ga4_form_saved( $entry, $form ) {
    if ( headers_sent() || empty( $entry['id'] ) ) return;
    if ( isset( $entry['status'] ) && 'spam' === $entry['status'] ) return;
    setcookie( 'nss_ga4_lead', (int) $form['id'] . '.' . (int) $entry['id'], array(
        'expires'  => time() + 600,
        'path'     => '/',
        'secure'   => is_ssl(),
        'samesite' => 'Lax',
    ) );
}

/* =====================================================
   OUTPUT
   ===================================================== */
/* Non-personal details about the page, added to each conversion event. */
function nss_ga4_page() {
    $page = array( 'page_type' => 'other' );
    if ( function_exists( 'nss_is_product' ) && nss_is_product() ) {
        $page['page_type'] = 'product';
        $p = nss_get_current_product();
        if ( $p ) {
            $page['page_type']    = function_exists( 'nss_pp_type' ) ? 'product_' . nss_pp_type( $p ) : 'product';
            $page['product_id']   = (string) $p->get_id();
            $page['product_name'] = wp_strip_all_tags( $p->get_name() );
            if ( (float) $p->get_price() > 0 ) $page['product_price'] = (float) $p->get_price();
        }
    } elseif ( is_front_page() ) {
        $page['page_type'] = 'home';
    } elseif ( function_exists( 'is_cart' ) && is_cart() ) {
        $page['page_type'] = 'cart';
    } elseif ( function_exists( 'is_order_received_page' ) && is_order_received_page() ) {
        $page['page_type'] = 'order_received';
    } elseif ( function_exists( 'is_checkout' ) && is_checkout() ) {
        $page['page_type'] = 'checkout';
    } elseif ( function_exists( 'is_product_category' ) && ( is_product_category() || is_shop() ) ) {
        $page['page_type'] = 'category';
    } elseif ( is_page() ) {
        $page['page_type'] = 'page';
    }
    return $page;
}

function nss_ga4_config() {
    $config = array( 'id' => nss_ga4_id(), 'page' => nss_ga4_page() );
    $order  = nss_ga4_received_order();
    if ( $order ) {
        $config['purchase'] = nss_ga4_purchase( $order );
        $config['user']     = nss_ga4_order_user_data( $order );
    } else {
        $user = nss_ga4_account_user_data();
        if ( $user ) $config['user'] = $user;
    }
    return $config;
}

add_action( 'wp_enqueue_scripts', 'nss_ga4_enqueue', 5 );
function nss_ga4_enqueue() {
    if ( ! nss_ga4_enabled() ) return;
    wp_enqueue_script( 'nss-ga4', get_stylesheet_directory_uri() . '/js/nss-ga4.js', array(), wp_get_theme()->get( 'Version' ), false );
    wp_add_inline_script( 'nss-ga4', 'window.nssGa4=' . wp_json_encode( nss_ga4_config(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ) . ';', 'before' );
}
