<?php
/**
 * Stock app for the shop manager: https://www.nsslaptopparts.in/stock/
 *
 *  - One phone-first page to find a part, change its stock or price, and add a
 *    new part. It can be put on the phone's home screen and opens like an app.
 *  - An Orders tab shows the website's orders and what is needed to send them.
 *    It only reads: an order's status is changed in WooCommerce.
 *  - It reads and saves WooCommerce products, so the shop, the model check and
 *    the Google feed follow every change. There is no second stock list.
 *  - Who can use it: shop managers, admins, and the "Stock manager" role made
 *    here. A stock manager can use this page and nothing else in WordPress.
 *  - Repair-cost listings are not stock, so they are not shown.
 *  - A removed part goes to the WordPress Trash and can be brought back from here.
 *
 * PHP 7.4 compatible.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! defined( 'NSS_STOCK_PATH' ) ) define( 'NSS_STOCK_PATH', 'stock' );
if ( ! defined( 'NSS_STOCK_PHOTOS' ) ) define( 'NSS_STOCK_PHOTOS', 8 ); /* photos per part */

function nss_stock_url() {
    return home_url( '/' . NSS_STOCK_PATH . '/' );
}

/* =====================================================
   WHO CAN USE IT
   ===================================================== */
add_action( 'init', 'nss_stock_role' );
function nss_stock_role() {
    if ( ! get_role( 'nss_stock_manager' ) ) {
        add_role( 'nss_stock_manager', 'Stock manager', array( 'read' => true, 'nss_manage_stock' => true ) );
    }
}

function nss_stock_can() {
    return current_user_can( 'nss_manage_stock' ) || current_user_can( 'manage_woocommerce' );
}

/* A stock manager who signs in anywhere lands on the stock page. */
add_filter( 'login_redirect', 'nss_stock_login_redirect', 20, 3 );
function nss_stock_login_redirect( $to, $requested, $user ) {
    return $user instanceof WP_User && in_array( 'nss_stock_manager', (array) $user->roles, true ) ? nss_stock_url() : $to;
}

/* =====================================================
   THE PAGE
   Served on wp_loaded, before any redirect, buffer or template of the theme.
   ===================================================== */
add_action( 'wp_loaded', 'nss_stock_maybe_serve', 0 );
function nss_stock_maybe_serve() {
    if ( is_admin() || wp_doing_ajax() ) return;
    $path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
    $base = trim( (string) wp_parse_url( nss_stock_url(), PHP_URL_PATH ), '/' );
    if ( $path === $base . '/app.webmanifest' ) {
        header( 'Content-Type: application/manifest+json; charset=UTF-8' );
        echo wp_json_encode( nss_stock_manifest() );
        exit;
    }
    if ( $path !== $base || ! function_exists( 'wc_get_products' ) ) return;

    if ( ! defined( 'DONOTCACHEPAGE' ) ) define( 'DONOTCACHEPAGE', true );
    nocache_headers();
    status_header( 200 );
    header( 'Content-Type: text/html; charset=UTF-8' );
    header( 'X-LiteSpeed-Cache-Control: no-cache' );
    header( 'X-Robots-Tag: noindex, nofollow' );
    header( 'X-Frame-Options: DENY' );
    require get_stylesheet_directory() . '/templates/stock-app.php';
    exit;
}

/* CSS or JS of the app. The time of the file is in the address, so phones load
   a changed file at once, whatever the theme version is. */
function nss_stock_asset( $file ) {
    return get_stylesheet_directory_uri() . $file . '?ver=' . (int) @filemtime( get_stylesheet_directory() . $file );
}

function nss_stock_manifest() {
    $dir = get_stylesheet_directory_uri() . '/assets/stock-app/';
    return array(
        'name'             => 'NSS Stock',
        'short_name'       => 'NSS Stock',
        'id'               => nss_stock_url(),
        'start_url'        => nss_stock_url(),
        'scope'            => nss_stock_url(),
        'display'          => 'standalone',
        'background_color' => '#ffffff',
        'theme_color'      => '#ffffff',
        'icons'            => array(
            array( 'src' => $dir . 'icon-192.png', 'sizes' => '192x192', 'type' => 'image/png' ),
            array( 'src' => $dir . 'icon-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any' ),
            array( 'src' => $dir . 'icon-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable' ),
        ),
    );
}

/* =====================================================
   CATEGORIES THE MANAGER CAN PICK
   ===================================================== */
function nss_stock_category_groups() {
    return array(
        'Laptop parts'  => array( 'laptop-screens', 'laptop-batteries', 'laptop-keyboards', 'laptop-chargers-adapters', 'laptop-motherboards', 'laptop-hinges-body-parts' ),
        'MacBook parts' => array( 'macbook-display', 'macbook-battery', 'macbook-keyboard', 'macbook-adapter', 'macbook-logicboard', 'macbook-hinge' ),
        'Other'         => array( 'refurbished-laptops', 'monitors', 'electronic' ),
    );
}

/* slug => array( id, name, group, ids of the category and everything under it ) */
function nss_stock_categories() {
    static $out = null;
    if ( null !== $out ) return $out;
    $out = array();
    foreach ( nss_stock_category_groups() as $group => $slugs ) {
        foreach ( $slugs as $slug ) {
            $t = get_term_by( 'slug', $slug, 'product_cat' );
            if ( ! $t ) continue;
            $under = get_term_children( $t->term_id, 'product_cat' );
            $out[ $slug ] = array(
                'id'    => (int) $t->term_id,
                'name'  => html_entity_decode( $t->name, ENT_QUOTES, 'UTF-8' ),
                'group' => $group,
                'all'   => array_merge( array( (int) $t->term_id ), is_wp_error( $under ) ? array() : array_map( 'intval', $under ) ),
            );
        }
    }
    return $out;
}

