<?php
/**
 * NSS Laptop Parts — Product Page Layout v2.0
 *
 * High-converting, SEO-optimised, query-solving layout.
 * Hook-based: no template overrides. Works with Miniture + WooCommerce.
 *
 * INJECTION MAP
 * ─────────────────────────────────────────────────────
 * woocommerce_single_product_summary
 *   10  nss_product_rating_bar()        star rating + review count
 *   22  nss_product_quick_specs()       spec pills (brand, type, warranty…)
 *   32  nss_price_anchor()              "starting from" + savings badge
 *   38  nss_delivery_info_box()         4-icon assurance strip
 *   48  nss_sticky_cta_mobile()         mobile sticky bar (fixed bottom)
 *
 * woocommerce_after_single_product_summary
 *    5  nss_keyword_content_section()   full SEO content below fold
 *
 * @package nss-laptop-parts
 * @version 2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ─────────────────────────────────────────────────────
   HELPER: detect missing helpers — fail gracefully
   ───────────────────────────────────────────────────── */
function nss_pp_brand( $product ) {
    if ( function_exists( 'nss_get_product_brand' ) ) return nss_get_product_brand( $product ) ?: 'Multi-brand';
    return 'Multi-brand';
}
function nss_pp_part( $name ) {
    if ( function_exists( 'nss_get_part_type' ) ) return nss_get_part_type( $name ) ?: 'part';
    // fallback: strip brand words
    $stop = array( 'laptop','cost','replacement','repair','service','for','the','and','with' );
    $words = explode( ' ', strtolower( $name ) );
    $words = array_filter( $words, function($w) use ($stop) { return ! in_array( $w, $stop ) && strlen($w) > 2; } );
    return implode( ' ', array_slice( $words, 0, 2 ) ) ?: 'part';
}
function nss_pp_is_cost( $product ) {
    if ( function_exists( 'nss_is_cost_page' ) ) return nss_is_cost_page( $product );
    $slug = $product->get_slug();
    return preg_match( '/(replacement|repair|service)?-?cost/', $slug );
}

/* ─────────────────────────────────────────────────────
   1. RATING BAR — social proof above the fold
   ───────────────────────────────────────────────────── */
function nss_product_rating_bar() {
    $product = nss_get_current_product();
    if ( ! $product ) return;
    $count  = (int) $product->get_review_count();
    $rating = (float) $product->get_average_rating();
    ?>
    <div class="nss-rating-bar">
        <?php if ( $count > 0 && $rating > 0 ) :
            $full  = (int) floor( $rating );
            $half  = ( $rating - $full ) >= 0.5;
            $empty = 5 - $full - ( $half ? 1 : 0 ); ?>
        <div class="nss-stars" aria-label="<?php echo esc_attr( number_format( $rating, 1 ) ); ?> out of 5 stars">
            <?php
            for ( $i = 0; $i < $full; $i++ ) echo '<span class="nss-star nss-star--full" aria-hidden="true">&#9733;</span>';
            if ( $half ) echo '<span class="nss-star nss-star--half" aria-hidden="true">&#9733;</span>';
            for ( $i = 0; $i < $empty; $i++ ) echo '<span class="nss-star nss-star--empty" aria-hidden="true">&#9734;</span>';
            ?>
        </div>
        <span class="nss-rating-score"><?php echo esc_html( number_format( $rating, 1 ) ); ?></span>
        <span class="nss-rating-count">(<?php echo esc_html( $count ); ?> reviews)</span>
        <?php endif; ?>
        <span class="nss-trusted-badge">&#10003; Trusted by 10,000+ customers across India</span>
    </div>
    <?php
}

/* ─────────────────────────────────────────────────────
   2. QUICK SPECS PILLS
   ───────────────────────────────────────────────────── */
function nss_product_quick_specs() {
    $product = nss_get_current_product();
    if ( ! $product ) return;

    $is_cost = nss_pp_is_cost( $product );
    $brand   = nss_pp_brand( $product );
    $part    = nss_pp_part( $product->get_name() );
    $sku     = $product->get_sku();

    $specs = $is_cost ? array(
        array( 'icon' => '🔧', 'label' => 'Service',    'value' => ucwords( $part ) . ' Repair' ),
        array( 'icon' => '🏷️', 'label' => 'Brand',      'value' => $brand ),
        array( 'icon' => '📍', 'label' => 'Mode',       'value' => 'Doorstep Pickup' ),
        array( 'icon' => '🛡️', 'label' => 'Warranty',   'value' => '3-Month' ),
        array( 'icon' => '⚡', 'label' => 'Turnaround', 'value' => '24–48 Hours' ),
    ) : array(
        array( 'icon' => '✅', 'label' => 'Condition',  'value' => $product->get_meta( '_condition' ) ?: 'Genuine / OEM' ),
        array( 'icon' => '🏷️', 'label' => 'Brand',      'value' => $brand ),
        array( 'icon' => '🔩', 'label' => 'Part Type',  'value' => ucwords( $part ) ),
        array( 'icon' => '🛡️', 'label' => 'Warranty',   'value' => '3-Month' ),
        array( 'icon' => '🚚', 'label' => 'Shipping',   'value' => 'Pan-India' ),
        array( 'icon' => '💰', 'label' => 'COD',        'value' => 'Available' ),
    );
    if ( ! $is_cost && $sku ) {
        $specs[] = array( 'icon' => '🔖', 'label' => 'SKU', 'value' => $sku );
    }
    ?>
    <div class="nss-quick-specs" aria-label="Specifications">
        <?php foreach ( $specs as $s ) : ?>
        <div class="nss-spec-pill">
            <span class="nss-spec-icon" aria-hidden="true"><?php echo $s['icon']; ?></span>
            <span class="nss-spec-label"><?php echo esc_html( $s['label'] ); ?>:</span>
            <span class="nss-spec-value"><?php echo esc_html( $s['value'] ); ?></span>
        </div>
        <?php endforeach; ?>
    </div>
    <?php
}

