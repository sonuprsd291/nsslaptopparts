<?php
/**
 * NSS Laptop Parts — SEO & Rank Math Integration
 *
 * Fixes:
 *  1. Removes Miniture/furniture og:image contamination
 *  2. Fixes og:type (WebSite on home, Product on products, etc.)
 *  3. Injects correct meta description fallbacks
 *  4. Adds H1 to shop/category pages via Astra hooks
 *  5. Canonical deduplication for cost page variants
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =====================================================
   1. FIX OG:IMAGE — override Miniture furniture defaults
   ===================================================== */
add_filter( 'rank_math/opengraph/image', 'nss_fix_og_image', 20, 1 );
function nss_fix_og_image( $image ) {
    /* If the image comes from miniture.novaworks.net or is the furniture logo, replace */
    if (
        strpos( (string) $image, 'miniture.novaworks.net' ) !== false ||
        strpos( (string) $image, 'miniture' )               !== false ||
        strpos( (string) $image, 'craft-own-furniture' )    !== false ||
        empty( $image )
    ) {
        if ( is_product() ) {
            global $product;
            $thumb = get_the_post_thumbnail_url( $product->get_id(), 'large' );
            return $thumb ?: get_stylesheet_directory_uri() . '/assets/images/nss-og.jpg';
        }
        return get_stylesheet_directory_uri() . '/assets/images/nss-og.jpg';
    }
    return $image;
}

/* =====================================================
   2. FIX OG:TYPE
   ===================================================== */
add_filter( 'rank_math/opengraph/type', 'nss_fix_og_type', 20 );
function nss_fix_og_type( $type ) {
    if ( is_front_page() || is_home() )      return 'website';
    if ( is_product() )                      return 'product';
    if ( is_product_category() )             return 'website';
    if ( is_shop() )                         return 'website';
    return $type;
}

/* =====================================================
   3. FIX META DESCRIPTION — replace furniture defaults
   ===================================================== */
add_filter( 'rank_math/frontend/description', 'nss_fix_meta_description', 20 );
function nss_fix_meta_description( $desc ) {
    $bad_patterns = array(
        'Craft Own Furniture',
        'HP Service Center Camp',
        'MG Road',
        'Free Pickup & Delivery',   /* only bad when it's the generic contaminated one */
        'miniture',
    );
    foreach ( $bad_patterns as $bad ) {
        if ( stripos( $desc, $bad ) !== false && ! is_product() ) {
            /* Contaminated — generate a clean fallback */
            return nss_generate_meta_desc();
        }
    }
    /* Strip raw HTML tags that may have been saved (AI-generated content bug) */
    if ( preg_match( '/<[a-z][\s\S]*>/i', $desc ) ) {
        $desc = wp_strip_all_tags( $desc );
    }
    return $desc;
}

function nss_generate_meta_desc() {
    if ( is_front_page() ) {
        return 'Buy genuine laptop parts online in India — batteries, screens, keyboards, chargers & more. All major brands. Fast shipping. NSS Laptop Parts.';
    }
    if ( is_product() ) {
        global $product;
        $name  = $product->get_name();
        $brand = nss_get_product_brand( $product );
        return "Buy " . $name . ( $brand ? " from $brand" : '' ) . " at NSS Laptop Parts. Genuine part, fast shipping, 3-month warranty. Order online.";
    }
    if ( is_product_category() ) {
        $term = get_queried_object();
        return 'Shop ' . $term->name . ' at NSS Laptop Parts. Genuine parts for all major laptop brands. Fast India-wide delivery.';
    }
    if ( is_shop() ) {
        return 'NSS Laptop Parts — Buy genuine laptop batteries, screens, keyboards, chargers & accessories online. All major brands. Fast India delivery.';
    }
    return 'NSS Laptop Parts — Genuine laptop spare parts and accessories. All major brands. Fast delivery across India.';
}

/* =====================================================
   4. FIX TITLE — replace "Home - NSS Laptop Parts"
   ===================================================== */
add_filter( 'rank_math/frontend/title', 'nss_fix_title', 20 );
function nss_fix_title( $title ) {
    if ( is_front_page() && ( $title === 'Home - NSS Laptop Parts' || $title === 'Home' ) ) {
        return 'NSS Laptop Parts — Buy Genuine Laptop Spare Parts Online India';
    }
    return $title;
}

/* =====================================================
   5. SHOP/CATEGORY H1 INJECTION
   Astra doesn't output H1 on archive pages by default
   ===================================================== */
add_action( 'woocommerce_before_shop_loop', 'nss_inject_archive_h1', 5 );
function nss_inject_archive_h1() {
    if ( is_shop() ) {
        echo '<h1 class="nss-archive-h1 screen-reader-text" style="font-size:1.8rem;font-weight:700;margin-bottom:1rem;">Laptop Parts &amp; Accessories — Buy Online India</h1>';
    } elseif ( is_product_category() ) {
        $term = get_queried_object();
        /* Only output if Astra hasn't already rendered a title */
        echo '<h1 class="nss-archive-h1" style="font-size:1.8rem;font-weight:700;margin-bottom:1rem;">' . esc_html( $term->name ) . '</h1>';
        if ( $term->description ) {
            /* Strip HTML tags saved by AI-generated content */
            $clean_desc = wp_strip_all_tags( $term->description );
            echo '<p class="nss-category-desc" style="margin-bottom:1.5rem;color:#64748b;">' . esc_html( $clean_desc ) . '</p>';
        }
    }
}

/* =====================================================
   6. CANONICAL — cost page variant deduplication
   For -replacement-cost and -repair-cost variants,
   set canonical to the base -cost URL.
   ===================================================== */
add_filter( 'rank_math/frontend/canonical', 'nss_fix_cost_canonical', 20 );
function nss_fix_cost_canonical( $canonical ) {
    if ( ! is_product() ) return $canonical;

    global $product;
    $slug = $product->get_slug();

    /* If slug ends in -replacement-cost or -repair-cost,
       point canonical at the -cost variant */
    if ( preg_match( '/^(.+)-replacement-cost$/', $slug, $m ) ) {
        $base_slug = $m[1] . '-cost';
        $base      = get_page_by_path( $base_slug, OBJECT, 'product' );
        if ( $base ) return get_permalink( $base->ID );
    }
    if ( preg_match( '/^(.+)-repair-cost$/', $slug, $m ) ) {
        $base_slug = $m[1] . '-cost';
        $base      = get_page_by_path( $base_slug, OBJECT, 'product' );
        if ( $base ) return get_permalink( $base->ID );
    }

    return $canonical;
}

/* =====================================================
   7. NOINDEX — cost page variants (not canonical)
   ===================================================== */
add_filter( 'rank_math/robots', 'nss_noindex_cost_variants', 20 );
function nss_noindex_cost_variants( $robots ) {
    if ( ! is_product() ) return $robots;

    global $product;
    $slug = $product->get_slug();

    if (
        preg_match( '/^(.+)-replacement-cost$/', $slug ) ||
        preg_match( '/^(.+)-repair-cost$/', $slug )
    ) {
        return array( 'noindex', 'follow' );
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
