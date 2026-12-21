<?php
/**
 * NSS Laptop Parts — SEO & Rank Math Integration
 *
 * Fixes:
 *  1. Removes Miniture/furniture og:image contamination
 *  2. Fixes og:type (WebSite on home, Product on products, etc.)
 *  3. Injects correct meta description fallbacks
 *  4. Uses the existing WooCommerce archive title
 *  5. Canonical deduplication for cost page variants
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =====================================================
   1. FIX OG:IMAGE — override Miniture furniture defaults
   ===================================================== */
add_filter( 'rank_math/opengraph/facebook/image', 'nss_fix_og_image', 20 );
add_filter( 'rank_math/opengraph/twitter/image', 'nss_fix_og_image', 20 );
function nss_fix_og_image( $image ) {
    if ( empty( $image ) || stripos( (string) $image, 'miniture.novaworks.net' ) !== false || stripos( (string) $image, 'craft-own-furniture' ) !== false ) {
        $product = nss_is_product() ? nss_get_current_product() : false;
        $thumb = $product ? get_the_post_thumbnail_url( $product->get_id(), 'large' ) : false;
        return $thumb ?: nss_logo_url();
    }
    return $image;
}

// Miniture prints its own social tags before Rank Math. Remove only that
// identified block; leave Rank Math, other head output, and no-plugin sites alone.
function nss_clean_social_head( $html ) {
    $html = preg_replace( '/<!-- Novaworks Meta Tags -->.*?<!-- End Novaworks Meta Tags -->/s', '', $html );
    if ( ! preg_match( '/<meta\s[^>]*property=[\'"]og:image[\'"]/i', $html ) ) {
        $html .= '<meta property="og:image" content="' . esc_url( nss_fix_og_image( '' ) ) . '" />' . "\n";
    }
    if ( ! preg_match( '/<meta\s[^>]*name=[\'"]twitter:image[\'"]/i', $html ) ) {
        $html .= '<meta name="twitter:image" content="' . esc_url( nss_fix_og_image( '' ) ) . '" />' . "\n";
    }
    return $html;
}
function nss_start_social_head() {
    if ( ! defined( 'RANK_MATH_VERSION' ) ) return;
    $GLOBALS['nss_head_buffer_level'] = ob_get_level() + 1;
    ob_start( 'nss_clean_social_head' );
}
function nss_end_social_head() {
    if ( isset( $GLOBALS['nss_head_buffer_level'] ) && ob_get_level() === $GLOBALS['nss_head_buffer_level'] ) {
        ob_end_flush();
        unset( $GLOBALS['nss_head_buffer_level'] );
    }
}
add_action( 'wp_head', 'nss_start_social_head', -9999 );
add_action( 'wp_head', 'nss_end_social_head', PHP_INT_MAX );

/* =====================================================
   2. FIX OG:TYPE
   ===================================================== */
add_filter( 'rank_math/opengraph/type', 'nss_fix_og_type', 20 );
function nss_fix_og_type( $type ) {
    if ( is_front_page() || is_home() )      return 'website';
    if ( nss_is_product() )                      return 'product';
    if ( nss_is_product_category() )             return 'website';
    if ( nss_is_shop() )                         return 'website';
    return $type;
}

/* =====================================================
   3. FIX META DESCRIPTION — replace furniture defaults
   ===================================================== */