function nss_stock_category_of( $p ) {
    $ids = array_map( 'intval', $p->get_category_ids() );
    foreach ( nss_stock_categories() as $slug => $c ) if ( array_intersect( $ids, $c['all'] ) ) return $slug;
    return '';
}

/* Swap the part category and keep the others (brand, price range ...). */
function nss_stock_category_ids( $current, $slug ) {
    $cats = nss_stock_categories();
    $drop = array( (int) get_option( 'default_product_cat' ) );
    foreach ( $cats as $c ) $drop = array_merge( $drop, $c['all'], array_map( 'intval', get_ancestors( $c['id'], 'product_cat', 'taxonomy' ) ) );
    $keep = array_diff( array_map( 'intval', $current ), $drop );
    return array_values( array_unique( array_merge( $keep, array( $cats[ $slug ]['id'] ), array_map( 'intval', get_ancestors( $cats[ $slug ]['id'], 'product_cat', 'taxonomy' ) ) ) ) );
}

/* =====================================================
   READING PRODUCTS
   ===================================================== */
function nss_stock_is_part( $p ) {
    return $p instanceof WC_Product && $p->is_type( 'simple' ) && in_array( $p->get_status(), array( 'publish', 'draft', 'private', 'pending' ), true ) && ! nss_is_cost_page( $p );
}

/* Descriptions with headings, lists or tables are edited in WordPress. */
function nss_stock_plain_description( $p ) {
    $html = (string) $p->get_description( 'edit' );
    if ( isset( nss_pd_descriptions()[ $p->get_id() ] ) || strip_tags( $html, '<p><br>' ) !== $html || preg_match( '/<(?:p|br)\s+[^>\/]|\[[a-z_]+/i', $html ) ) return null;
    $text = preg_replace( array( '#<br\s*/?>\n?#i', '#</p>\s*<p>#i', '#</?p>#i' ), array( "\n", "\n\n", '' ), $html );
    return trim( html_entity_decode( $text, ENT_QUOTES, 'UTF-8' ) );
}

function nss_stock_number( $v ) {
    return '' === (string) $v ? null : (float) $v;
}

function nss_stock_row( $p, $full = false ) {
    $regular = nss_stock_number( $p->get_regular_price( 'edit' ) );
    $sale    = nss_stock_number( $p->get_sale_price( 'edit' ) );
    $row     = array(
        'id'       => $p->get_id(),
        'name'     => html_entity_decode( $p->get_name( 'edit' ), ENT_QUOTES, 'UTF-8' ),
        'price'    => null !== $sale ? $sale : $regular,
        'mrp'      => null !== $sale ? $regular : null,
        'counted'  => (bool) $p->get_manage_stock( 'edit' ),
        'qty'      => $p->get_manage_stock( 'edit' ) ? (int) $p->get_stock_quantity( 'edit' ) : null,
        'inStock'  => $p->is_in_stock(),
        'live'     => 'publish' === $p->get_status(),
        'category' => nss_stock_category_of( $p ),
        'sku'      => (string) $p->get_sku( 'edit' ),
        'fits'     => nss_stock_fits( $p ),
        'photo'    => $p->get_image_id() ? (string) wp_get_attachment_image_url( $p->get_image_id(), 'woocommerce_thumbnail' ) : '',
    );
    if ( $full ) {
        $row['url']         = get_permalink( $p->get_id() );
        $row['barcode']     = method_exists( $p, 'get_global_unique_id' ) ? (string) $p->get_global_unique_id( 'edit' ) : '';
        $row['description'] = nss_stock_plain_description( $p );
        $row['photos']      = array();
        foreach ( nss_stock_photo_ids( $p ) as $id ) {
            $url = wp_get_attachment_image_url( $id, 'woocommerce_thumbnail' );
            if ( $url ) $row['photos'][] = array( 'id' => $id, 'url' => $url );
        }
        $row['log']         = array_map( function ( $x ) {
            return array( 'who' => $x['who'], 'when' => wp_date( 'j M, g:i a', $x['at'] ), 'what' => $x['what'] );
        }, array_reverse( nss_stock_log_of( $p ) ) );
    }
    return $row;
}

/* Main photo first, then the gallery. */
function nss_stock_photo_ids( $p ) {
    return array_values( array_unique( array_filter( array_map( 'intval', array_merge( array( $p->get_image_id( 'edit' ) ), $p->get_gallery_image_ids( 'edit' ) ) ) ) ) );
}

function nss_stock_fits( $p ) {
    $own = trim( (string) $p->get_meta( '_nss_fits' ) );
    return '' !== $own ? $own : ( nss_mc_models()[ $p->get_id() ] ?? '' );
}

/* =====================================================
   HISTORY: who changed what, the last 20 changes of each part
   ===================================================== */
function nss_stock_log_of( $p ) {
    $log = $p->get_meta( '_nss_stock_log' );
    return is_array( $log ) ? $log : array();
}

