<?php
/**
 * Google Merchant Center product feed.
 *
 * Live URL (paste into Merchant Center > Add product source > "Enter a link to your file"):
 *   https://www.nsslaptopparts.in/google-merchant-feed.xml
 *
 * - Published, priced, visible products only. Repair-cost listings (nss_is_cost_page)
 *   are served separately at /google-merchant-feed-repairs.xml (custom_label_0
 *   "repair-service"). Shopping does not allow services, so keep them in their own
 *   Merchant Center source that can be deleted alone if Google flags them.
 * - Variable products send one item per variation, grouped by item_group_id.
 * - Dynamic: built from live WooCommerce data. A short cache (NSS_MF_TTL, 1 hour)
 *   is cleared the moment a product is added, edited, trashed, deleted, or its
 *   stock changes (orders, refunds, admin edits), so every fetch reflects the store.
 * - Shipping and returns are set at account level in Merchant Center, not here.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! defined( 'NSS_MF_PATH' ) ) define( 'NSS_MF_PATH', 'google-merchant-feed.xml' );
/* Repair-cost listings, kept in their own feed so they can be removed from
 * Merchant Center in one step if Google disapproves them as services. */
if ( ! defined( 'NSS_MF_REPAIRS_PATH' ) ) define( 'NSS_MF_REPAIRS_PATH', 'google-merchant-feed-repairs.xml' );
if ( ! defined( 'NSS_MF_TTL' ) )  define( 'NSS_MF_TTL', 3600 );

/* Served on wp_loaded: WooCommerce is ready, and no redirect, page buffer or
 * template hook from the rest of the theme has run yet. */
add_action( 'wp_loaded', 'nss_mf_maybe_serve', 0 );
function nss_mf_maybe_serve() {
    if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) return;
    $path = trim( (string) parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
    $modes = array( NSS_MF_PATH => 'parts', NSS_MF_REPAIRS_PATH => 'repairs' );
    if ( ! isset( $modes[ $path ] ) || ! function_exists( 'wc_get_products' ) ) return;
    $mode = $modes[ $path ];

    $file = nss_mf_cache_file( $mode );
    if ( ! $file || ! is_readable( $file ) || ( time() - filemtime( $file ) ) > NSS_MF_TTL ) {
        $xml = nss_mf_build( $mode );
        if ( $file ) {
            wp_mkdir_p( dirname( $file ) );
            file_put_contents( $file . '.tmp', $xml );
            @rename( $file . '.tmp', $file );
        }
    }

    nocache_headers();
    status_header( 200 );
    header( 'Content-Type: application/xml; charset=UTF-8' );
    header( 'X-Robots-Tag: noindex' );
    if ( isset( $xml ) ) echo $xml; else readfile( $file );
    exit;
}

function nss_mf_cache_file( $mode = 'parts' ) {
    $up = wp_upload_dir( null, false );
    $name = 'repairs' === $mode ? 'google-merchant-repairs.xml' : 'google-merchant.xml';
    return empty( $up['basedir'] ) ? '' : trailingslashit( $up['basedir'] ) . 'nss-feeds/' . $name;
}

/* Clear the cache on any product or stock change, so the next fetch is rebuilt live. */
add_action( 'woocommerce_update_product', 'nss_mf_flush' );
add_action( 'woocommerce_new_product', 'nss_mf_flush' );
add_action( 'woocommerce_update_product_variation', 'nss_mf_flush' );
add_action( 'woocommerce_product_set_stock', 'nss_mf_flush' );
add_action( 'woocommerce_variation_set_stock', 'nss_mf_flush' );
add_action( 'woocommerce_product_set_stock_status', 'nss_mf_flush' );
add_action( 'woocommerce_variation_set_stock_status', 'nss_mf_flush' );
add_action( 'woocommerce_delete_product', 'nss_mf_flush' );
add_action( 'woocommerce_trash_product', 'nss_mf_flush' );
add_action( 'transition_post_status', 'nss_mf_flush_on_status', 10, 3 );
function nss_mf_flush_on_status( $new, $old, $post ) {
    if ( $new !== $old && isset( $post->post_type ) && in_array( $post->post_type, array( 'product', 'product_variation' ), true ) ) nss_mf_flush();
}
function nss_mf_flush() {
    foreach ( array( 'parts', 'repairs' ) as $mode ) {
        $file = nss_mf_cache_file( $mode );
        if ( $file && file_exists( $file ) ) @unlink( $file );
    }
}

