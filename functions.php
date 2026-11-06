<?php
/**
 * NSS Laptop Parts — Child Theme Functions
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =====================================================
   ENQUEUE PARENT (ASTRA) + CHILD STYLES
   ===================================================== */
add_action( 'wp_enqueue_scripts', 'nss_enqueue_styles' );
function nss_enqueue_styles() {
    /* Astra parent stylesheet */
    wp_enqueue_style(
        'astra-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme( 'astra' )->get( 'Version' )
    );
    /* Child theme stylesheet */
    wp_enqueue_style(
        'nss-child-style',
        get_stylesheet_uri(),
        array( 'astra-style' ),
        wp_get_theme()->get( 'Version' )
    );
}

/* =====================================================
   LOAD INCLUDES
   ===================================================== */
require_once get_stylesheet_directory() . '/inc/schema.php';
require_once get_stylesheet_directory() . '/inc/seo.php';

/* =====================================================
   WOOCOMMERCE SUPPORT DECLARATIONS
   ===================================================== */
add_action( 'after_setup_theme', 'nss_woocommerce_support' );
function nss_woocommerce_support() {
    add_theme_support( 'woocommerce', array(
        'thumbnail_image_width' => 480,
        'single_image_width'    => 600,
        'product_grid'          => array(
            'default_columns' => 4,
            'min_columns'     => 2,
            'max_columns'     => 6,
            'default_rows'    => 4,
        ),
    ) );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
}

/* =====================================================
   TRUST BADGES ON PRODUCT PAGES
   ===================================================== */
add_action( 'woocommerce_single_product_summary', 'nss_trust_badges', 25 );
function nss_trust_badges() {
    global $product;
    $is_cost = function_exists( 'nss_is_cost_page' ) && nss_is_cost_page( $product );
    ?>
    <div class="nss-trust-badges">
        <?php if ( $is_cost ) : ?>
            <span class="nss-trust-badge">✓ Free Doorstep Pickup</span>
            <span class="nss-trust-badge">✓ 3-Month Service Warranty</span>
            <span class="nss-trust-badge">✓ Genuine Parts Used</span>
            <span class="nss-trust-badge">✓ Same-Day Diagnosis</span>
        <?php else : ?>
            <span class="nss-trust-badge">✓ Genuine Part</span>
            <span class="nss-trust-badge">✓ 3-Month Warranty</span>
            <span class="nss-trust-badge">✓ Pan-India Shipping</span>
            <span class="nss-trust-badge">✓ Cash on Delivery</span>
        <?php endif; ?>
    </div>
    <?php
}

/* =====================================================
   BOOKING CTA ON COST PAGES
   ===================================================== */
add_action( 'woocommerce_after_single_product_summary', 'nss_booking_cta_box', 5 );
function nss_booking_cta_box() {
    global $product;
    if ( ! function_exists( 'nss_is_cost_page' ) ) return;
    if ( ! nss_is_cost_page( $product ) ) return;

    $name = $product->get_name();
    ?>
    <div class="nss-booking-cta">
        <h3>Book Your <?php echo esc_html( $name ); ?> Now</h3>
        <p>Free pickup &amp; delivery &middot; Genuine parts &middot; 3-month warranty &middot; Transparent pricing</p>
        <a href="#" class="nss-cta-btn" onclick="document.querySelector('.woocommerce-cart-form, .single_add_to_cart_button')?.click(); return false;">
            Book Repair Service
        </a>
    </div>
    <?php
}

/* =====================================================
   FAQ ACCORDION ON COST PAGES (visible HTML)
   The JSON-LD schema is in inc/schema.php.
   This renders the visible accordion for users.
   ===================================================== */
add_action( 'woocommerce_after_single_product_summary', 'nss_faq_accordion', 15 );
function nss_faq_accordion() {
    global $product;
    if ( ! function_exists( 'nss_is_cost_page' ) ) return;
    if ( ! nss_is_cost_page( $product ) ) return;

    $name  = $product->get_name();
    $brand = function_exists( 'nss_get_product_brand' ) ? ( nss_get_product_brand( $product ) ?: 'laptop' ) : 'laptop';
    $part  = function_exists( 'nss_get_part_type' ) ? nss_get_part_type( $name ) : 'part';
    $price = $product->get_price() ? '₹' . number_format( (float) $product->get_price(), 0 ) : 'varies by model';

    $faqs = array(
        array(
            'q' => 'What does the ' . $name . ' include?',
            'a' => 'The service includes free diagnosis, genuine ' . $part . ' replacement, labour, and a 3-month warranty. We use brand-compatible or OEM parts for best performance.',
        ),
        array(
            'q' => 'How much does ' . $brand . ' ' . $part . ' replacement cost?',
            'a' => 'The ' . $brand . ' ' . $part . ' replacement cost starts at approximately ' . $price . '. The exact price depends on your laptop model and part availability. We provide a free estimate after diagnosis.',
        ),
        array(
            'q' => 'How long does the repair take?',
            'a' => 'Most ' . $part . ' replacements are completed in 2–4 hours at our service center. For pickup-delivery orders, turnaround is typically 24–48 hours.',
        ),
        array(
            'q' => 'Is there a warranty on the repair?',
            'a' => 'Yes. All repairs at NSS Laptop Service Center include a 3-month warranty on parts and 1-month warranty on labour.',
        ),
        array(
            'q' => 'Do you offer free pickup in my city?',
            'a' => 'Yes! We offer free doorstep pickup and delivery for laptop repairs across Pune, Mumbai, and Bangalore.',
        ),
    );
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

/* =====================================================
   REMOVE NOVAWORKS / MINITURE BRANDING HOOKS
   These contaminate og:image and og:description.
   ===================================================== */
add_action( 'init', 'nss_remove_miniture_hooks', 20 );
function nss_remove_miniture_hooks() {
    /* Remove any Miniture-specific wp_head hooks if they exist */
    remove_action( 'wp_head', 'miniture_opengraph', 10 );
    remove_action( 'wp_head', 'novaworks_opengraph', 10 );
    /* Remove inline og tags the parent theme may add */
    remove_action( 'wp_head', 'miniture_add_meta_tags', 10 );
}

/* =====================================================
   WOOCOMMERCE: SHOW PRODUCTS PER PAGE
   ===================================================== */
add_filter( 'loop_shop_per_page', function() { return 24; }, 20 );

/* =====================================================
   BODY CLASS — adds nss-cost-page for targeting
   ===================================================== */
add_filter( 'body_class', 'nss_body_classes' );
function nss_body_classes( $classes ) {
    if ( is_product() ) {
        global $product;
        if ( function_exists( 'nss_is_cost_page' ) && nss_is_cost_page( $product ) ) {
            $classes[] = 'nss-cost-page';
        } else {
            $classes[] = 'nss-parts-page';
        }
    }
    return $classes;
}

/* =====================================================
   DEFER NON-CRITICAL JS
   ===================================================== */
add_filter( 'script_loader_tag', 'nss_defer_scripts', 10, 3 );
function nss_defer_scripts( $tag, $handle, $src ) {
    $defer = array( 'wc-add-to-cart', 'wc-cart-fragments', 'jquery-blockui' );
    if ( in_array( $handle, $defer, true ) ) {
        return str_replace( ' src=', ' defer src=', $tag );
    }
    return $tag;
}