/* ─────────────────────────────────────────────────────
   3. PRICE ANCHOR — savings badge + starting-from note
   ───────────────────────────────────────────────────── */
function nss_price_anchor() {
    $product = nss_get_current_product();
    if ( ! $product ) return;
    $price   = (float) $product->get_price();
    if ( ! $price ) return;
    $is_cost = nss_pp_is_cost( $product );
    $market  = round( $price * 1.35 / 100 ) * 100; // implied market price
    $saving  = $market - $price;
    ?>
    <div class="nss-price-anchor">
        <?php if ( $is_cost ) : ?>
            <span class="nss-price-note">Starting price — final quote after free diagnosis</span>
        <?php else : ?>
            <span class="nss-price-note">MRP: <s>₹<?php echo number_format( $market ); ?></s></span>
            <span class="nss-saving-badge">Save ₹<?php echo number_format( $saving ); ?></span>
        <?php endif; ?>
        <span class="nss-stock-badge">
            <span class="nss-stock-dot"></span>
            <?php echo $is_cost ? 'Slots available today' : 'In stock — ships within 24 hrs'; ?>
        </span>
    </div>
    <?php
}

/* ─────────────────────────────────────────────────────
   4. ASSURANCE STRIP — 4 trust icons below add-to-cart
   ───────────────────────────────────────────────────── */
function nss_delivery_info_box() {
    $product = nss_get_current_product();
    if ( ! $product ) return;
    $is_cost = nss_pp_is_cost( $product );
    $items   = $is_cost ? array(
        array( 'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>', 'text' => 'Free doorstep pickup & drop' ),
        array( 'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>', 'text' => 'Genuine parts used' ),
        array( 'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>', 'text' => 'Same-day diagnosis & quote' ),
        array( 'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81 19.79 19.79 0 012 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>', 'text' => '<a href="tel:+919560998071" class="nss-phone-link">+91 95609 98071</a>' ),
    ) : array(
        array( 'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>', 'text' => 'Free shipping above ₹499' ),
        array( 'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>', 'text' => '3-month warranty' ),
        array( 'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>', 'text' => 'Cash on Delivery' ),
        array( 'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/></svg>', 'text' => '7-day easy returns' ),
    );
    ?>
    <div class="nss-assurance-strip">
        <?php foreach ( $items as $item ) : ?>
        <div class="nss-assurance-item">
            <?php echo $item['svg']; ?>
            <span><?php echo wp_kses( $item['text'], array( 'a' => array( 'href' => array(), 'class' => array() ) ) ); ?></span>
        </div>
        <?php endforeach; ?>
    </div>
    <?php
}

/* ─────────────────────────────────────────────────────
   5. MOBILE STICKY CTA BAR
   ───────────────────────────────────────────────────── */
function nss_sticky_cta_mobile() {
    $product = nss_get_current_product();
    if ( ! $product ) return;
    $is_cost = nss_pp_is_cost( $product );
    $price   = (float) $product->get_price();
    $price_fmt = $price ? '₹' . number_format( $price ) : '';
    ?>
    <div class="nss-sticky-mobile" id="nssStickyBar">
        <?php if ( $price_fmt ) : ?>
        <div class="nss-sticky-price"><?php echo esc_html( $price_fmt ); ?></div>
        <?php endif; ?>
        <?php if ( $is_cost ) : ?>
        <a href="https://wa.me/919560998071?text=<?php echo rawurlencode( 'Hi, I want to enquire about: ' . $product->get_name() ); ?>" class="nss-sticky-btn nss-sticky-btn--wa" target="_blank" rel="noopener">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            WhatsApp Enquiry
        </a>
        <?php else : ?>
        <a href="#" class="nss-sticky-btn nss-sticky-btn--cart" onclick="var b=document.querySelector('.single_add_to_cart_button'); if(b){b.click();} return false;">
            Add to Cart
        </a>
        <?php endif; ?>
        <a href="tel:+919560998071" class="nss-sticky-btn nss-sticky-btn--call">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81 19.79 19.79 0 012 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
            Call
        </a>
    </div>
    <script>
    (function(){
        var bar = document.getElementById('nssStickyBar');
        if(!bar) return;
        var atc = document.querySelector('.single_add_to_cart_button, .woocommerce-Price-amount');
        if(!atc) return;
        var io = new IntersectionObserver(function(e){ bar.classList.toggle('nss-sticky--visible', !e[0].isIntersecting); });
        io.observe(atc);
    })();
    </script>
    <?php
}