add_filter( 'rank_math/frontend/description', 'nss_fix_meta_description', 20 );
function nss_fix_meta_description( $desc ) {
    /* Contaminated text from the old theme or old site. 'Free Pickup & Delivery'
       is only bad on non-product pages; the location text is bad everywhere. */
    $bad_everywhere = array( 'available with professional service and genuine parts', 'Craft Own Furniture', 'HP Service Center Camp', 'Camp & MG Road', 'Camp &amp; MG Road', 'MG Road', 'miniture' );
    $bad_pages      = array( 'Free Pickup & Delivery' );
    $desc = trim( (string) $desc );
    /* Empty, or a placeholder such as "Home" */
    if ( strlen( $desc ) < 40 ) return nss_generate_meta_desc();
    foreach ( $bad_everywhere as $bad ) {
        if ( stripos( $desc, $bad ) !== false ) return nss_generate_meta_desc();
    }
    if ( ! nss_is_product() ) {
        foreach ( $bad_pages as $bad ) {
            if ( stripos( $desc, $bad ) !== false ) return nss_generate_meta_desc();
        }
    }
    /* Strip raw HTML tags that may have been saved (AI-generated content bug) */
    if ( preg_match( '/<[a-z][\s\S]*>/i', $desc ) ) {
        $desc = wp_strip_all_tags( $desc );
    }
    return nss_meta_fit( $desc );
}

/* Google shows about 155-160 characters. Keep whole sentences that fit;
   otherwise cut at a word. */
function nss_meta_fit( $desc, $max = 158 ) {
    $desc = trim( preg_replace( '/\s+/', ' ', (string) $desc ) );
    $len  = function_exists( 'mb_strlen' ) ? mb_strlen( $desc ) : strlen( $desc );
    if ( $len <= $max ) return $desc;
    $out = '';
    foreach ( preg_split( '/(?<=[.!?])\s+/', $desc ) as $sentence ) {
        $try = '' === $out ? $sentence : $out . ' ' . $sentence;
        if ( ( function_exists( 'mb_strlen' ) ? mb_strlen( $try ) : strlen( $try ) ) > $max ) break;
        $out = $try;
    }
    if ( ( function_exists( 'mb_strlen' ) ? mb_strlen( $out ) : strlen( $out ) ) >= 90 ) return $out;
    $cut = function_exists( 'mb_substr' ) ? mb_substr( $desc, 0, $max - 1 ) : substr( $desc, 0, $max - 1 );
    $sp  = strrpos( $cut, ' ' );
    return rtrim( $sp ? substr( $cut, 0, $sp ) : $cut, ' ,;:-' ) . "\u{2026}";
}

/* First ~155 characters of a page's own text, cut at a word. */
function nss_meta_from_content( $post_id ) {
    $text = (string) get_post_field( 'post_excerpt', $post_id );
    if ( '' === trim( $text ) ) {
        $raw = (string) get_post_field( 'post_content', $post_id );
        $raw = preg_replace( '#\[[^\]]+\]#', ' ', $raw );
        $raw = preg_replace( '#<(h[1-6])[^>]*>.*?</\1>#is', ' ', $raw ); /* headings are not sentences */
        $text = wp_strip_all_tags( $raw );
    }
    $text = trim( preg_replace( '/\s+/', ' ', html_entity_decode( $text, ENT_QUOTES, 'UTF-8' ) ) );
    /* Start at the first real sentence (6+ words), skipping crumbs like "Home" or "1. Introduction" */
    $parts = preg_split( '/(?<=[.!?])\s+/', $text );
    while ( $parts && str_word_count( $parts[0] ) < 6 ) array_shift( $parts );
    $text = trim( preg_replace( '/^(Home\s+)+/i', '', implode( ' ', $parts ) ) );
    if ( strlen( $text ) < 60 || false !== strpos( substr( $text, 0, 155 ), '|' ) ) return '';
    if ( strlen( $text ) <= 155 ) return $text;
    $cut = substr( $text, 0, 155 );
    $sp  = strrpos( $cut, ' ' );
    return rtrim( substr( $cut, 0, $sp ? $sp : 155 ), ' ,;:-' ) . '.';
}