/* ---------- build ---------- */

function nss_mf_build( $mode = 'parts' ) {
    if ( function_exists( 'set_time_limit' ) ) @set_time_limit( 300 );
    $out  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $out .= '<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0"><channel>' . "\n";
    $out .= '<title>' . nss_mf_x( get_bloginfo( 'name' ) ) . '</title>' . "\n";
    $out .= '<link>' . nss_mf_x( home_url( '/' ) ) . '</link>' . "\n";
    $out .= '<description>Product feed for Google Merchant Center</description>' . "\n";

    $page = 1;
    do {
        $ids = wc_get_products( array(
            'status' => 'publish', 'limit' => 200, 'page' => $page,
            'type'   => array( 'simple', 'variable', 'external' ),
            'return' => 'ids', 'orderby' => 'ID', 'order' => 'ASC',
        ) );
        foreach ( $ids as $id ) {
            $product = wc_get_product( $id );
            if ( ! $product ) continue;
            foreach ( nss_mf_items( $product, $mode ) as $item ) $out .= nss_mf_item_xml( $item );
        }
        $page++;
        if ( function_exists( 'wp_cache_flush_runtime' ) ) wp_cache_flush_runtime(); /* keep memory flat on big catalogues */
    } while ( count( $ids ) === 200 );

    return $out . '</channel></rss>' . "\n";
}

/** Feed items for one product (several for a variable product). */
function nss_mf_items( $product, $mode = 'parts' ) {
    if ( ! nss_mf_eligible( $product, $mode ) ) return array();
    if ( $product->is_type( 'variable' ) ) {
        $items = array();
        foreach ( $product->get_children() as $vid ) {
            $v = wc_get_product( $vid );
            if ( ! $v || 'publish' !== $v->get_status() ) continue;
            $item = nss_mf_item( $v, $product, $mode );
            if ( $item ) $items[] = $item;
        }
        return $items;
    }
    $item = nss_mf_item( $product, null, $mode );
    return $item ? array( $item ) : array();
}

/* Products held out of the feed until their listing is corrected. */
function nss_mf_excluded_ids() {
    return array(
        8451, /* titled "HP Pavilion Keyboard" but its URL and photos are an Acer Aspire keyboard */
        8463,  /* titled ADATA Falcon 1TB; URL and photos are Colorful SSDs */
        8484,  /* titled Corsair 3200MHz; URL and photo are ADATA 2400MHz RAM */
        8507,  /* titled AMD Athlon 3000G; photos are Intel processors */
        9598,  /* titled MacBook Pro A1990; both photos are the MacBook Air A1466 screen */
        10175, /* ThinkPad X390 with a Ryzen 5, which Lenovo never made (X395 is the Ryzen model) */
    );
}

function nss_mf_eligible( $product, $mode = 'parts' ) {
    if ( in_array( (int) $product->get_id(), nss_mf_excluded_ids(), true ) ) return false;
    if ( in_array( (int) $product->get_id(), nss_pd_shopping_hold(), true ) ) return false;
    if ( 'publish' !== $product->get_status() ) return false;
    if ( '' !== (string) $product->get_post_password() ) return false;
    if ( in_array( $product->get_catalog_visibility(), array( 'hidden', 'search' ), true ) ) return false;
    $is_repair = function_exists( 'nss_is_cost_page' ) && nss_is_cost_page( $product );
    return 'repairs' === $mode ? $is_repair : ! $is_repair;
}