function nss_stock_log( $p, $what, $from = null ) {
    $log  = nss_stock_log_of( $p );
    $user = wp_get_current_user();
    $last = end( $log );
    /* Several taps on + or - read as one change. */
    if ( null !== $from && $last && isset( $last['from'] ) && $last['by'] === $user->ID && time() - $last['at'] < 600 ) {
        $from = $last['from'];
        array_pop( $log );
    }
    $entry = array( 'at' => time(), 'by' => $user->ID, 'who' => $user->display_name, 'what' => null === $from ? $what : 'Count ' . $from . ' to ' . $what );
    if ( null !== $from ) $entry['from'] = $from;
    $log[] = $entry;
    $p->update_meta_data( '_nss_stock_log', array_slice( $log, -20 ) );
}

/* Parts renamed or described again here. The corrections in inc/product-data.php
   were written for the old text, so they no longer apply to these. */
function nss_stock_rewritten( $field ) {
    $all = get_option( 'nss_stock_rewritten', array() );
    return is_array( $all ) && isset( $all[ $field ] ) ? $all[ $field ] : array();
}
function nss_stock_mark_rewritten( $field, $id ) {
    $all = get_option( 'nss_stock_rewritten', array() );
    if ( ! is_array( $all ) ) $all = array();
    $all[ $field ][ (int) $id ] = 1;
    update_option( 'nss_stock_rewritten', $all );
}

/* =====================================================
   ENDPOINTS, for signed-in managers only
   ===================================================== */
add_action( 'rest_api_init', 'nss_stock_rest' );
function nss_stock_rest() {
    $id = array( 'id' => array( 'type' => 'integer', 'required' => true ) );
    register_rest_route( 'nss/v1', '/stock', array(
        array( 'methods' => 'GET', 'callback' => 'nss_stock_rest_list', 'permission_callback' => 'nss_stock_can' ),
        array( 'methods' => 'POST', 'callback' => 'nss_stock_rest_create', 'permission_callback' => 'nss_stock_can' ),
    ) );
    register_rest_route( 'nss/v1', '/stock/(?P<id>\d+)', array(
        array( 'methods' => 'GET', 'callback' => 'nss_stock_rest_get', 'permission_callback' => 'nss_stock_can', 'args' => $id ),
        array( 'methods' => 'POST', 'callback' => 'nss_stock_rest_update', 'permission_callback' => 'nss_stock_can', 'args' => $id ),
    ) );
    register_rest_route( 'nss/v1', '/stock/(?P<id>\d+)/remove', array( 'methods' => 'POST', 'callback' => 'nss_stock_rest_remove', 'permission_callback' => 'nss_stock_can', 'args' => $id ) );
    register_rest_route( 'nss/v1', '/stock/(?P<id>\d+)/restore', array( 'methods' => 'POST', 'callback' => 'nss_stock_rest_restore', 'permission_callback' => 'nss_stock_can', 'args' => $id ) );
    register_rest_route( 'nss/v1', '/stock/(?P<id>\d+)/step', array(
        'methods'             => 'POST',
        'callback'            => 'nss_stock_rest_step',
        'permission_callback' => 'nss_stock_can',
        'args'                => $id + array( 'by' => array( 'type' => 'integer', 'required' => true, 'minimum' => -100, 'maximum' => 100 ) ),
    ) );
}

function nss_stock_error( $message, $field = '', $status = 400 ) {
    return new WP_Error( 'nss_stock', $message, array( 'status' => $status, 'field' => $field ) );
}

function nss_stock_find( $request ) {
    $p = wc_get_product( (int) $request['id'] );
    return nss_stock_is_part( $p ) ? $p : nss_stock_error( 'This part is no longer in the shop.', '', 404 );
}

function nss_stock_rest_list() {
    $rows = array();
    foreach ( wc_get_products( array( 'status' => array( 'publish', 'draft', 'private', 'pending' ), 'type' => 'simple', 'limit' => -1, 'orderby' => 'date', 'order' => 'DESC' ) ) as $p ) {
        if ( nss_stock_is_part( $p ) ) $rows[] = nss_stock_row( $p );
    }
    $cats = array();
    foreach ( nss_stock_categories() as $slug => $c ) $cats[] = array( 'slug' => $slug, 'name' => $c['name'], 'group' => $c['group'] );
    return rest_ensure_response( array( 'parts' => $rows, 'categories' => $cats, 'removed' => nss_stock_removed_rows() ) );
}

function nss_stock_rest_get( $request ) {
    $p = nss_stock_find( $request );
    return is_wp_error( $p ) ? $p : rest_ensure_response( nss_stock_row( $p, true ) );
}

/* + and - send the change, not the total, so an order placed at the same time
   is not overwritten. */
function nss_stock_rest_step( $request ) {
    $p = nss_stock_find( $request );
    if ( is_wp_error( $p ) ) return $p;
    if ( ! $p->get_manage_stock( 'edit' ) ) return nss_stock_error( 'This part has no count yet. Open it and enter how many you have.' );
    $was = (int) $p->get_stock_quantity( 'edit' );
    $by  = max( (int) $request['by'], -max( 0, $was ) );
    if ( $by ) {
        $now = wc_update_product_stock( $p, abs( $by ), $by > 0 ? 'increase' : 'decrease' );
        $p   = wc_get_product( $p->get_id() );
        nss_stock_log( $p, (int) $now, $was );
        $p->save();
    }
    return rest_ensure_response( nss_stock_row( wc_get_product( $p->get_id() ) ) );
}