/* Descriptions for pages whose saved text was missing or unusable. */
function nss_page_meta_map() {
    return array(
        'privacy-policy'              => 'How NSS Laptop Parts collects, uses and protects your personal data when you browse, order parts or book a laptop repair.',
        'terms-conditions'            => 'Terms for buying laptop parts and repair services from NSS Laptop Parts: orders, pricing, payments, delivery, returns and warranty.',
        'return-refund-policy'        => 'Return a laptop part within 7 days of delivery. What can be returned, how to raise a request and when your refund is paid.',
        'shipping-return'             => 'Free delivery across India, dispatch in 1-3 business days, Cash on Delivery and 7-day replacement for faulty parts on laptop parts from NSS.',
        'shipping-policy'             => 'Free delivery across India on every order. Dispatch in 1-3 business days, Cash on Delivery available, and damaged parcels replaced or refunded.',
        'disclaimer'                  => 'Disclaimer for NSS Laptop Parts: product information, brand names, prices and the limits of our liability.',
        'laptop-repair-services-mumbai' => 'Laptop repair and laptop parts in Mumbai. Walk in at NSS Dadar West, Thane or Navi Mumbai, or book doorstep pickup.',
    );
}

function nss_generate_meta_desc() {
    if ( is_front_page() ) {
        return 'Buy laptop parts online in India — batteries, screens, keyboards, chargers & more. All major brands. Fast shipping. NSS Laptop Parts.';
    }
    if ( nss_is_product() ) {
        $product = nss_get_current_product();
        if ( ! $product ) return get_bloginfo( 'description' );
        $name  = $product->get_name();
        $brand = nss_get_product_brand( $product );
        $price = (float) $product->get_price();
        $from  = $price > 0 ? " from \u{20B9}" . number_format( $price, 0, '.', ',' ) : '';
        $type  = function_exists( 'nss_pp_type' ) ? nss_pp_type( $product ) : 'part';
        if ( 'service' === $type ) {
            $part = function_exists( 'nss_pp_service_label' ) ? strtolower( nss_pp_service_label( $name, $brand ) ) : 'laptop';
            return trim( ( $brand ? $brand . ' ' : '' ) . 'laptop ' . $part . ' repair' ) . $from . '. Doorstep pickup or walk in at ' . ( function_exists( 'nss_sc_count' ) ? nss_sc_count() : 9 ) . ' NSS service centres. Book on WhatsApp.';
        }
        if ( 'refurb' === $type ) {
            return 'Buy ' . $name . $from . '. Checked by NSS technicians, free delivery across India, Cash on Delivery and 7-day replacement.';
        }
        return 'Buy ' . $name . $from . ' at NSS Laptop Parts. Free delivery across India, Cash on Delivery, 7-day replacement. Send your model number to confirm fit.';
    }
    if ( nss_is_product_category() ) {
        $term = get_queried_object();
        if ( function_exists( 'nss_cat_in_tree' ) && nss_cat_in_tree( $term ) ) return nss_cat_auto_description( $term );
        return 'Shop ' . $term->name . ' at NSS Laptop Parts. Parts for all major laptop brands. Fast India-wide delivery.';
    }
    if ( nss_is_shop() ) {
        return 'NSS Laptop Parts — Buy laptop batteries, screens, keyboards, chargers & accessories online. All major brands. Fast India delivery.';
    }
    /* Repair-cost hub and brand pages */
    if ( function_exists( 'nss_rc_current_key' ) && ( $key = nss_rc_current_key() ) ) {
        if ( 'hub' === $key ) {
            return 'Laptop repair prices for HP, Dell, Lenovo, Asus, Acer, MacBook, Surface and MSI. ' . nss_rc_city_phrase() . '. Call or WhatsApp NSS.';
        }
        $b = nss_rc_brands();
        $label = isset( $b[ $key ]['label'] ) ? $b[ $key ]['label'] : '';
        return $label . ' laptop repair prices for battery, screen, keyboard, motherboard, charging and more. ' . nss_rc_city_phrase() . '. Call or WhatsApp NSS.';
    }
    /* Pages with written descriptions */
    if ( is_page() ) {
        $o = get_queried_object();
        $map = nss_page_meta_map();
        if ( $o && isset( $map[ $o->post_name ] ) ) return $map[ $o->post_name ];
    }
    /* Policy and other pages: their own text */
    if ( is_singular() ) {
        $from = nss_meta_from_content( get_queried_object_id() );
        if ( '' !== $from ) return $from;
        $t = wp_strip_all_tags( get_the_title( get_queried_object_id() ) );
        if ( '' !== $t ) return $t . ' - NSS Laptop Parts, the parts division of NSS Laptop Service Center. Laptop parts, repairs and refurbished laptops, delivered across India.';
    }
    return 'NSS Laptop Parts — Laptop spare parts and accessories. All major brands. Fast delivery across India.';
}

