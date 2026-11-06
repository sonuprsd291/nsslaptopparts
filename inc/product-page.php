<?php
/**
 * NSS Laptop Parts — Product Page Layout: UI/UX + SEO
 *
 * Hook-based enhancements for WooCommerce single product pages.
 * No template overrides — works alongside Miniture's layout.
 *
 * Content injection map:
 *
 *   woocommerce_single_product_summary
 *     22 — nss_product_quick_specs()       specs pills below price
 *     35 — nss_delivery_info_box()         delivery/warranty strip
 *
 *   woocommerce_after_single_product_summary
 *      5 — nss_booking_cta_box()           [cost pages] — in functions.php
 *      8 — nss_keyword_content_section()   H2 keyword-rich body copy
 *     15 — nss_faq_accordion()             [cost pages] — in functions.php
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =====================================================
   QUICK SPECS PILLS — below price, above add-to-cart
   ===================================================== */
add_action( 'woocommerce_single_product_summary', 'nss_product_quick_specs', 22 );
function nss_product_quick_specs() {
    $product = nss_get_current_product();
    if ( ! $product ) return;

    $is_cost  = nss_is_cost_page( $product );
    $brand    = nss_get_product_brand( $product ) ?: 'Multi-brand';
    $part     = nss_get_part_type( $product->get_name() );
    $sku      = $product->get_sku();

    if ( $is_cost ) {
        $specs = array(
            array( 'icon' => '🔧', 'label' => 'Service Type',  'value' => ucfirst( $part ) . ' Repair' ),
            array( 'icon' => '🏷️', 'label' => 'Brand',         'value' => $brand ),
            array( 'icon' => '📍', 'label' => 'Service Mode',  'value' => 'Doorstep Pickup' ),
            array( 'icon' => '🛡️', 'label' => 'Warranty',      'value' => '3-Month Service' ),
            array( 'icon' => '⏱️', 'label' => 'Turnaround',    'value' => '24–48 Hours' ),
        );
    } else {
        $condition = $product->get_meta( '_condition' ) ?: 'Genuine / OEM';
        $specs = array(
            array( 'icon' => '✅', 'label' => 'Condition',     'value' => $condition ),
            array( 'icon' => '🏷️', 'label' => 'Brand',         'value' => $brand ),
            array( 'icon' => '🔩', 'label' => 'Part Type',     'value' => ucfirst( $part ) ),
            array( 'icon' => '🛡️', 'label' => 'Warranty',      'value' => '3-Month Warranty' ),
            array( 'icon' => '🚚', 'label' => 'Delivery',      'value' => 'Pan-India Shipping' ),
        );
        if ( $sku ) {
            $specs[] = array( 'icon' => '🔖', 'label' => 'SKU', 'value' => $sku );
        }
    }
    ?>
    <div class="nss-quick-specs" aria-label="Product specifications">
        <?php foreach ( $specs as $spec ) : ?>
        <div class="nss-spec-pill">
            <span class="nss-spec-icon" aria-hidden="true"><?php echo $spec['icon']; ?></span>
            <span class="nss-spec-label"><?php echo esc_html( $spec['label'] ); ?>:</span>
            <span class="nss-spec-value"><?php echo esc_html( $spec['value'] ); ?></span>
        </div>
        <?php endforeach; ?>
    </div>
    <?php
}

/* =====================================================
   DELIVERY / ASSURANCE STRIP — after add-to-cart
   ===================================================== */
