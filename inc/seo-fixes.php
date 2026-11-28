<?php
/**
 * SEO fixes from the 16 Nov 2026 site audit.
 *
 *  1. Broken category URLs -> 301 to the category's real address
 *  2. Thin category that repeats a single product -> 301 to the product
 *  3. Duplicate products -> 301 to the original
 *  4. Wishlist page (feature removed) -> 301 to the shop; out of the sitemap
 *  5. Sitemap: drop theme header/footer templates and the wishlist page
 *  6. Titles longer than Google shows -> shorter brand suffix
 *  7. Product search pages: their own heading and title
 *  8. Pages with no H1 -> first content heading becomes the H1
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =====================================================
   1-4. REDIRECTS
   ===================================================== */

/* Duplicate products: copy slug => original slug. The copies are drafted in WordPress. */
function nss_seo_duplicate_products() {
    return array(
        'hp-15s-du0094tu-laptop-display-screen-2' => 'hp-15s-du0094tu-laptop-display-screen',
        'adapter-for-macbook-pro-13-a1278-a1181-a1150-a1151-a1172-a1184-a1185-2' => 'adapter-for-macbook-pro-13-a1278-a1181-a1150-a1151-a1172-a1184-a1185',
    );
}

/* A slug as WordPress stores it: lowercase, special characters %-encoded. */
function nss_seo_slug_variants( $seg ) {
    $raw     = strtolower( rawurldecode( $seg ) );
    $plain   = str_replace( array( "\xE2\x80\x91", "\xE2\x80\x90", "\xE2\x80\x93" ), '-', $raw ); /* non-breaking / unicode hyphens */
    $out     = array( $raw, strtolower( rawurlencode( $raw ) ), $plain, sanitize_title( $plain ) );
    return array_values( array_unique( array_filter( $out ) ) );
}

add_action( 'template_redirect', 'nss_seo_redirects', 2 );
function nss_seo_redirects() {
    if ( is_admin() || wp_doing_ajax() ) return;
    $path = trim( (string) parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ), '/' );
    if ( '' === $path ) return;
    $here = '/' . $path . '/';

    /* 3. Duplicate products */
    if ( 0 === strpos( $path, 'product/' ) ) {
        $map  = nss_seo_duplicate_products();
        $slug = substr( $path, 8 );
        if ( isset( $map[ $slug ] ) ) {
            wp_safe_redirect( home_url( '/product/' . $map[ $slug ] . '/' ), 301, 'NSS' );
            exit;
        }
        return;
    }

    /* 4. Wishlist page */
    if ( 'wishlist' === $path && function_exists( 'wc_get_page_permalink' ) ) {
        wp_safe_redirect( wc_get_page_permalink( 'shop' ), 301, 'NSS' );
        exit;
    }

    /* 2. Category whose slug is also a published product (e.g. /hp-laptop-fan-cost/) */
    if ( is_tax( 'product_cat' ) ) {
        $term = get_queried_object();
        if ( $term && ! empty( $term->slug ) ) {
            $p = get_page_by_path( $term->slug, OBJECT, 'product' );
            if ( $p && 'publish' === $p->post_status ) {
                wp_safe_redirect( get_permalink( $p ), 301, 'NSS' );
                exit;
            }
        }
        return;
    }

    /* 1. Broken category URL: old /product-category/... paths, nested paths,
       and slugs written with special hyphens. Match on the last segment. */
    if ( ! is_404() ) return;
    $segs = array_reverse( explode( '/', $path ) );
    foreach ( $segs as $i => $seg ) {
        if ( $i > 3 || in_array( $seg, array( 'product-category', 'shop' ), true ) ) break;
        foreach ( nss_seo_slug_variants( $seg ) as $slug ) {
            $t = get_term_by( 'slug', $slug, 'product_cat' );
            if ( ! $t || is_wp_error( $t ) ) continue;
            $link = get_term_link( $t );
            if ( is_wp_error( $link ) ) continue;
            $to = (string) parse_url( $link, PHP_URL_PATH );
            if ( strtolower( rawurldecode( $to ) ) === strtolower( rawurldecode( $here ) ) ) continue; /* no loop */
            wp_safe_redirect( $link, 301, 'NSS' );
            exit;
        }
    }
}