function nss_stock_rest_create( $request ) {
    /* A second try after a lost connection returns the part already added. */
    $key  = preg_replace( '/[^a-z0-9-]/i', '', (string) $request['key'] );
    $slot = 'nss_stock_new_' . get_current_user_id() . '_' . substr( $key, 0, 40 );
    $done = '' !== $key ? (int) get_transient( $slot ) : 0;
    $p    = $done ? wc_get_product( $done ) : null;
    if ( $p ) return rest_ensure_response( nss_stock_row( $p, true ) );

    $p = new WC_Product_Simple();
    $p->set_status( 'draft' );
    $result = nss_stock_apply( $p, $request, true );
    if ( ! is_wp_error( $result ) && '' !== $key ) set_transient( $slot, $p->get_id(), HOUR_IN_SECONDS );
    return $result;
}

function nss_stock_rest_update( $request ) {
    $p = nss_stock_find( $request );
    return is_wp_error( $p ) ? $p : nss_stock_apply( $p, $request, false );
}

/* =====================================================
   REMOVING A PART
   It goes to the WordPress Trash, which WordPress empties by itself after
   EMPTY_TRASH_DAYS. Until then it can be brought back as it was. Only parts
   removed here are listed, not what an admin put in the Trash.
   ===================================================== */
function nss_stock_is_removed( $id ) {
    return 'product' === get_post_type( $id ) && 'trash' === get_post_status( $id ) && is_array( get_post_meta( $id, '_nss_stock_removed', true ) );
}

function nss_stock_removed_row( $id ) {
    $p    = wc_get_product( $id );
    $x    = get_post_meta( $id, '_nss_stock_removed', true );
    $made = (int) get_post_meta( $id, '_wp_trash_meta_time', true ) ?: (int) $x['at'];
    return array(
        'id'    => $id,
        'name'  => html_entity_decode( $p->get_name( 'edit' ), ENT_QUOTES, 'UTF-8' ),
        'sku'   => (string) $p->get_sku( 'edit' ),
        'photo' => $p->get_image_id() ? (string) wp_get_attachment_image_url( $p->get_image_id(), 'woocommerce_thumbnail' ) : '',
        'who'   => (string) $x['who'],
        'when'  => wp_date( 'j M', $made ),
        'until' => wp_date( 'j M', $made + EMPTY_TRASH_DAYS * DAY_IN_SECONDS ),
        'at'    => $made,
    );
}

function nss_stock_removed_rows() {
    $rows = array();
    foreach ( get_posts( array( 'post_type' => 'product', 'post_status' => 'trash', 'meta_key' => '_nss_stock_removed', 'numberposts' => 200, 'fields' => 'ids' ) ) as $id ) {
        if ( nss_stock_is_removed( $id ) && wc_get_product( $id ) ) $rows[] = nss_stock_removed_row( $id );
    }
    usort( $rows, function ( $a, $b ) { return $b['at'] - $a['at']; } );
    return $rows;
}

function nss_stock_rest_remove( $request ) {
    $id = (int) $request['id'];
    /* A second try after a lost connection. */
    if ( nss_stock_is_removed( $id ) ) return rest_ensure_response( nss_stock_removed_row( $id ) );
    $p = nss_stock_find( $request );
    if ( is_wp_error( $p ) ) return $p;
    /* With the Trash switched off, WordPress would delete the part for good. */
    if ( ! EMPTY_TRASH_DAYS ) return nss_stock_error( 'Parts can\'t be removed here, because the Trash is switched off in WordPress. Hide the part instead.' );
    nss_stock_log( $p, 'Removed' );
    $p->update_meta_data( '_nss_stock_removed', array( 'at' => time(), 'who' => wp_get_current_user()->display_name, 'status' => $p->get_status( 'edit' ) ) );
    $p->save();
    $p->delete( false );
    if ( ! nss_stock_is_removed( $id ) ) {
        delete_post_meta( $id, '_nss_stock_removed' );
        return nss_stock_error( 'The part could not be removed. Try again.', '', 500 );
    }
    nss_mc_flush();
    nss_mf_flush();
    return rest_ensure_response( nss_stock_removed_row( $id ) );
}

function nss_stock_rest_restore( $request ) {
    $id = (int) $request['id'];
    if ( ! nss_stock_is_removed( $id ) ) {
        $p = nss_stock_find( $request );
        return is_wp_error( $p ) ? nss_stock_error( 'This part was deleted for good and can\'t be brought back.', '', 404 ) : rest_ensure_response( nss_stock_row( $p ) );
    }
    $was    = get_post_meta( $id, '_nss_stock_removed', true );
    $status = in_array( $was['status'], array( 'publish', 'draft', 'private', 'pending' ), true ) ? $was['status'] : 'draft';
    /* WordPress brings everything back as a draft unless told otherwise. */
    $same = function ( $new, $post_id ) use ( $id, $status ) { return (int) $post_id === $id ? $status : $new; };
    add_filter( 'wp_untrash_post_status', $same, 99, 2 );
    $ok = wp_untrash_post( $id );
    remove_filter( 'wp_untrash_post_status', $same, 99 );
    if ( ! $ok ) return nss_stock_error( 'The part could not be brought back. Try again.', '', 500 );
    delete_post_meta( $id, '_nss_stock_removed' );
    $p = wc_get_product( $id );
    nss_stock_log( $p, 'Brought back' );
    $p->save();
    nss_mc_flush();
    nss_mf_flush();
    return rest_ensure_response( nss_stock_row( wc_get_product( $id ) ) );
}