add_action( 'woocommerce_single_product_summary', 'nss_delivery_info_box', 35 );
function nss_delivery_info_box() {
    $product = nss_get_current_product();
    if ( ! $product ) return;

    $is_cost = nss_is_cost_page( $product );
    ?>
    <div class="nss-assurance-strip">
        <?php if ( $is_cost ) : ?>
            <div class="nss-assurance-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                <span>Free doorstep pickup &amp; delivery</span>
            </div>
            <div class="nss-assurance-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span>Genuine parts used in all repairs</span>
            </div>
            <div class="nss-assurance-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                <span>Same-day diagnosis &amp; quote</span>
            </div>
            <div class="nss-assurance-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81a19.79 19.79 0 01-3.07-8.67A2 2 0 012 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                <span>Call: <a href="tel:+919560998071" style="color:inherit;font-weight:700;">+91 9560998071</a></span>
            </div>
        <?php else : ?>
            <div class="nss-assurance-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                <span>Free shipping on orders above ₹499</span>
            </div>
            <div class="nss-assurance-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span>3-month warranty on all parts</span>
            </div>
            <div class="nss-assurance-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span>Cash on Delivery available</span>
            </div>
            <div class="nss-assurance-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/></svg>
                <span>Easy 7-day returns</span>
            </div>
        <?php endif; ?>
    </div>
    <?php
}

/* =====================================================
   KEYWORD CONTENT SECTION — SEO body copy after summary
   Outputs an H2-led section with keyword-rich structured
   content. Visible to users AND crawlers. Schema-safe.
   ===================================================== */
add_action( 'woocommerce_after_single_product_summary', 'nss_keyword_content_section', 8 );
function nss_keyword_content_section() {
    $product = nss_get_current_product();
    if ( ! $product ) return;

    $name     = $product->get_name();
    $brand    = nss_get_product_brand( $product ) ?: 'laptop';
    $part     = nss_get_part_type( $name );
    $is_cost  = nss_is_cost_page( $product );
    $price    = $product->get_price();
    $price_fmt = $price ? '₹' . number_format( (float) $price, 0 ) : '';

    if ( $is_cost ) {
        nss_render_service_content( $name, $brand, $part, $price_fmt );
    } else {
        nss_render_parts_content( $name, $brand, $part );
    }
}

function nss_render_service_content( $name, $brand, $part, $price_fmt ) {
    $brand_cap = ucfirst( $brand );
    $part_cap  = ucfirst( $part );
    ?>
    <section class="nss-content-section" itemscope itemtype="https://schema.org/Service">
        <div class="nss-content-inner">

            <h2 class="nss-section-h2"><?php echo esc_html( $brand_cap . ' ' . $part_cap ); ?> Repair Service in India</h2>

            <div class="nss-content-grid">
                <div class="nss-content-body">
                    <p>NSS Laptop Service Center provides professional <strong><?php echo esc_html( $brand_cap . ' ' . $part ); ?> replacement</strong> and repair across India. Whether your <?php echo esc_html( $brand_cap ); ?> laptop has a cracked screen, dead battery, faulty keyboard, or overheating motherboard — our certified technicians diagnose and fix it fast.</p>

                    <p>The <?php echo esc_html( $name ); ?> service<?php echo $price_fmt ? ' starts at <strong>' . esc_html( $price_fmt ) . '</strong>' : ''; ?> and includes free doorstep pickup, an on-site diagnosis, genuine or OEM-compatible <?php echo esc_html( $part ); ?> replacement, and a <strong>3-month service warranty</strong>. We service all <?php echo esc_html( $brand_cap ); ?> laptop models including IdeaPad, ThinkPad, Yoga, Spectre, Pavilion, Inspiron, Latitude, XPS, VivoBook, ZenBook, and more.</p>

                    <h3>Why Choose NSS for <?php echo esc_html( $brand_cap ); ?> <?php echo esc_html( $part_cap ); ?> Repair?</h3>
                    <ul class="nss-feature-list">
                        <li>✓ <strong>Certified technicians</strong> with 10+ years experience on <?php echo esc_html( $brand_cap ); ?> laptops</li>
                        <li>✓ <strong>Genuine and OEM-compatible parts</strong> sourced from authorised distributors</li>
                        <li>✓ <strong>Free doorstep pickup &amp; delivery</strong> across Pune, Mumbai, Bangalore, Delhi</li>
                        <li>✓ <strong>Transparent pricing</strong> — written estimate before any work begins</li>
                        <li>✓ <strong>3-month warranty</strong> on parts and labour</li>
                        <li>✓ <strong>Same-day diagnosis</strong> — most repairs completed in 2–4 hours</li>
                    </ul>
                </div>

                <div class="nss-process-box">
                    <h3>How It Works</h3>
                    <ol class="nss-steps">
                        <li><span class="nss-step-num">1</span><div><strong>Book Online</strong><p>Click the repair enquiry button or call +91 9560998071</p></div></li>
                        <li><span class="nss-step-num">2</span><div><strong>Free Pickup</strong><p>We collect your laptop from your home or office</p></div></li>
                        <li><span class="nss-step-num">3</span><div><strong>Diagnosis &amp; Quote</strong><p>Certified technician diagnoses within 2 hours</p></div></li>
                        <li><span class="nss-step-num">4</span><div><strong>Repair &amp; Return</strong><p>Repaired with warranty, delivered back to you</p></div></li>
                    </ol>
                </div>
            </div>

        </div>
    </section>
    <?php
}