/* =====================================================
   5. SITEMAP
   ===================================================== */
/* The sitemap is small (about 300 URLs); build it fresh so these rules
   and new pages show up without clearing Rank Math's cache by hand. */
add_filter( 'rank_math/sitemap/enable_caching', '__return_false' );

add_filter( 'rank_math/sitemap/exclude_post_type', 'nss_seo_sitemap_types', 20, 2 );
function nss_seo_sitemap_types( $exclude, $type ) {
    if ( in_array( $type, array( 'elementor-hf', 'elementor_library', 'e-floating-buttons', 'shopengine-template', 'elementskit_template', 'elementskit_content' ), true ) ) return true;
    return $exclude;
}

add_filter( 'rank_math/sitemap/entry', 'nss_seo_sitemap_entry', 20, 3 );
function nss_seo_sitemap_entry( $url, $type, $object ) {
    if ( 'post' === $type && is_object( $object ) ) {
        if ( isset( $object->post_type ) && 'elementor-hf' === $object->post_type ) return false;
        if ( isset( $object->post_name ) && in_array( $object->post_name, array( 'wishlist', 'cart', 'checkout', 'my-account' ), true ) ) return false;
        if ( isset( $object->post_name ) && isset( $object->post_type ) && 'product' === $object->post_type
            && isset( nss_seo_duplicate_products()[ $object->post_name ] ) ) return false;
    }
    if ( 'term' === $type && is_object( $object ) && ! empty( $object->slug ) && isset( $object->taxonomy ) && 'product_cat' === $object->taxonomy ) {
        /* Slugs with a special hyphen do not open (404) until renamed */
        if ( false !== stripos( $object->slug, '%e2%80%9' ) ) return false;
        $p = get_page_by_path( $object->slug, OBJECT, 'product' );
        if ( $p && 'publish' === $p->post_status ) return false;
    }
    return $url;
}

/* =====================================================
   6. TITLE LENGTH
   Google shows about 60 characters. When a title is longer, swap the
   " - NSS Laptop Parts" suffix for " | NSS", or drop it.
   ===================================================== */
add_filter( 'rank_math/frontend/title', 'nss_seo_title_length', 40 );
function nss_seo_title_length( $title ) {
    if ( is_front_page() ) return $title;
    $title = (string) $title;
    $len = function_exists( 'mb_strlen' ) ? mb_strlen( $title ) : strlen( $title );
    if ( $len <= 60 ) return $title;
    if ( ! preg_match( '/^(.*?)\s*[-|\x{2013}\x{2014}]\s*NSS Laptop Parts$/u', $title, $m ) ) return $title;
    $base = trim( $m[1] );
    $blen = function_exists( 'mb_strlen' ) ? mb_strlen( $base ) : strlen( $base );
    return $blen + 6 <= 60 ? $base . ' | NSS' : $base;
}

/* =====================================================
   7. PRODUCT SEARCH
   ===================================================== */
add_filter( 'woocommerce_page_title', 'nss_seo_search_heading', 30 );
function nss_seo_search_heading( $title ) {
    if ( ! is_search() ) return $title;
    $q = trim( get_search_query() );
    return '' === $q ? 'Search results' : 'Search results for "' . $q . '"';
}
/* The theme's banner shows the shop page's title on search results. */
add_filter( 'the_title', 'nss_seo_search_banner_title', 30, 2 );
function nss_seo_search_banner_title( $title, $id = 0 ) {
    if ( is_admin() || ! is_search() || ! function_exists( 'wc_get_page_id' ) ) return $title;
    if ( (int) $id !== (int) wc_get_page_id( 'shop' ) ) return $title;
    return nss_seo_search_heading( $title );
}
add_filter( 'rank_math/frontend/title', 'nss_seo_search_title', 45 );
function nss_seo_search_title( $title ) {
    if ( ! is_search() ) return $title;
    $q = trim( get_search_query() );
    return ( '' === $q ? 'Search results' : 'Search results for ' . $q ) . ' | NSS Laptop Parts';
}