/* =====================================================
   ORDERS, read only
   ===================================================== */
add_action( 'rest_api_init', 'nss_stock_orders_rest' );
function nss_stock_orders_rest() {
    register_rest_route( 'nss/v1', '/stock/orders', array(
        'methods'             => 'GET',
        'callback'            => 'nss_stock_rest_orders',
        'permission_callback' => 'nss_stock_can',
        'args'                => array(
            'show' => array( 'type' => 'string', 'default' => 'all' ),
            'q'    => array( 'type' => 'string', 'default' => '' ),
            'page' => array( 'type' => 'integer', 'default' => 1, 'minimum' => 1 ),
        ),
    ) );
    register_rest_route( 'nss/v1', '/stock/orders/(?P<id>\d+)', array(
        'methods'             => 'GET',
        'callback'            => 'nss_stock_rest_order',
        'permission_callback' => 'nss_stock_can',
        'args'                => array( 'id' => array( 'type' => 'integer', 'required' => true ) ),
    ) );
}

/* The buttons above the list: name, WooCommerce statuses. */
function nss_stock_order_groups() {
    return array(
        'all'       => array( 'All', array() ),
        'send'      => array( 'To send', array( 'processing', 'on-hold' ) ),
        'unpaid'    => array( 'Not paid', array( 'pending', 'failed' ) ),
        'done'      => array( 'Completed', array( 'completed' ) ),
        'cancelled' => array( 'Cancelled', array( 'cancelled', 'refunded' ) ),
    );
}

/* Status in the manager's words, and its colour. */
function nss_stock_order_status( $o ) {
    $map = array(
        'processing' => array( 'To send', 'low' ),
        'on-hold'    => array( 'On hold', 'low' ),
        'pending'    => array( 'Not paid', 'out' ),
        'failed'     => array( 'Payment failed', 'out' ),
        'completed'  => array( 'Completed', 'ok' ),
        'cancelled'  => array( 'Cancelled', '' ),
        'refunded'   => array( 'Refunded', '' ),
    );
    return $map[ $o->get_status() ] ?? array( wc_get_order_status_name( $o->get_status() ), '' );
}

/* Statuses that count as an order: not carts left at checkout. */
function nss_stock_order_statuses() {
    return array_values( array_diff( array_map( function ( $s ) { return preg_replace( '/^wc-/', '', $s ); }, array_keys( wc_get_order_statuses() ) ), array( 'checkout-draft' ) ) );
}

function nss_stock_plain( $text ) {
    return trim( html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES, 'UTF-8' ) );
}

function nss_stock_order_row( $o, $full = false ) {
    $items = array();
    foreach ( $o->get_items() as $item ) {
        $x = array( 'name' => nss_stock_plain( $item->get_name() ), 'qty' => (int) $item->get_quantity() );
        if ( $full ) {
            $p          = $item->get_product();
            $x['total'] = (float) $item->get_total() + (float) $item->get_total_tax();
            $x['sku']   = $p ? (string) $p->get_sku() : '';
            $x['photo'] = $p && $p->get_image_id() ? (string) wp_get_attachment_image_url( $p->get_image_id(), 'woocommerce_thumbnail' ) : '';
        }
        $items[] = $x;
    }
    $made   = $o->get_date_created();
    $status = nss_stock_order_status( $o );
    $row    = array(
        'id'     => $o->get_id(),
        'number' => (string) $o->get_order_number(),
        'when'   => $made ? wp_date( 'j M Y, g:i a', $made->getTimestamp() ) : '',
        'day'    => $made ? wp_date( wp_date( 'Y' ) === wp_date( 'Y', $made->getTimestamp() ) ? 'j M' : 'j M Y', $made->getTimestamp() ) : '',
        'name'   => nss_stock_plain( $o->get_formatted_billing_full_name() ),
        'city'   => nss_stock_plain( $o->get_shipping_city() ?: $o->get_billing_city() ),
        'total'  => (float) $o->get_total(),
        'status' => $status[0],
        'tone'   => $status[1],
        'items'  => $items,
    );
    if ( $full ) {
        $address = $o->get_formatted_shipping_address() ?: $o->get_formatted_billing_address();
        $paid    = $o->get_date_paid();
        $row    += array(
            'phone'    => nss_stock_plain( $o->get_billing_phone() ),
            'email'    => nss_stock_plain( $o->get_billing_email() ),
            'address'  => array_values( array_filter( array_map( 'nss_stock_plain', preg_split( '#<br\s*/?>#i', (string) $address ) ), 'strlen' ) ),
            'note'     => nss_stock_plain( $o->get_customer_note() ),
            'payment'  => nss_stock_plain( $o->get_payment_method_title() ),
            'paid'     => $paid ? wp_date( 'j M Y, g:i a', $paid->getTimestamp() ) : '',
            'shipping' => (float) $o->get_shipping_total() + (float) $o->get_shipping_tax(),
            'discount' => (float) $o->get_discount_total() + (float) $o->get_discount_tax(),
            'refunded' => (float) $o->get_total_refunded(),
        );
    }
    return $row;
}