/* ─────────────────────────────────────────────────────
   6. FULL SEO CONTENT SECTION — below product tabs
   ───────────────────────────────────────────────────── */
function nss_keyword_content_section() {
    $product = nss_get_current_product();
    if ( ! $product ) return;

    $name      = $product->get_name();
    $brand     = nss_pp_brand( $product );
    $part      = nss_pp_part( $name );
    $is_cost   = nss_pp_is_cost( $product );
    $price     = (float) $product->get_price();
    $price_fmt = $price ? '₹' . number_format( $price ) : '';

    if ( $is_cost ) {
        nss_render_service_content( $name, $brand, $part, $price_fmt );
    } else {
        nss_render_parts_content( $name, $brand, $part, $price_fmt );
    }
}

/* ─────────────────────────────────────────────────────
   SERVICE / COST PAGE CONTENT
   ───────────────────────────────────────────────────── */
function nss_render_service_content( $name, $brand, $part, $price_fmt ) {
    $bc  = ucwords( $brand );
    $pc  = ucwords( $part );
    $wa  = 'https://wa.me/919560998071?text=' . rawurlencode( 'Hi, I want to book: ' . $name );
    $tel = 'tel:+919560998071';

    // Build model list by brand
    $models = array(
        'hp'        => 'Pavilion, Spectre, Envy, ProBook, EliteBook, Victus, Omen, 15s, 14s, 240 G series',
        'dell'      => 'Inspiron, Latitude, Vostro, XPS, G-Series, Precision',
        'lenovo'    => 'IdeaPad, ThinkPad, Yoga, Legion, Slim, V-Series',
        'acer'      => 'Aspire, Nitro, Swift, Spin, Predator, Extensa',
        'asus'      => 'VivoBook, ZenBook, ROG, TUF, ExpertBook, ProArt',
        'msi'       => 'Raider, Stealth, Modern, Prestige, Creator, Katana',
        'microsoft' => 'Surface Pro, Surface Laptop, Surface Book, Surface Go',
        'apple'     => 'MacBook Air M1/M2, MacBook Pro 13/14/16, MacBook 12"',
    );
    $model_str = $models[ strtolower( $brand ) ] ?? 'all major ' . $bc . ' models';

    // Signs by part type
    $signs_map = array(
        'battery'     => array( 'Laptop dies within 30 minutes of unplugging', 'Battery percentage drops suddenly', "Laptop won't charge past 80%", 'Battery swollen or bulging' ),
        'screen'      => array( 'Cracked or shattered display panel', 'Black lines or dead pixels on screen', 'Display flickering or going black', 'Backlight not working - dim or no image' ),
        'keyboard'    => array( 'Keys not registering or stuck', 'Liquid damage - keys popping off', 'Backlight not working (backlit models)', 'Multiple keys typing wrong characters' ),
        'motherboard' => array( 'Laptop powers on but no display', 'Sudden shutdowns or no boot', 'USB/HDMI ports not working', 'Burning smell or visible board damage' ),
        'fan'         => array( 'Laptop overheating frequently', 'Fan making grinding or loud noise', "Fan not spinning - laptop shutting down", 'CPU running at max temp constantly' ),
        'touchpad'    => array( 'Cursor jumping or not moving', 'Clicks not registering', 'Touchpad surface cracked or unresponsive', 'Scroll gestures not working' ),
        'hinge'       => array( "Lid won't stay open at desired angle", 'Hinge cracking the laptop body', 'Display wobbles when typing', 'Hinge broken - lid completely detached' ),
        'speaker'     => array( 'No audio from laptop speakers', 'Crackling or distorted sound', 'Only one speaker working', 'Audio cuts out randomly' ),
    );
    $signs = array();
    foreach ( $signs_map as $key => $list ) {
        if ( false !== strpos( strtolower( $part ), $key ) ) { $signs = $list; break; }
    }
    if ( ! $signs ) $signs = array( 'Component completely failed or not working', 'Performance severely degraded', 'Physical damage visible', 'Error messages on startup' );

    // Price tiers
    $base  = $price_fmt ?: '₹1,999';
    $mid   = $price_fmt ? '₹' . number_format( (float) str_replace( array( '₹', ',' ), '', $price_fmt ) + 500 ) : '₹2,499';
    $high  = $price_fmt ? '₹' . number_format( (float) str_replace( array( '₹', ',' ), '', $price_fmt ) + 1000 ) : '₹2,999';
    ?>
    <div class="nss-page-content">

        <!-- ── SECTION 1: What's Included ── -->
        <section class="nss-section" id="nss-whats-included">
            <div class="nss-section-wrap">
                <h2 class="nss-h2"><?php echo esc_html( "$bc $pc" ); ?> Repair — What's Included</h2>
                <div class="nss-two-col">
                    <div class="nss-col-main">
                        <p class="nss-lead">The <strong><?php echo esc_html( $name ); ?></strong> service at NSS covers everything from pickup to delivery — no hidden charges, no surprise bills.</p>
                        <div class="nss-include-grid">
                            <div class="nss-include-item">
                                <span class="nss-inc-icon">🚗</span>
                                <div>
                                    <strong>Free Doorstep Pickup</strong>
                                    <p>We collect your <?php echo esc_html( $bc ); ?> laptop from your home or office at a time that suits you.</p>
                                </div>
                            </div>
                            <div class="nss-include-item">
                                <span class="nss-inc-icon">🔍</span>
                                <div>
                                    <strong>Free Diagnosis</strong>
                                    <p>Certified technician inspects the <?php echo esc_html( $part ); ?> and provides a detailed fault report within 2 hours.</p>
                                </div>
                            </div>
                            <div class="nss-include-item">
                                <span class="nss-inc-icon">🔩</span>
                                <div>
                                    <strong>Genuine / OEM Part Replacement</strong>
                                    <p>We use brand-compatible or OEM-grade <?php echo esc_html( $part ); ?> parts sourced from authorised distributors.</p>
                                </div>
                            </div>
                            <div class="nss-include-item">
                                <span class="nss-inc-icon">🛡️</span>
                                <div>
                                    <strong>3-Month Service Warranty</strong>
                                    <p>All repairs carry a 3-month warranty on parts and labour — written, not verbal.</p>
                                </div>
                            </div>
                            <div class="nss-include-item">
                                <span class="nss-inc-icon">📦</span>
                                <div>
                                    <strong>Safe Return Delivery</strong>
                                    <p>Your laptop is returned in protective packaging with a service completion report.</p>
                                </div>
                            </div>
                            <div class="nss-include-item">
                                <span class="nss-inc-icon">📞</span>
                                <div>
                                    <strong>Post-Repair Support</strong>
                                    <p>Our support team is reachable on WhatsApp and phone for 90 days after repair.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="nss-col-side">
                        <div class="nss-process-box">
                            <h3>How It Works</h3>
                            <ol class="nss-steps">
                                <li><span class="nss-step-num">1</span><div><strong>Book Online or Call</strong><p>Share your model and issue — takes 2 minutes</p></div></li>
                                <li><span class="nss-step-num">2</span><div><strong>Free Pickup</strong><p>We collect from your location</p></div></li>
                                <li><span class="nss-step-num">3</span><div><strong>Diagnosis &amp; Quote</strong><p>Written estimate within 2 hours</p></div></li>
                                <li><span class="nss-step-num">4</span><div><strong>Repair</strong><p>Completed with genuine parts in 24–48 hrs</p></div></li>
                                <li><span class="nss-step-num">5</span><div><strong>Return &amp; Warranty</strong><p>Delivered with 3-month warranty card</p></div></li>
                            </ol>
                            <a href="<?php echo esc_url( $wa ); ?>" class="nss-box-cta" target="_blank" rel="noopener">
                                Book on WhatsApp →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── SECTION 2: Price Guide ── -->
        <section class="nss-section nss-section--alt" id="nss-price-guide">
            <div class="nss-section-wrap">
                <h2 class="nss-h2"><?php echo esc_html( "$bc $pc" ); ?> Cost in India — <?php echo esc_html( date( "Y" ) ); ?> Price Guide</h2>
                <p class="nss-lead">The cost of <?php echo esc_html( "$bc $part" ); ?> repair depends on your exact laptop model, the severity of the fault, and part availability. Here's a realistic guide:</p>
                <div class="nss-price-table-wrap">
                    <table class="nss-price-table">
                        <thead><tr><th>Service Level</th><th>What's Covered</th><th>Approx. Cost</th></tr></thead>
                        <tbody>
                            <tr><td><strong>Basic Repair</strong></td><td>Minor fault, existing part repaired</td><td><?php echo esc_html( $base ); ?>+</td></tr>
                            <tr class="nss-row-highlight"><td><strong>Replacement (OEM)</strong><span class="nss-popular-tag">Most Popular</span></td><td>Faulty part replaced with OEM-grade component</td><td><?php echo esc_html( $mid ); ?>+</td></tr>
                            <tr><td><strong>Premium / Genuine</strong></td><td>Brand-authorised replacement part</td><td><?php echo esc_html( $high ); ?>+</td></tr>
                        </tbody>
                    </table>
                </div>
                <p class="nss-price-note-txt">📌 These are indicative prices. The final cost is confirmed after free diagnosis — no payment required upfront. <a href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener">WhatsApp your model</a> for an instant quote.</p>
            </div>
        </section>

        <!-- ── SECTION 3: Signs You Need This ── -->
        <section class="nss-section" id="nss-signs">
            <div class="nss-section-wrap">
                <h2 class="nss-h2">Signs Your <?php echo esc_html( "$bc" ); ?> Laptop Needs <?php echo esc_html( $pc ); ?> Repair</h2>
                <div class="nss-two-col">
                    <div class="nss-col-main">
                        <div class="nss-signs-grid">
                            <?php foreach ( $signs as $sign ) : ?>
                            <div class="nss-sign-item">
                                <span class="nss-sign-icon">⚠️</span>
                                <span><?php echo esc_html( $sign ); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <p style="margin-top:16px;font-size:.9rem;color:#64748b;">If you're experiencing any of these, do not delay — continued use can cause further damage to the motherboard or other components.</p>
                        <a href="<?php echo esc_url( $tel ); ?>" class="nss-inline-cta">📞 Call for free advice: +91 95609 98071</a>
                    </div>
                    <div class="nss-col-side">
                        <div class="nss-compatible-box">
                            <h3>Compatible <?php echo esc_html( $bc ); ?> Models</h3>
                            <p>We repair <?php echo esc_html( $part ); ?> on:</p>
                            <p class="nss-model-list"><?php echo esc_html( $model_str ); ?></p>
                            <p style="font-size:.82rem;color:#64748b;margin-top:8px;">Not sure about your model? <a href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener">WhatsApp us</a> your model number and we'll confirm compatibility in minutes.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── SECTION 4: Why NSS ── -->
        <section class="nss-section nss-section--alt" id="nss-why">
            <div class="nss-section-wrap">
                <h2 class="nss-h2">Why Choose NSS for <?php echo esc_html( "$bc $pc" ); ?> Repair?</h2>
                <div class="nss-why-grid">
                    <div class="nss-why-item">
                        <span class="nss-why-icon">🏆</span>
                        <strong>10+ Years Experience</strong>
                        <p>Certified technicians specialised in <?php echo esc_html( $bc ); ?> laptops — not generalists.</p>
                    </div>
                    <div class="nss-why-item">
                        <span class="nss-why-icon">🔩</span>
                        <strong>Genuine Parts Only</strong>
                        <p>We never use grey-market or counterfeit components. OEM or brand-authorised parts only.</p>
                    </div>
                    <div class="nss-why-item">
                        <span class="nss-why-icon">📋</span>
                        <strong>Transparent Pricing</strong>
                        <p>Written estimate before any work starts. No surprise charges — ever.</p>
                    </div>
                    <div class="nss-why-item">
                        <span class="nss-why-icon">⚡</span>
                        <strong>Fast Turnaround</strong>
                        <p>Most <?php echo esc_html( $part ); ?> repairs completed in 24–48 hours.</p>
                    </div>
                    <div class="nss-why-item">
                        <span class="nss-why-icon">🛡️</span>
                        <strong>3-Month Warranty</strong>
                        <p>All repairs backed by a written service warranty — parts and labour.</p>
                    </div>
                    <div class="nss-why-item">
                        <span class="nss-why-icon">🌍</span>
                        <strong>Pan-India Service</strong>
                        <p>Free pickup and delivery available across Delhi, Mumbai, Pune, Bangalore and more.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── SECTION 5: FAQ ── -->
        <section class="nss-section" id="nss-faq">
            <div class="nss-section-wrap">
                <h2 class="nss-h2">Frequently Asked Questions — <?php echo esc_html( "$bc $pc" ); ?> Repair</h2>
                <?php
                $faqs = array(
                    array(
                        'q' => 'How much does ' . $bc . ' ' . $part . ' repair cost?',
                        'a' => 'The ' . $bc . ' ' . $part . ' repair starts at ' . $base . ' and varies by model, fault severity, and part type (OEM vs genuine). We provide a free written estimate after diagnosis — no payment is required upfront. WhatsApp your model number to +91 9560998071 for a quick quote.',
                    ),
                    array(
                        'q' => 'Is ' . $bc . ' ' . $part . ' covered under warranty after your repair?',
                        'a' => 'Yes. All NSS ' . $bc . ' ' . $part . ' repairs include a 3-month warranty on parts and 1-month on labour. If the same fault recurs within the warranty period, we re-repair at no charge.',
                    ),
                    array(
                        'q' => 'How long does ' . $bc . ' ' . $part . ' replacement take?',
                        'a' => 'Most ' . $bc . ' ' . $part . ' replacements are completed in 24–48 hours. If a specific part needs to be sourced, our team will inform you of the revised timeline before proceeding.',
                    ),
                    array(
                        'q' => 'Do you offer free pickup for ' . $bc . ' laptop repair?',
                        'a' => 'Yes — we offer free doorstep laptop pickup and return delivery across Delhi, Mumbai, Bangalore, Pune, and other major cities. Share your pincode with our team to confirm coverage.',
                    ),
                    array(
                        'q' => 'Will you use genuine ' . $bc . ' parts or third-party parts?',
                        'a' => 'We use genuine ' . $bc . '-authorised parts or high-quality OEM-grade equivalents. We never use counterfeit or grey-market components. The part type (genuine vs OEM) is disclosed upfront and reflected in the pricing.',
                    ),
                    array(
                        'q' => 'Can I get a ' . $bc . ' ' . $part . ' repair without sending the full laptop?',
                        'a' => 'For most ' . $part . ' repairs, the full laptop is required as the part is internally integrated. Our technicians handle the laptop with care and return it in protective packaging.',
                    ),
                );
                foreach ( $faqs as $faq ) :
                ?>
                <div class="nss-faq__item">
                    <details>
                        <summary class="nss-faq__q"><?php echo esc_html( $faq['q'] ); ?></summary>
                        <div class="nss-faq__a">
                            <div><?php echo esc_html( $faq['a'] ); ?></div>
                        </div>
                    </details>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- ── FINAL CTA ── -->
        <section class="nss-section nss-cta-section">
            <div class="nss-section-wrap nss-cta-wrap">
                <h2 class="nss-cta-h2">Ready to Fix Your <?php echo esc_html( $bc ); ?> Laptop?</h2>
                <p>Book your <?php echo esc_html( "$bc $pc" ); ?> repair now — free pickup, genuine parts, 3-month warranty.</p>
                <div class="nss-cta-btns">
                    <a href="<?php echo esc_url( $wa ); ?>" class="nss-btn nss-btn--wa" target="_blank" rel="noopener">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Book on WhatsApp
                    </a>
                    <a href="<?php echo esc_url( $tel ); ?>" class="nss-btn nss-btn--call">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81 19.79 19.79 0 012 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
                        Call +91 95609 98071
                    </a>
                </div>
            </div>
        </section>

    </div><!-- .nss-page-content -->
    <?php
}

