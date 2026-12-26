<?php
/**
 * NSS Laptop Parts — Miniture Child Theme Functions
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =====================================================
   ENQUEUE CHILD STYLES
   Miniture enqueues its own CSS — we just add ours on top.
   ===================================================== */
add_action( 'wp_enqueue_scripts', 'nss_enqueue_styles', 20 );
function nss_enqueue_styles() {
    wp_enqueue_style(
        'nss-child-style',
        get_stylesheet_uri(),
        array( 'nova-miniture-styles' ),
        wp_get_theme()->get( 'Version' )
    );
}

/* =====================================================
   LOAD INCLUDES
   ===================================================== */
require_once get_stylesheet_directory() . '/inc/helpers.php';
require_once get_stylesheet_directory() . '/inc/schema.php';
require_once get_stylesheet_directory() . '/inc/content.php';
require_once get_stylesheet_directory() . '/inc/seo.php';
require_once get_stylesheet_directory() . '/inc/product-page.php';
require_once get_stylesheet_directory() . '/inc/redirects.php';
require_once get_stylesheet_directory() . '/inc/header-footer.php';
require_once get_stylesheet_directory() . '/inc/repair-cost.php';
require_once get_stylesheet_directory() . '/inc/category-pages.php';
require_once get_stylesheet_directory() . '/inc/category-copy.php';
require_once get_stylesheet_directory() . '/inc/repair-types.php';
require_once get_stylesheet_directory() . '/inc/service-centres.php';
require_once get_stylesheet_directory() . '/inc/city-pages.php';
require_once get_stylesheet_directory() . '/inc/shop-page.php';
require_once get_stylesheet_directory() . '/inc/company-pages.php';
require_once get_stylesheet_directory() . '/inc/cart-checkout.php';
require_once get_stylesheet_directory() . '/inc/seo-fixes.php';
require_once get_stylesheet_directory() . '/inc/home-seo.php';
require_once get_stylesheet_directory() . '/inc/white-photos.php';
require_once get_stylesheet_directory() . '/inc/home-page.php';
require_once get_stylesheet_directory() . '/inc/part-search.php';
require_once get_stylesheet_directory() . '/inc/listing-text.php';
require_once get_stylesheet_directory() . '/inc/product-data.php';
require_once get_stylesheet_directory() . '/inc/product-specs.php';
require_once get_stylesheet_directory() . '/inc/merchant-feed.php';
require_once get_stylesheet_directory() . '/inc/product-links.php';
require_once get_stylesheet_directory() . '/inc/product-faqs.php';
require_once get_stylesheet_directory() . '/inc/model-check.php';
require_once get_stylesheet_directory() . '/inc/stock-app.php';
require_once get_stylesheet_directory() . '/inc/product-view.php';
require_once get_stylesheet_directory() . '/inc/speed.php';
require_once get_stylesheet_directory() . '/inc/policy-pages.php';
require_once get_stylesheet_directory() . '/inc/ga4-tracking.php';
require_once get_stylesheet_directory() . '/inc/site-verification.php';

/* Trust badges, booking box and the "Repair Enquiry & FAQs" tab were
 * replaced by the v3 buy box and content in inc/product-page.php. */

/* =====================================================
   BODY CLASS — adds nss-cost-page for targeting
   ===================================================== */
add_filter( 'body_class', 'nss_body_classes' );
function nss_body_classes( $classes ) {
    if ( nss_is_product() ) {
        $product = nss_get_current_product();
        if ( ! $product ) return $classes;
        if ( function_exists( 'nss_is_cost_page' ) && nss_is_cost_page( $product ) ) {
            $classes[] = 'nss-cost-page';
        } else {
            $classes[] = 'nss-parts-page';
        }
    }
    return $classes;
}

/* Let WordPress and WooCommerce preserve their script dependency order. */