/** One feed item, or null when the product can't be listed (no price, no image). */
function nss_mf_item( $p, $parent, $mode = 'parts' ) {
    $base  = $parent ?: $p;
    $regular = (float) $p->get_regular_price();
    $active  = (float) $p->get_price();
    if ( $regular <= 0 ) $regular = $active;
    if ( $regular <= 0 ) return null;

    $images = nss_pd_feed_images( $base->get_id(), nss_mf_images( $p, $base ), $mode );
    if ( ! $images ) return null;

    $cur  = get_woocommerce_currency();
    $name = $base->get_name();
    $title = $parent ? $p->get_name() : $name; /* variation names include their attributes */

    $desc = $base->get_description() ?: $base->get_short_description();
    if ( $parent && $p->get_description() ) $desc = $p->get_description();
    $desc = nss_mf_text( $desc );
    if ( '' === $desc ) $desc = nss_mf_text( $base->get_short_description() ) ?: $title;

    $item = array(
        'g:id'            => (string) $p->get_id(), /* plain WooCommerce ID: checkout URL ?add-to-cart={id} */
        'g:title'         => nss_mf_cut( nss_mf_text( $parent ? $title : nss_pd_feed_title( $p->get_id(), $title, $mode ) ), 150 ),
        'g:description'   => nss_mf_cut( $desc, 5000 ),
        'g:link'          => $p->get_permalink(),
        'g:image_link'    => $images[0],
        'g:availability'  => nss_mf_availability( $p ),
        'g:price'         => number_format( $regular, 2, '.', '' ) . ' ' . $cur,
        'g:condition'     => nss_mf_condition( $name ),
    );
    foreach ( array_slice( $images, 1, 10 ) as $i => $img ) $item[ 'g:additional_image_link#' . $i ] = $img;

    if ( $active > 0 && $active < $regular ) {
        $item['g:sale_price'] = number_format( $active, 2, '.', '' ) . ' ' . $cur;
        $from = $p->get_date_on_sale_from();
        $to   = $p->get_date_on_sale_to();
        if ( $from && $to ) $item['g:sale_price_effective_date'] = $from->format( 'c' ) . '/' . $to->format( 'c' );
    }
    if ( 'backorder' === $item['g:availability'] ) {
        $item['g:availability_date'] = gmdate( 'c', time() + 7 * 86400 );
    }
    if ( $parent ) $item['g:item_group_id'] = (string) $parent->get_id();

    $ids   = nss_pd_identifiers( $base->get_id() );
    $brand = $ids['brand'] ?? ( nss_pd_is_compatible( $name ) ? '' : nss_mf_brand( $base ) );
    if ( '' !== $brand ) $item['g:brand'] = $brand;

    $gtin = method_exists( $p, 'get_global_unique_id' ) ? preg_replace( '/\D/', '', (string) $p->get_global_unique_id() ) : '';
    /* Services have no barcode; the ones stored on repair listings were made up. */
    if ( 'repairs' !== $mode && nss_pd_valid_gtin( $gtin ) ) {
        $item['g:gtin'] = $gtin;
    } elseif ( ! empty( $ids['mpn'] ) ) {
        $item['g:mpn'] = $ids['mpn'];
    } elseif ( ! nss_pd_has_unknown_barcode( $base->get_id() ) ) {
        $item['g:identifier_exists'] = 'no';
    }

    $type = nss_mf_product_type( $base );
    if ( '' !== $type ) $item['g:product_type'] = $type;

    /* Google's own category numbers: 328 Laptops, 305 Computer Monitors. */
    $specs = 'repairs' !== $mode && function_exists( 'nss_ps_get' ) ? nss_ps_get( $base->get_id() ) : array();
    if ( isset( $specs['Processor'], $specs['Brand'] ) || isset( $specs['Chip'] ) ) $item['g:google_product_category'] = '328';
    elseif ( isset( $specs['Refresh rate'], $specs['Brand'] ) ) $item['g:google_product_category'] = '305';
    $n = 0;
    foreach ( $specs as $k => $v ) {
        if ( in_array( $k, array( 'Brand', 'Condition', 'Before you order' ), true ) || preg_match( '/\b(send|confirm|check|depending|subject to)\b/i', $v ) ) continue;
        $item[ 'g:product_detail#' . $n++ ] = array( 'g:section_name' => 'Specifications', 'g:attribute_name' => $k, 'g:attribute_value' => nss_mf_cut( $v, 150 ) );
    }

    $item['g:custom_label_0'] = 'repairs' === $mode ? 'repair-service' : 'part';

    $weight = (float) $p->get_weight();
    if ( $weight > 0 ) $item['g:shipping_weight'] = $weight . ' ' . get_option( 'woocommerce_weight_unit', 'kg' );

    return $item;
}