/* ─────────────────────────────────────────────────────
   PARTS PAGE CONTENT
   ───────────────────────────────────────────────────── */
function nss_render_parts_content( $name, $brand, $part, $price_fmt ) {
    $bc  = ucwords( $brand );
    $pc  = ucwords( $part );
    $wa  = 'https://wa.me/919560998071?text=' . rawurlencode( 'Hi, I want to check compatibility for: ' . $name );
    $tel = 'tel:+919560998071';
    ?>
    <div class="nss-page-content">

        <!-- ── SECTION 1: About The Part ── -->
        <section class="nss-section" id="nss-about">
            <div class="nss-section-wrap">
                <h2 class="nss-h2">About This <?php echo esc_html( "$bc $pc" ); ?></h2>
                <div class="nss-two-col">
                    <div class="nss-col-main">
                        <p class="nss-lead">The <strong><?php echo esc_html( $name ); ?></strong> is a genuine or OEM-compatible replacement part sourced from authorised distributors. Every part is quality-tested before dispatch.</p>
                        <div class="nss-include-grid">
                            <div class="nss-include-item">
                                <span class="nss-inc-icon">✅</span>
                                <div><strong>Genuine / OEM Grade</strong><p>Not grey-market or counterfeit — sourced from verified supplier channels.</p></div>
                            </div>
                            <div class="nss-include-item">
                                <span class="nss-inc-icon">🔍</span>
                                <div><strong>Quality Tested</strong><p>Every unit is functionally tested before packaging and dispatch.</p></div>
                            </div>
                            <div class="nss-include-item">
                                <span class="nss-inc-icon">🛡️</span>
                                <div><strong>3-Month Replacement Warranty</strong><p>If the part fails within 3 months of delivery, we replace it free of charge.</p></div>
                            </div>
                            <div class="nss-include-item">
                                <span class="nss-inc-icon">📦</span>
                                <div><strong>Safe Packaging</strong><p>Anti-static and padded packaging — arrives intact every time.</p></div>
                            </div>
                            <div class="nss-include-item">
                                <span class="nss-inc-icon">🚚</span>
                                <div><strong>Pan-India Delivery</strong><p>Dispatched within 24 hours from our Delhi warehouse. Tracking provided.</p></div>
                            </div>
                            <div class="nss-include-item">
                                <span class="nss-inc-icon">💰</span>
                                <div><strong>COD + Easy Returns</strong><p>Cash on Delivery available. 7-day returns accepted on unused parts.</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="nss-col-side">
                        <div class="nss-process-box">
                            <h3>Order Process</h3>
                            <ol class="nss-steps">
                                <li><span class="nss-step-num">1</span><div><strong>Confirm Compatibility</strong><p>WhatsApp your exact laptop model number</p></div></li>
                                <li><span class="nss-step-num">2</span><div><strong>Add to Cart</strong><p>Order with secure checkout or COD</p></div></li>
                                <li><span class="nss-step-num">3</span><div><strong>Dispatched in 24 hrs</strong><p>Ships from Delhi with tracking</p></div></li>
                                <li><span class="nss-step-num">4</span><div><strong>Delivered &amp; Warranted</strong><p>3-month warranty starts from delivery date</p></div></li>
                            </ol>
                            <a href="<?php echo esc_url( $wa ); ?>" class="nss-box-cta" target="_blank" rel="noopener">
                                Check Compatibility on WhatsApp →
                            </a>
                        </div>
                        <div class="nss-compatibility-note" style="margin-top:16px;">
                            <strong>⚠️ Confirm Before Ordering</strong><br>
                            Laptop parts vary by exact model, sub-variant and revision. Send us your model number on <a href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener">WhatsApp</a> before ordering — free compatibility check, takes under 5 minutes.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── SECTION 2: When Do You Need This Part ── -->
        <section class="nss-section nss-section--alt" id="nss-when">
            <div class="nss-section-wrap">
                <h2 class="nss-h2">When Do You Need a <?php echo esc_html( "$bc $pc" ); ?> Replacement?</h2>
                <div class="nss-signs-grid">
                    <div class="nss-sign-item"><span class="nss-sign-icon">⚠️</span><span>The original <?php echo esc_html( $part ); ?> is physically damaged or broken</span></div>
                    <div class="nss-sign-item"><span class="nss-sign-icon">⚠️</span><span>Your laptop won't function properly due to a faulty <?php echo esc_html( $part ); ?></span></div>
                    <div class="nss-sign-item"><span class="nss-sign-icon">⚠️</span><span>Liquid damage has affected the <?php echo esc_html( $part ); ?></span></div>
                    <div class="nss-sign-item"><span class="nss-sign-icon">⚠️</span><span>The part is worn out from long-term daily use</span></div>
                    <div class="nss-sign-item"><span class="nss-sign-icon">⚠️</span><span>Repair technician has confirmed the <?php echo esc_html( $part ); ?> needs replacement</span></div>
                    <div class="nss-sign-item"><span class="nss-sign-icon">⚠️</span><span>Upgrading your laptop's performance or appearance</span></div>
                </div>
            </div>
        </section>

        <!-- ── SECTION 3: Why Buy From NSS ── -->
        <section class="nss-section" id="nss-why">
            <div class="nss-section-wrap">
                <h2 class="nss-h2">Why Buy <?php echo esc_html( "$bc $pc" ); ?> from NSS Laptop Parts?</h2>
                <div class="nss-why-grid">
                    <div class="nss-why-item"><span class="nss-why-icon">✅</span><strong>Genuine / OEM Parts</strong><p>Not grey-market or counterfeit. Quality you can trust.</p></div>
                    <div class="nss-why-item"><span class="nss-why-icon">🛡️</span><strong>3-Month Warranty</strong><p>Written warranty from delivery date — not just a promise.</p></div>
                    <div class="nss-why-item"><span class="nss-why-icon">🚚</span><strong>Pan-India Shipping</strong><p>Delivered in 2–5 business days anywhere in India.</p></div>
                    <div class="nss-why-item"><span class="nss-why-icon">💰</span><strong>Cash on Delivery</strong><p>Pay on receipt — no advance payment required.</p></div>
                    <div class="nss-why-item"><span class="nss-why-icon">🔧</span><strong>Installation Support</strong><p>Need a technician? Book an install visit alongside your order.</p></div>
                    <div class="nss-why-item"><span class="nss-why-icon">💬</span><strong>Compatibility Check</strong><p>WhatsApp your model number — we confirm fit before you order.</p></div>
                </div>
            </div>
        </section>

        <!-- ── SECTION 4: FAQ ── -->
        <section class="nss-section nss-section--alt" id="nss-faq">
            <div class="nss-section-wrap">
                <h2 class="nss-h2">Frequently Asked Questions — <?php echo esc_html( "$bc $pc" ); ?></h2>
                <?php
                $faqs = array(
                    array(
                        'q' => 'Is this ' . $bc . ' ' . $part . ' compatible with my laptop model?',
                        'a' => 'Compatibility depends on your exact laptop model and sub-variant. Before ordering, WhatsApp your laptop model number to +91 9560998071 and our team will confirm compatibility at no charge — usually within 15 minutes.',
                    ),
                    array(
                        'q' => 'Is the ' . $name . ' genuine or OEM?',
                        'a' => 'This ' . $bc . ' ' . $part . ' is genuine or high-quality OEM-grade — sourced from authorised distributors. We never stock counterfeit or grey-market parts. The product listing specifies the grade; contact us if you need clarification.',
                    ),
                    array(
                        'q' => 'What warranty do I get on this ' . $pc . '?',
                        'a' => 'All parts sold by NSS Laptop Parts carry a 3-month replacement warranty from the date of delivery. If the part fails due to a manufacturing defect within that period, we replace it free of charge.',
                    ),
                    array(
                        'q' => 'How long does delivery take?',
                        'a' => 'Orders are dispatched within 24 hours from our Delhi warehouse. Delivery typically takes 2–5 business days depending on your location. Tracking details are shared once shipped.',
                    ),
                    array(
                        'q' => 'Can I pay Cash on Delivery for this part?',
                        'a' => 'Yes — Cash on Delivery (COD) is available on most orders. If COD is unavailable for your pincode, our team will inform you at the time of order confirmation.',
                    ),
                    array(
                        'q' => 'Can you install the ' . $pc . ' for me?',
                        'a' => 'Yes. You can book a technician installation visit alongside your order. Contact our team on WhatsApp at +91 9560998071 to arrange a technician visit in your city.',
                    ),
                );
                foreach ( $faqs as $faq ) :
                ?>
                <div class="nss-faq__item">
                    <details>
                        <summary class="nss-faq__q"><?php echo esc_html( $faq['q'] ); ?></summary>
                        <div class="nss-faq__a">
                            <div><?php echo esc_html( $faq['a'] ); ?></div>
                        </div>
                    </details>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- ── FINAL CTA ── -->
        <section class="nss-section nss-cta-section">
            <div class="nss-section-wrap nss-cta-wrap">
                <h2 class="nss-cta-h2">Order Your <?php echo esc_html( "$bc $pc" ); ?> Today</h2>
                <p>Genuine parts · 3-month warranty · Pan-India delivery · COD available</p>
                <div class="nss-cta-btns">
                    <a href="<?php echo esc_url( $wa ); ?>" class="nss-btn nss-btn--wa" target="_blank" rel="noopener">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Check Compatibility on WhatsApp
                    </a>
                    <a href="<?php echo esc_url( $tel ); ?>" class="nss-btn nss-btn--call">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81 19.79 19.79 0 012 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
                        Call +91 95609 98071
                    </a>
                </div>
            </div>
        </section>

    </div><!-- .nss-page-content -->
    <?php
}