function nss_stock_rest_orders( $request ) {
    $all    = nss_stock_order_groups();
    $show   = isset( $all[ (string) $request['show'] ] ) ? (string) $request['show'] : 'all';
    $status = $all[ $show ][1] ?: nss_stock_order_statuses();
    $page   = max( 1, (int) $request['page'] );
    $q      = trim( mb_substr( wp_strip_all_tags( (string) $request['q'] ), 0, 60 ) );
    $limit  = 30;
    $more   = false;
    $orders = array();
    if ( '' !== $q ) {
        /* Order number, name, phone, email, address or part. */
        $ids = array_unique( array_map( 'intval', wc_order_search( ltrim( $q, '#' ) ) ) );
        rsort( $ids );
        foreach ( array_slice( $ids, 0, 100 ) as $id ) {
            $o = wc_get_order( $id );
            if ( $o && 'shop_order' === $o->get_type() && in_array( $o->get_status(), $status, true ) ) $orders[] = $o;
        }
    } else {
        $orders = wc_get_orders( array( 'type' => 'shop_order', 'status' => $status, 'limit' => $limit + 1, 'offset' => ( $page - 1 ) * $limit, 'orderby' => 'date', 'order' => 'DESC' ) );
        $more   = count( $orders ) > $limit;
        $orders = array_slice( $orders, 0, $limit );
    }
    $groups = array();
    foreach ( $all as $key => $g ) {
        $n = 0;
        foreach ( $g[1] ?: nss_stock_order_statuses() as $s ) $n += (int) wc_orders_count( $s );
        $groups[] = array( 'key' => $key, 'name' => $g[0], 'count' => $n );
    }
    return rest_ensure_response( array( 'orders' => array_map( 'nss_stock_order_row', $orders ), 'more' => $more, 'groups' => $groups ) );
}

function nss_stock_rest_order( $request ) {
    $o = wc_get_order( (int) $request['id'] );
    if ( ! $o || 'shop_order' !== $o->get_type() || ! in_array( $o->get_status(), nss_stock_order_statuses(), true ) ) return nss_stock_error( 'This order is no longer in the shop.', '', 404 );
    return rest_ensure_response( nss_stock_order_row( $o, true ) );
}

/* =====================================================
   SAVING
   Only the fields that were sent are changed. Everything is checked before
   anything is saved.
   ===================================================== */
function nss_stock_text( $request, $key ) {
    return isset( $request[ $key ] ) && is_scalar( $request[ $key ] ) ? trim( (string) $request[ $key ] ) : null;
}

function nss_stock_money( $text ) {
    $n = str_replace( array( ',', ' ', '₹' ), '', $text );
    return preg_match( '/^\d{1,7}(\.\d{1,2})?$/', $n ) ? (float) $n : null;
}