/* =====================================================
   8. ONE H1 PER PAGE
   Some Elementor pages (city repair pages, refurbished landing pages,
   policy pages) style their title as an H2. Called from the page buffer
   in inc/header-footer.php: when the page has no H1, the first Elementor
   heading in the content becomes the H1 (same classes, so same look).
   ===================================================== */
function nss_seo_ensure_h1( $html ) {
    if ( ! is_string( $html ) || '' === $html ) return $html;
    /* Product search: the banner shows the shop title; show the search instead. */
    if ( is_search() ) {
        $label = esc_html( nss_seo_search_heading( '' ) );
        $html = preg_replace_callback( '#(<(h[1-6]|div)\s[^>]*class="[^"]*kitify-breadcrumbs__title[^"]*"[^>]*>)(.*?)(</\2>)#is', function ( $m ) use ( $label ) {
            return $m[1] . $label . $m[4];
        }, $html, 1 );
    }
    if ( is_admin() || is_feed() || ! ( is_singular() || is_tax() || is_post_type_archive() ) ) return $html;
    if ( preg_match( '/<h1[\s>]/i', $html ) ) return $html;

    /* The page title in the theme's breadcrumb banner, when there is one */
    $n = 0;
    $out = preg_replace( '#<(h[2-6]|div)(\s[^>]*class="[^"]*kitify-breadcrumbs__title[^"]*"[^>]*)>(.*?)</\1>#is', '<h1$2>$3</h1>', $html, 1, $n );
    if ( $n ) return $out;

    $start = stripos( $html, 'site-content' );
    if ( false === $start ) $start = stripos( $html, '<main' );
    if ( false === $start ) return $html;
    $head = substr( $html, 0, $start );
    $body = substr( $html, $start );

    $done = 0;
    $body = preg_replace( '#<h2(\s[^>]*class="[^"]*elementor-heading-title[^"]*"[^>]*)>(.*?)</h2>#is', '<h1$1>$2</h1>', $body, 1, $done );
    if ( ! $done ) {
        $body = preg_replace( '#<h2(\s[^>]*)?>(.*?)</h2>#is', '<h1$1>$2</h1>', $body, 1, $done );
    }
    return $done ? $head . $body : $html;
}

/* =====================================================
   9. TEXT CORRECTIONS ON ELEMENTOR PAGES
   Built in Elementor, so their text is not editable through the REST API.
   Exact-string corrections, applied in the page buffer, page by page.
   ===================================================== */
function nss_seo_text_corrections() {
    return array(
        /* /shipping-return/ : return window is 7 days sitewide */
        'shipping-return' => array(
            'reported within 3 days of delivery' => 'reported within 7 days of delivery',
        ),
        /* /laptop-repair-in-bangalore/ : Bangalore is served by a partner centre */
        'laptop-repair-in-bangalore' => array(
            'NSS Laptop Service Center Bangalore' => 'NSS laptop repair in Bangalore, through our partner service centre',
            'Absolutely! You can visit our nearest branch without an appointment. Call ahead for faster service.' => 'Bangalore repairs are handled by an NSS partner service centre. Call or WhatsApp us first and we will share the address, or book doorstep pickup.',
        ),
    );
}
function nss_seo_apply_text_corrections( $html ) {
    if ( ! is_string( $html ) || '' === $html || ! is_page() ) return $html;
    $o = get_queried_object();
    if ( ! $o || empty( $o->post_name ) ) return $html;
    $all = nss_seo_text_corrections();
    if ( empty( $all[ $o->post_name ] ) ) return $html;
    return strtr( $html, $all[ $o->post_name ] );
}