/* =====================================================
   4. FIX TITLE — replace "Home - NSS Laptop Parts"
   ===================================================== */
add_filter( 'rank_math/frontend/title', 'nss_fix_title', 20 );
function nss_fix_title( $title ) {
    if ( is_front_page() && ( $title === 'Home - NSS Laptop Parts' || $title === 'Home' ) ) {
        return 'Buy Laptop Parts Online in India | NSS Laptop Parts';
    }
    return $title;
}

/* Use WooCommerce's existing archive heading instead of adding a second H1. */
add_filter( 'woocommerce_page_title', 'nss_shop_page_title' );
function nss_shop_page_title( $title ) {
    return nss_is_shop() ? 'Laptop Parts & Accessories' : $title;
}

/* =====================================================
   6. CANONICAL — cost page variant deduplication
   For -replacement-cost and -repair-cost variants,
   set canonical to the base -cost URL.
   ===================================================== */
add_filter( 'rank_math/frontend/canonical', 'nss_fix_cost_canonical', 20 );
function nss_fix_cost_canonical( $canonical ) {
    if ( ! nss_is_product() ) return $canonical;

    $product = nss_get_current_product();
    if ( ! $product ) return $canonical;
    $slug = $product->get_slug();

    /* If slug ends in -replacement-cost or -repair-cost,
       point canonical at the -cost variant */
    if ( preg_match( '/^(.+)-replacement-cost$/', $slug, $m ) ) {
        $base_slug = $m[1] . '-cost';
        $base      = get_page_by_path( $base_slug, OBJECT, 'product' );
        if ( $base && 'publish' === $base->post_status ) return get_permalink( $base->ID );
    }
    if ( preg_match( '/^(.+)-repair-cost$/', $slug, $m ) ) {
        $base_slug = $m[1] . '-cost';
        $base      = get_page_by_path( $base_slug, OBJECT, 'product' );
        if ( $base && 'publish' === $base->post_status ) return get_permalink( $base->ID );
    }

    return $canonical;
}

/* =====================================================
   7. NOINDEX — cost page variants (not canonical)
   ===================================================== */
add_filter( 'rank_math/robots', 'nss_noindex_cost_variants', 20 );
function nss_noindex_cost_variants( $robots ) {
    if ( ! nss_is_product() ) return $robots;

    // Keep unique repair listings indexable when no published base listing exists.
    $canonical = nss_fix_cost_canonical( get_permalink( get_queried_object_id() ) );
    if ( $canonical !== get_permalink( get_queried_object_id() ) ) {
        $robots['index'] = 'noindex';
        $robots['follow'] = 'follow';
    }
    return $robots;
}

/* =====================================================
   8. REMOVE ELEMENTOR-HF FROM SITEMAP
   ===================================================== */
add_filter( 'rank_math/sitemap/exclude_post_type', 'nss_exclude_elementor_hf_sitemap', 10, 2 );
function nss_exclude_elementor_hf_sitemap( $exclude, $post_type ) {
    if ( 'elementor_library' === $post_type ) return true;
    if ( 'e-floating-buttons' === $post_type ) return true;
    return $exclude;
}