function nss_stock_apply( $p, $request, $new ) {
    $did  = array();
    $redo = array();

    /* Name */
    $name = nss_stock_text( $request, 'name' );
    if ( $new && null === $name ) $name = '';
    if ( null !== $name && $name !== html_entity_decode( $p->get_name( 'edit' ), ENT_QUOTES, 'UTF-8' ) || $new ) {
        $name = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $name ) ) );
        if ( mb_strlen( $name ) < 5 ) return nss_stock_error( 'Enter the name of the part.', 'name' );
        if ( mb_strlen( $name ) > 150 ) return nss_stock_error( 'Keep the name under 150 letters.', 'name' );
        if ( preg_match( '/\b(genuine|original)\b/i', $name, $m ) ) return nss_stock_error( 'Take out the word "' . $m[1] . '". Google can block the shop for it.', 'name' );
        $p->set_name( $name );
        if ( $new ) {
            /* "-cost" and "-price" in a link mean a repair page on this site. */
            $p->set_slug( trim( preg_replace( '/-(cost|price)[a-z]*/', '', '-' . sanitize_title( $name ) ), '-' ) );
        } else {
            $did[]  = 'Name';
            $redo[] = 'name';
        }
    }

    /* Category */
    $cat = nss_stock_text( $request, 'category' );
    if ( $new || ( null !== $cat && $cat !== nss_stock_category_of( $p ) ) ) {
        if ( null === $cat || ! isset( nss_stock_categories()[ $cat ] ) ) return nss_stock_error( 'Choose a category.', 'category' );
        $p->set_category_ids( nss_stock_category_ids( $p->get_category_ids(), $cat ) );
        if ( ! $new ) $did[] = 'Category ' . nss_stock_categories()[ $cat ]['name'];
    }

    /* Price and the crossed-out MRP */
    $price = nss_stock_text( $request, 'price' );
    $mrp   = nss_stock_text( $request, 'mrp' );
    if ( $new || null !== $price || null !== $mrp ) {
        $now   = nss_stock_row( $p );
        $price = null === $price ? $now['price'] : nss_stock_money( $price );
        if ( ! $price ) return nss_stock_error( 'Enter the selling price in rupees.', 'price' );
        if ( null === $mrp ) {
            $mrp = $now['mrp'];
        } elseif ( '' === $mrp ) {
            $mrp = null;
        } else {
            $mrp = nss_stock_money( $mrp );
            if ( ! $mrp ) return nss_stock_error( 'Enter the MRP in rupees, or leave it empty.', 'mrp' );
        }
        if ( null !== $mrp && $mrp <= $price ) return nss_stock_error( 'The MRP must be more than the selling price. Leave it empty if there is no discount.', 'mrp' );
        if ( $new || $price !== $now['price'] || $mrp !== $now['mrp'] ) {
            $p->set_regular_price( wc_format_decimal( null === $mrp ? $price : $mrp ) );
            $p->set_sale_price( null === $mrp ? '' : wc_format_decimal( $price ) );
            $p->set_date_on_sale_from( '' );
            $p->set_date_on_sale_to( '' );
            if ( ! $new && $price !== $now['price'] ) $did[] = 'Price ₹' . (float) $now['price'] . ' to ₹' . $price;
            if ( ! $new && $mrp !== $now['mrp'] ) $did[] = null === $mrp ? 'MRP removed' : 'MRP ₹' . $mrp;
        }
    }

    /* Stock: a number is counted, empty is only "in stock" or "out of stock". */
    $qty = nss_stock_text( $request, 'qty' );
    if ( null !== $qty ) {
        if ( '' === $qty ) {
            if ( $p->get_manage_stock( 'edit' ) ) $did[] = 'Stopped counting';
            $p->set_manage_stock( false );
            $p->set_stock_quantity( null );
        } else {
            if ( ! preg_match( '/^\d{1,5}$/', $qty ) ) return nss_stock_error( 'Enter how many you have as a whole number.', 'qty' );
            $was  = $p->get_manage_stock( 'edit' ) ? (int) $p->get_stock_quantity( 'edit' ) : null;
            $seen = nss_stock_text( $request, 'qty_was' );
            if ( null !== $seen && '' !== $seen && null !== $was && (int) $seen !== $was ) {
                return nss_stock_error( 'The count changed to ' . $was . ' while you were editing. Check it and save again.', 'qty', 409 );
            }
            $p->set_manage_stock( true );
            $p->set_stock_quantity( (int) $qty );
            $p->set_stock_status( (int) $qty > 0 ? 'instock' : 'outofstock' );
            if ( ! $new && (int) $qty !== $was ) $did[] = null === $was ? 'Count set to ' . (int) $qty : 'Count ' . $was . ' to ' . (int) $qty;
        }
    }
    $in = nss_stock_text( $request, 'in_stock' );
    if ( null !== $in && ! $p->get_manage_stock( 'edit' ) ) {
        $status = '1' === $in ? 'instock' : 'outofstock';
        if ( ! $new && $status !== $p->get_stock_status( 'edit' ) ) $did[] = '1' === $in ? 'In stock' : 'Out of stock';
        $p->set_stock_status( $status );
    }

    /* Laptop models, for the model check on the website */
    $fits = nss_stock_text( $request, 'fits' );
    if ( null !== $fits && $fits !== nss_stock_fits( $p ) ) {
        $models = array_values( array_filter( array_map( 'trim', preg_split( '/[,\n]+/', wp_strip_all_tags( $fits ) ) ), 'strlen' ) );
        foreach ( $models as $m ) {
            if ( ! nss_mc_parse( $m ) ) return nss_stock_error( '"' . $m . '" has no model number. Write it like HP 15s-du0094tu.', 'fits' );
        }
        $p->update_meta_data( '_nss_fits', implode( ', ', $models ) );
        if ( ! $new ) $did[] = 'Laptop models';
    }

    /* Description, as plain paragraphs */
    $text = nss_stock_text( $request, 'description' );
    if ( null !== $text && ( $new || ( null !== nss_stock_plain_description( $p ) && $text !== nss_stock_plain_description( $p ) ) ) ) {
        $p->set_description( '' === $text ? '' : wpautop( esc_html( wp_strip_all_tags( $text ) ) ) );
        if ( ! $new ) $did[] = 'Description';
    }

    /* Codes */
    $sku     = nss_stock_text( $request, 'sku' );
    $barcode = nss_stock_text( $request, 'barcode' );
    try {
        if ( null !== $sku && $sku !== $p->get_sku( 'edit' ) ) {
            $p->set_sku( wc_clean( $sku ) );
            if ( ! $new ) $did[] = 'Part code';
        }
    } catch ( WC_Data_Exception $e ) {
        return nss_stock_error( 'Another product already has this part code.', 'sku' );
    }
    if ( null !== $barcode && method_exists( $p, 'set_global_unique_id' ) && $barcode !== $p->get_global_unique_id( 'edit' ) ) {
        if ( '' !== $barcode && ! nss_pd_valid_gtin( $barcode ) ) return nss_stock_error( 'This barcode is not complete. Copy all the digits under the bars.', 'barcode' );
        try {
            $p->set_global_unique_id( $barcode );
            if ( ! $new ) $did[] = 'Barcode';
        } catch ( WC_Data_Exception $e ) {
            return nss_stock_error( 'Another product already has this barcode.', 'barcode' );
        }
    }

    /* Photos and whether the part is on the website */
    $photos = nss_stock_photo_plan( $p, $request );
    if ( is_wp_error( $photos ) ) return $photos;
    $live = nss_stock_text( $request, 'live' );
    $on   = null === $live ? 'publish' === $p->get_status() : '1' === $live;
    if ( $on && ! $photos['order'] && ( 'publish' !== $p->get_status() || nss_stock_photo_ids( $p ) ) ) {
        return nss_stock_error( 'publish' === $p->get_status() ? 'Keep at least one photo, or hide this part from the website.' : 'Add a photo to show this part on the website.', 'photo' );
    }
    if ( null !== $live && ! $new && $on !== ( 'publish' === $p->get_status() ) ) $did[] = $on ? 'Shown on the website' : 'Hidden from the website';

    /* Photos are stored before the part: if one fails, nothing else changes. */
    $added = array();
    if ( $photos['order'] !== nss_stock_photo_ids( $p ) ) {
        $order = array();
        if ( $photos['files'] && function_exists( 'set_time_limit' ) ) @set_time_limit( 180 );
        foreach ( $photos['order'] as $x ) {
            if ( is_string( $x ) ) {
                $x = nss_stock_upload( $photos['files'][ $x ], $p );
                if ( is_wp_error( $x ) ) {
                    foreach ( $added as $id ) wp_delete_attachment( $id, true ); /* only the ones just made here */
                    return $x;
                }
                $added[] = $x;
            }
            $order[] = $x;
        }
        if ( ! $new ) {
            $gone  = count( array_diff( nss_stock_photo_ids( $p ), $order ) );
            $did[] = implode( ', ', array_filter( array(
                $added ? count( $added ) . ( 1 === count( $added ) ? ' photo added' : ' photos added' ) : '',
                $gone ? $gone . ( 1 === $gone ? ' photo removed' : ' photos removed' ) : '',
                ! $added && ! $gone ? 'Photo order' : '',
            ) ) );
            $redo[] = 'photos';
        }
        $p->set_image_id( $order ? $order[0] : '' );
        $p->set_gallery_image_ids( array_slice( $order, 1 ) );
    }

    if ( null !== $live && ( '1' === $live ) !== ( 'publish' === $p->get_status() ) ) $p->set_status( '1' === $live ? 'publish' : 'draft' );
    if ( $new ) $did[] = 'Added';
    if ( $did ) nss_stock_log( $p, implode( ', ', $did ) );
    $id = $p->save();
    if ( ! $id ) return nss_stock_error( 'The part could not be saved. Try again.', '', 500 );

    foreach ( $added as $photo ) wp_update_post( array( 'ID' => $photo, 'post_parent' => $id ) );
    if ( $new && '' === (string) $p->get_sku( 'edit' ) ) {
        try {
            $p->set_sku( 'NSS' . $id ); /* same pattern as the rest of the shop */
            $p->save();
        } catch ( WC_Data_Exception $e ) {
            unset( $e ); /* the code is taken: the part stays without one */
        }
    }
    foreach ( $redo as $field ) nss_stock_mark_rewritten( $field, $id );
    if ( $redo ) { nss_mc_flush(); nss_mf_flush(); }
    return rest_ensure_response( nss_stock_row( wc_get_product( $id ), true ) );
}