/* =====================================================
   HOOK DISPATCHER
   Miniture's single-product template does not fire the
   standard woocommerce_single_product_summary /
   after_summary actions. Each block is attached to several
   candidate hooks; whichever fires first renders it once.
   A wp_footer fallback renders anything still missing and
   moves it into place, so output never depends on the
   parent theme's template.
   ===================================================== */
function nss_pp_claim( $key ) {
    static $done = array();
    if ( isset( $done[ $key ] ) ) return false;
    $done[ $key ] = true;
    return true;
}

function nss_pp_in_main_product() {
    if ( ! nss_is_product() ) return false;
    if ( ! did_action( 'wp_head' ) || doing_action( 'wp_head' ) || doing_action( 'wp_footer' ) ) return false;
    global $product;
    $current = $product instanceof WC_Product ? $product->get_id() : get_the_ID();
    return (int) $current === (int) get_queried_object_id();
}

function nss_pp_summary_html() {
    ob_start();
    nss_product_rating_bar();
    nss_product_quick_specs();
    nss_price_anchor();
    nss_delivery_info_box();
    return ob_get_clean();
}

function nss_pp_content_html() {
    ob_start();
    nss_keyword_content_section();
    return ob_get_clean();
}

/* Summary blocks */
add_action( 'woocommerce_single_product_summary', 'nss_pp_summary_action', 22 );
function nss_pp_summary_action() {
    if ( nss_pp_in_main_product() && nss_pp_claim( 'summary' ) ) echo nss_pp_summary_html();
}
add_filter( 'woocommerce_short_description', 'nss_pp_summary_filter', 99 );
function nss_pp_summary_filter( $desc ) {
    if ( nss_pp_in_main_product() && nss_pp_claim( 'summary' ) ) return $desc . nss_pp_summary_html();
    return $desc;
}