function nss_mf_item_xml( $item ) {
    $x = "<item>\n";
    foreach ( $item as $tag => $val ) {
        $tag = preg_replace( '/#\d+$/', '', $tag );
        if ( is_array( $val ) ) {
            $in = '';
            foreach ( $val as $k => $v ) $in .= "<$k>" . nss_mf_x( $v ) . "</$k>";
            $x .= "  <$tag>$in</$tag>\n";
            continue;
        }
        $x  .= "  <$tag>" . nss_mf_x( $val ) . "</$tag>\n";
    }
    return $x . "</item>\n";
}

/* ---------- field helpers ---------- */

function nss_mf_availability( $p ) {
    $s = $p->get_stock_status();
    if ( 'onbackorder' === $s ) return 'backorder';
    return 'instock' === $s ? 'in_stock' : 'out_of_stock';
}

function nss_mf_condition( $name ) {
    return preg_match( '/\b(refurbish|renewed)/i', $name ) ? 'refurbished' : ( preg_match( '/\b(used|pre-?owned|second hand)\b/i', $name ) ? 'used' : 'new' );
}

function nss_mf_brand( $product ) {
    $attr = $product->get_attribute( 'brand' ) ?: $product->get_attribute( 'pa_brand' );
    if ( $attr ) return trim( wp_strip_all_tags( $attr ) );
    if ( function_exists( 'nss_cat_brand_of' ) ) {
        $b = nss_cat_brand_of( $product->get_name() );
        return 'Other' === $b ? '' : $b;
    }
    return '';
}

function nss_mf_images( $p, $base ) {
    $ids = array();
    if ( $p->get_image_id() ) $ids[] = $p->get_image_id();
    if ( $base->get_image_id() ) $ids[] = $base->get_image_id();
    $ids = array_merge( $ids, $base->get_gallery_image_ids() );
    $urls = array();
    foreach ( array_unique( array_map( 'intval', $ids ) ) as $id ) {
        $u = wp_get_attachment_image_url( $id, 'full' );
        if ( $u ) $urls[] = $u;
    }
    return array_values( array_unique( $urls ) );
}

/** Deepest category path, e.g. "Laptop Parts > Laptop Screens". */
function nss_mf_product_type( $product ) {
    $best = '';
    foreach ( $product->get_category_ids() as $cid ) {
        $names = array();
        foreach ( array_reverse( get_ancestors( $cid, 'product_cat', 'taxonomy' ) ) as $aid ) {
            $t = get_term( $aid, 'product_cat' );
            if ( $t && ! is_wp_error( $t ) ) $names[] = $t->name;
        }
        $t = get_term( $cid, 'product_cat' );
        if ( ! $t || is_wp_error( $t ) || 'uncategorized' === $t->slug ) continue;
        $names[] = $t->name;
        $path = html_entity_decode( implode( ' > ', $names ), ENT_QUOTES, 'UTF-8' );
        if ( substr_count( $path, '>' ) >= substr_count( $best, '>' ) && strlen( $path ) > strlen( $best ) ) $best = $path;
    }
    return nss_mf_cut( $best, 750 );
}

/** Plain text: no shortcodes, tags, entities or repeated whitespace. */
function nss_mf_text( $s ) {
    $s = (string) $s;
    $s = preg_replace( '/\[\/?[a-z_][^\]]*\]/i', ' ', $s ); /* any leftover [shortcode] */
    $s = preg_replace( '#<(script|style)[^>]*>.*?</\1>#is', ' ', $s );
    $s = preg_replace( '#<(br|/p|/li|/h\d|/div)[^>]*>#i', ' ', $s );
    $s = html_entity_decode( strip_tags( $s ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
    $s = preg_replace( '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $s );
    return trim( preg_replace( '/\s+/u', ' ', $s ) );
}

function nss_mf_cut( $s, $max ) {
    if ( mb_strlen( $s ) <= $max ) return $s;
    $s = mb_substr( $s, 0, $max - 1 );
    $sp = mb_strrpos( $s, ' ' );
    return rtrim( $sp > $max * 0.6 ? mb_substr( $s, 0, $sp ) : $s, " ,;:-" ) . '…';
}

function nss_mf_x( $s ) {
    return htmlspecialchars( (string) $s, ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
}