/* The photos the part should have, in order: IDs it already has and names of
   uploaded files ("new0"). The first is the main photo. "photos" is not sent
   when they did not change. */
function nss_stock_photo_plan( $p, $request ) {
    $have  = nss_stock_photo_ids( $p );
    $files = array_filter( $request->get_file_params(), function ( $f ) {
        return is_array( $f ) && isset( $f['error'] ) && ! is_array( $f['error'] ) && UPLOAD_ERR_NO_FILE !== (int) $f['error'];
    } );
    $list = nss_stock_text( $request, 'photos' );
    if ( null === $list ) {
        /* An app opened before the update sends one new main photo. */
        return array( 'order' => isset( $files['photo'] ) ? array_merge( array( 'photo' ), array_slice( $have, 1 ) ) : $have, 'files' => $files );
    }
    $order = array();
    foreach ( array_unique( array_filter( array_map( 'trim', explode( ',', $list ) ), 'strlen' ) ) as $x ) {
        if ( ctype_digit( $x ) && in_array( (int) $x, $have, true ) ) $order[] = (int) $x;
        elseif ( preg_match( '/^new\d+$/', $x ) && isset( $files[ $x ] ) ) $order[] = $x;
        else return nss_stock_error( 'The photos changed while you were editing. Close this part, open it again and redo the photos.', 'photo', 409 );
    }
    if ( count( $order ) > NSS_STOCK_PHOTOS && count( $order ) > count( $have ) ) return nss_stock_error( 'A part can have up to ' . NSS_STOCK_PHOTOS . ' photos.', 'photo' );
    return array( 'order' => $order, 'files' => $files );
}

/* One JPG, PNG or WebP photo into the media library. */
function nss_stock_upload( $file, $p ) {
    if ( UPLOAD_ERR_OK !== (int) $file['error'] || $file['size'] > 8 * MB_IN_BYTES ) return nss_stock_error( 'The photo did not upload. Try a smaller one.', 'photo' );
    $size = @getimagesize( $file['tmp_name'] );
    $ext  = array( 'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp' );
    if ( ! $size || ! isset( $ext[ $size['mime'] ] ) ) return nss_stock_error( 'Use a JPG, PNG or WebP photo.', 'photo' );

    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $name         = $p->get_name( 'edit' );
    $file['name'] = substr( sanitize_title( $name ), 0, 80 ) . '.' . $ext[ $size['mime'] ];
    $up           = wp_handle_upload( $file, array( 'test_form' => false, 'mimes' => array( 'jpg|jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp' ) ) );
    if ( isset( $up['error'] ) ) return nss_stock_error( 'The photo could not be saved. Try another one.', 'photo' );
    $id = wp_insert_attachment( array( 'post_mime_type' => $up['type'], 'post_title' => $name, 'post_status' => 'inherit' ), $up['file'], 0, true );
    if ( is_wp_error( $id ) ) return nss_stock_error( 'The photo could not be saved. Try another one.', 'photo' );
    wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
    update_post_meta( $id, '_wp_attachment_image_alt', $name );
    return (int) $id;
}