/* Below-summary content */
/* The Elementor/Kitify single-product template fires the after-product
 * hooks before the product markup, so the content block is always output
 * in wp_footer and moved below the product tabs by the script there. */

/* Footer: sticky bar + fallback placement */
add_action( 'wp_footer', 'nss_pp_footer', 5 );
function nss_pp_footer() {
    if ( ! nss_is_product() || ! nss_get_current_product() ) return;
    $summary = nss_pp_claim( 'summary' ) ? nss_pp_summary_html() : '';
    $content = nss_pp_claim( 'content' ) ? nss_pp_content_html() : '';
    if ( $summary ) echo '<div id="nss-pp-summary-fb">' . $summary . '</div>';
    if ( $content ) echo '<div id="nss-pp-content-fb">' . $content . '</div>';
    if ( $summary || $content ) : ?>
    <script>
    (function(){
        function q(s){ return document.querySelector(s); }
        var sum = document.getElementById('nss-pp-summary-fb');
        if (sum) {
            var a = q('.product .summary .woocommerce-product-details__short-description') || q('.product .summary .price') || q('.product .summary');
            if (a) { a.classList && a.classList.contains('summary') ? a.appendChild(sum) : a.parentNode.insertBefore(sum, a.nextSibling); }
        }
        var con = document.getElementById('nss-pp-content-fb');
        if (con) {
            var root = q('.elementor-location-single.product') || q('div.product.type-product');
            var tabs = q('[data-widget_type^="kitify-wooproduct-datatabs"]') || q('.woocommerce-tabs');
            var rel  = q('[data-widget_type^="kitify-wooproducts"]') || q('.related.products');
            function topChild(el){ while (el && root && el.parentNode !== root) el = el.parentNode; return el; }
            var afterEl = tabs && root ? topChild(tabs) : null;
            var beforeEl = !afterEl && rel && root ? topChild(rel) : null;
            if (afterEl) afterEl.parentNode.insertBefore(con, afterEl.nextSibling);
            else if (beforeEl) beforeEl.parentNode.insertBefore(con, beforeEl);
            else if (root) root.appendChild(con);
        }
    })();
    </script>
    <?php endif;
    nss_sticky_cta_mobile();
}

