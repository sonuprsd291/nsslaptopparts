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

/* =====================================================
   TRUST BADGES ON PRODUCT PAGES
   ===================================================== */
add_action( 'woocommerce_single_product_summary', 'nss_trust_badges', 25 );
function nss_trust_badges() {
    $product = nss_get_current_product();
    if ( ! $product ) return;
    $is_cost = function_exists( 'nss_is_cost_page' ) && nss_is_cost_page( $product );
    ?>
    <div class="nss-trust-badges">
        <?php if ( $is_cost ) : ?>
            <span class="nss-trust-badge">✓ Model Compatibility Help</span>
            <span class="nss-trust-badge">✓ Repair Enquiries Welcome</span>
            <span class="nss-trust-badge">✓ Genuine Parts Used</span>
            <span class="nss-trust-badge">✓ Phone &amp; Email Support</span>
        <?php else : ?>
            <span class="nss-trust-badge">✓ Genuine Part</span>
            <span class="nss-trust-badge">✓ Warranty Support</span>
            <span class="nss-trust-badge">✓ Pan-India Shipping</span>
            <span class="nss-trust-badge">✓ Compatibility Support</span>
        <?php endif; ?>
    </div>
    <?php
}

/* =====================================================
   BOOKING CTA ON COST PAGES
   ===================================================== */
function nss_booking_cta_box() {
    $product = nss_get_current_product();
    if ( ! $product ) return;
    if ( ! function_exists( 'nss_is_cost_page' ) ) return;
    if ( ! nss_is_cost_page( $product ) ) return;

    $name = $product->get_name();
    $booking_url = add_query_arg( 'service', $name, home_url( '/contact-us/' ) );
    ?>
    <div class="nss-booking-cta">
        <h3>Enquire About <?php echo esc_html( $name ); ?></h3>
        <p>Confirm model compatibility, availability, pricing, and repair options with our team.</p>
        <a href="<?php echo esc_url( $booking_url ); ?>" class="nss-cta-btn">
            Enquire About This Repair
        </a>
    </div>
    <?php
}

/* =====================================================
   FAQ ACCORDION ON COST PAGES (visible HTML)
   ===================================================== */
function nss_faq_accordion() {
    $product = nss_get_current_product();
    if ( ! $product ) return;
    if ( ! function_exists( 'nss_is_cost_page' ) ) return;
    if ( ! nss_is_cost_page( $product ) ) return;

    $faqs = nss_service_faqs( $product );
    ?>
    <div class="nss-faq">
        <h2 style="font-size:1.3rem;font-weight:700;margin-bottom:1rem;">Frequently Asked Questions</h2>
        <?php foreach ( $faqs as $faq ) : ?>
        <details class="nss-faq__item">
            <summary class="nss-faq__question"><?php echo esc_html( $faq['q'] ); ?></summary>
            <div class="nss-faq__answer"><?php echo esc_html( $faq['a'] ); ?></div>
        </details>
        <?php endforeach; ?>
    </div>
    <?php
}

/* Miniture's product template renders WooCommerce tabs but skips the usual
 * after-summary hooks. Use a tab so visible FAQs match the FAQ JSON-LD. */
add_filter( 'woocommerce_product_tabs', 'nss_repair_product_tab' );
function nss_repair_product_tab( $tabs ) {
    $product = nss_get_current_product();
    if ( ! nss_is_cost_page( $product ) ) return $tabs;
    $tabs['nss_repair'] = array(
        'title' => 'Repair Enquiry & FAQs',
        'priority' => 15,
        'callback' => 'nss_render_repair_tab',
    );
    return $tabs;
}
function nss_render_repair_tab() {
    nss_booking_cta_box();
    nss_faq_accordion();
}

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