function nss_render_parts_content( $name, $brand, $part ) {
    $brand_cap = ucfirst( $brand );
    $part_cap  = ucfirst( $part );
    ?>
    <section class="nss-content-section" itemscope itemtype="https://schema.org/Product">
        <div class="nss-content-inner">

            <h2 class="nss-section-h2">About This <?php echo esc_html( $brand_cap . ' ' . $part_cap ); ?></h2>

            <div class="nss-content-grid">
                <div class="nss-content-body">
                    <p>This <strong><?php echo esc_html( $name ); ?></strong> is a genuine or OEM-compatible replacement part sourced from authorised distributors. It is compatible with a wide range of <?php echo esc_html( $brand_cap ); ?> laptop models and undergoes quality testing before dispatch.</p>

                    <p>All parts sold by NSS Laptop Parts come with a <strong>3-month warranty</strong> and are shipped with safe packaging. We offer pan-India delivery with tracking, and Cash on Delivery is available on eligible orders.</p>

                    <h3>Why Buy <?php echo esc_html( $brand_cap ); ?> <?php echo esc_html( $part_cap ); ?> from NSS?</h3>
                    <ul class="nss-feature-list">
                        <li>✓ <strong>Genuine / OEM-grade parts</strong> — not grey market or counterfeit</li>
                        <li>✓ <strong>3-month replacement warranty</strong> from date of delivery</li>
                        <li>✓ <strong>Pan-India shipping</strong> — delivered in 2–5 business days</li>
                        <li>✓ <strong>Cash on Delivery</strong> available on most orders</li>
                        <li>✓ <strong>Need help installing?</strong> Book a technician visit alongside your order</li>
                        <li>✓ <strong>Model compatibility check</strong> — WhatsApp us your model number before ordering</li>
                    </ul>

                    <div class="nss-compatibility-note">
                        <strong>⚠️ Confirm Compatibility:</strong> Laptop parts vary by exact model and sub-variant. Before ordering, WhatsApp your laptop model number to <a href="https://wa.me/919560998071" target="_blank" rel="noopener">+91 9560998071</a> and our team will confirm compatibility at no charge.
                    </div>
                </div>

                <div class="nss-process-box">
                    <h3>Order Process</h3>
                    <ol class="nss-steps">
                        <li><span class="nss-step-num">1</span><div><strong>Confirm Model</strong><p>WhatsApp your laptop model for compatibility check</p></div></li>
                        <li><span class="nss-step-num">2</span><div><strong>Add to Cart</strong><p>Order online with secure checkout</p></div></li>
                        <li><span class="nss-step-num">3</span><div><strong>Fast Dispatch</strong><p>Ships within 24 hours from our Delhi warehouse</p></div></li>
                        <li><span class="nss-step-num">4</span><div><strong>Delivered &amp; Warranted</strong><p>Tracked delivery + 3-month warranty starts on receipt</p></div></li>
                    </ol>
                </div>
            </div>

        </div>
    </section>
    <?php
}
