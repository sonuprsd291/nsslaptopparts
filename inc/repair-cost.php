<?php
/**
 * NSS Laptop Parts - Brand repair-cost pages
 *
 * One page per brand at /{brand}-laptop-repair-cost/ plus a hub at
 * /laptop-repair-cost/. Each page lists the brand's live repair-cost
 * products (product_brand + "Laptop Services" category) with current
 * prices, so new products appear automatically.
 *
 * Missing pages are created once, automatically (see nss_rc_create_pages).
 * Existing pages keep their URL, title and Rank Math settings; only the
 * body is rendered by this template.
 *
 * PHP 7.4 compatible.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =====================================================
   CONFIG
   ===================================================== */
function nss_rc_service_cat() {
    return 'laptop-services';
}

function nss_rc_hub_slug() {
    return 'laptop-repair-cost';
}

/* key => label, page slug, product_brand slug, product name prefix, models */
function nss_rc_brands() {
    return array(
        'hp' => array(
            'label' => 'HP', 'page' => 'hp-laptop-repair-cost', 'term' => 'hp', 'prefix' => 'HP',
            'models' => 'Pavilion, Envy, Spectre, Victus, Omen, ProBook, EliteBook, 14s / 15s series',
        ),
        'dell' => array(
            'label' => 'Dell', 'page' => 'dell-laptop-repair-cost', 'term' => 'dell', 'prefix' => 'Dell',
            'models' => 'Inspiron, Vostro, Latitude, XPS, G series, Precision, Alienware',
        ),
        'lenovo' => array(
            'label' => 'Lenovo', 'page' => 'lenovo-laptop-repair-cost', 'term' => 'lenovo', 'prefix' => 'Lenovo',
            'models' => 'IdeaPad, ThinkPad, ThinkBook, Yoga, Legion, V series',
        ),
        'asus' => array(
            'label' => 'Asus', 'page' => 'asus-laptop-repair-cost', 'term' => 'asus', 'prefix' => 'Asus',
            'models' => 'VivoBook, ZenBook, TUF, ROG, ExpertBook',
        ),
        'acer' => array(
            'label' => 'Acer', 'page' => 'acer-laptop-repair-cost', 'term' => 'acer', 'prefix' => 'Acer',
            'models' => 'Aspire, Nitro, Swift, Spin, Predator, Extensa, TravelMate',
        ),
        'apple' => array(
            'label' => 'MacBook', 'page' => 'macbook-repair-cost', 'term' => 'apple', 'prefix' => 'MacBook',
            'models' => 'MacBook Air, MacBook Pro (Intel and Apple silicon)',
            'title' => 'MacBook Repair Cost',
        ),
        'microsoft' => array(
            'label' => 'Microsoft Surface', 'page' => 'microsoft-surface-repair-cost', 'term' => 'microsoft', 'prefix' => 'Microsoft',
            'models' => 'Surface Pro, Surface Laptop, Surface Go, Surface Book',
            'title' => 'Microsoft Surface Repair Cost',
        ),
        'msi' => array(
            'label' => 'MSI', 'page' => 'msi-laptop-repair-cost', 'term' => 'msi', 'prefix' => 'MSI',
            'models' => 'Modern, Prestige, Katana, GF series, Stealth, Raider',
        ),
    );
}

function nss_rc_title( $key ) {
    $b = nss_rc_brands();
    if ( ! isset( $b[ $key ] ) ) return 'Laptop Repair Cost';
    return isset( $b[ $key ]['title'] ) ? $b[ $key ]['title'] : $b[ $key ]['label'] . ' Laptop Repair Cost';
}

function nss_rc_url( $key ) {
    $b = nss_rc_brands();
    $slug = 'hub' === $key ? nss_rc_hub_slug() : $b[ $key ]['page'];
    return home_url( '/' . $slug . '/' );
}

/* =====================================================
   AUTO-CREATE MISSING PAGES (runs once per config version)
   ===================================================== */
add_action( 'init', 'nss_rc_create_pages', 30 );
function nss_rc_create_pages() {
    $version = 1;
    if ( (int) get_option( 'nss_rc_pages_version', 0 ) >= $version ) return;
    /* add_option fails if the row exists: acts as a lock against parallel requests */
    if ( ! add_option( 'nss_rc_pages_lock', time(), '', 'no' ) ) {
        $locked = (int) get_option( 'nss_rc_pages_lock' );
        if ( $locked > time() - 120 ) return;
        update_option( 'nss_rc_pages_lock', time(), 'no' );
    }
    $pages = array( 'hub' => nss_rc_hub_slug() );
    foreach ( nss_rc_brands() as $key => $b ) $pages[ $key ] = $b['page'];

    foreach ( $pages as $key => $slug ) {
        if ( get_page_by_path( $slug, OBJECT, 'page' ) ) continue;
        $title = 'hub' === $key ? 'Laptop Repair Cost' : nss_rc_title( $key );
        $label = 'hub' === $key ? 'laptop' : nss_rc_brands()[ $key ]['label'];
        $id = wp_insert_post( array(
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => $title,
            'post_name'    => $slug,
            'post_content' => '[nss_repair_cost brand="' . $key . '"]',
        ), true );
        if ( is_wp_error( $id ) ) continue;
        update_post_meta( $id, 'rank_math_title', $title . ' in India %sep% %sitename%' );
        update_post_meta( $id, 'rank_math_description', 'hub' === $key
            ? 'Laptop repair prices for HP, Dell, Lenovo, Asus, Acer, MacBook, Surface and MSI. ' . nss_rc_city_phrase() . '. Call or WhatsApp NSS.'
            : $label . ' laptop repair prices for battery, screen, keyboard, motherboard, charging and more. ' . nss_rc_city_phrase() . '. Call or WhatsApp NSS.' );
    }
    update_option( 'nss_rc_pages_version', $version );
    delete_option( 'nss_rc_pages_lock' );
}

/* Used in auto-created meta descriptions. */
function nss_rc_city_phrase() {
    return 'Doorstep pickup, or walk in at ' . ( function_exists( 'nss_sc_count' ) ? nss_sc_count() : 9 ) . ' NSS service centres';
}

/* One-time update of the meta descriptions saved on the pages this file
   created, after the branch list grew from 4 to 21 cities. */
add_action( 'init', 'nss_rc_migrate_city_meta', 31 );
function nss_rc_migrate_city_meta() {
    if ( (int) get_option( 'nss_rc_city_meta_v', 0 ) >= 2 ) return;
    update_option( 'nss_rc_city_meta_v', 2 );
    /* v1: 4 cities -> 21 cities. v2: "21 cities" -> NSS service centres. */
    $replace = array(
        'Doorstep pickup in Delhi NCR, Mumbai, ' . 'Bangalore and Pune' => nss_rc_city_phrase(),
        'Doorstep pickup in 21 cities across India'                  => nss_rc_city_phrase(),
    );
    $slugs = array( nss_rc_hub_slug() );
    foreach ( nss_rc_brands() as $b ) $slugs[] = $b['page'];
    foreach ( $slugs as $slug ) {
        $page = get_page_by_path( $slug, OBJECT, 'page' );
        if ( ! $page ) continue;
        $desc = (string) get_post_meta( $page->ID, 'rank_math_description', true );
        $new  = strtr( $desc, $replace );
        if ( $new !== $desc ) update_post_meta( $page->ID, 'rank_math_description', $new );
    }
}

/* =====================================================
   ROUTING - which brand (if any) is this page?
   ===================================================== */
function nss_rc_current_key() {
    if ( ! is_page() ) return '';
    $obj = get_queried_object();
    if ( ! $obj || empty( $obj->post_name ) ) return '';
    if ( nss_rc_hub_slug() === $obj->post_name ) return 'hub';
    foreach ( nss_rc_brands() as $key => $b ) {
        if ( $b['page'] === $obj->post_name ) return $key;
    }
    return '';
}

add_filter( 'template_include', 'nss_rc_template', 99 );
function nss_rc_template( $template ) {
    if ( isset( $_GET['elementor-preview'] ) ) return $template;
    if ( '' === nss_rc_current_key() ) return $template;
    $t = get_stylesheet_directory() . '/templates/repair-cost.php';
    return file_exists( $t ) ? $t : $template;
}

/* Shortcode, used in the auto-created pages' content */
add_shortcode( 'nss_repair_cost', 'nss_rc_shortcode' );
function nss_rc_shortcode( $atts ) {
    $atts = shortcode_atts( array( 'brand' => '' ), $atts );
    ob_start();
    nss_rc_render( sanitize_key( $atts['brand'] ) );
    return ob_get_clean();
}

/* =====================================================
   DATA
   ===================================================== */
function nss_rc_service_order( $label ) {
    $order = array( 'battery', 'screen', 'display', 'panel', 'touchscreen', 'keyboard', 'motherboard', 'power', 'charging', 'jack', 'touchpad', 'fan', 'speaker', 'hinge', 'body', 'hard drive', 'ssd', 'ram', 'headphone', 'webcam', 'camera', 'hardware', 'diagnostic' );
    $l = strtolower( $label );
    foreach ( $order as $i => $k ) {
        if ( false !== strpos( $l, $k ) ) return $i;
    }
    return 99;
}

/* Returns list of array( product, label, price, regular, url ) */
function nss_rc_products( $key ) {
    $brands = nss_rc_brands();
    if ( ! isset( $brands[ $key ] ) || ! function_exists( 'wc_get_product' ) ) return array();
    $b = $brands[ $key ];
    if ( ! term_exists( $b['term'], 'product_brand' ) ) return array();
    $q = new WP_Query( array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 100,
        'no_found_rows'  => true,
        'fields'         => 'ids',
        'tax_query'      => array(
            'relation' => 'AND',
            array( 'taxonomy' => 'product_brand', 'field' => 'slug', 'terms' => $b['term'] ),
            array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => nss_rc_service_cat() ),
        ),
    ) );
    $rows = array();
    foreach ( $q->posts as $id ) {
        $p = wc_get_product( $id );
        if ( ! $p || ! $p->is_visible() ) continue;
        $label = function_exists( 'nss_pp_service_label' ) ? nss_pp_service_label( $p->get_name(), $b['prefix'] ) : $p->get_name();
        $rows[] = array(
            'product' => $p,
            'label'   => $label,
            'price'   => (float) $p->get_price(),
            'regular' => (float) $p->get_regular_price(),
            'url'     => get_permalink( $id ),
        );
    }
    usort( $rows, function ( $a, $c ) {
        $x = nss_rc_service_order( $a['label'] );
        $y = nss_rc_service_order( $c['label'] );
        return $x === $y ? strcmp( $a['label'], $c['label'] ) : $x - $y;
    } );
    return $rows;
}

function nss_rc_price_range( $rows ) {
    $prices = array();
    foreach ( $rows as $r ) if ( $r['price'] > 0 ) $prices[] = $r['price'];
    if ( ! $prices ) return array( 0, 0 );
    return array( min( $prices ), max( $prices ) );
}

function nss_rc_money( $n ) {
    return function_exists( 'nss_pp_money' ) ? nss_pp_money( $n ) : '&#8377;' . number_format( (float) $n );
}

function nss_rc_ctx( $key ) {
    $f = function_exists( 'nss_pp_facts' ) ? nss_pp_facts() : array( 'wa' => '919711308884', 'phone_tel' => '+919711308884', 'phone_display' => '+91 97113 08884' );
    $label = 'hub' === $key ? 'laptop' : nss_rc_brands()[ $key ]['label'];
    $msg = 'Hi NSS, I need a ' . $label . ' laptop repair. My laptop model is: ';
    return array(
        'type' => 'service',
        'wa'   => 'https://wa.me/' . $f['wa'] . '?text=' . rawurlencode( $msg ),
        'tel'  => 'tel:' . $f['phone_tel'],
    );
}

/* =====================================================
   RENDER
   ===================================================== */
function nss_rc_render( $key ) {
    if ( 'hub' === $key ) { nss_rc_render_hub(); return; }
    $brands = nss_rc_brands();
    if ( ! isset( $brands[ $key ] ) ) return;
    $b     = $brands[ $key ];
    $rows  = nss_rc_products( $key );
    $range = nss_rc_price_range( $rows );
    $ctx   = nss_rc_ctx( $key );
    $f     = function_exists( 'nss_pp_facts' ) ? nss_pp_facts() : array();
    $title = nss_rc_title( $key );
    ?>
    <div class="nss-page-content nss-rc">
        <section class="nss-rc-hero">
            <div class="nss-wrap">
                <nav class="nss-crumbs" aria-label="Breadcrumb">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span>
                    <a href="<?php echo esc_url( nss_rc_url( 'hub' ) ); ?>">Repair cost</a><span aria-hidden="true">/</span>
                    <span aria-current="page"><?php echo esc_html( $b['label'] ); ?></span>
                </nav>
                <div class="nss-rc-hero__grid">
                    <div>
                        <h1 class="nss-rc-h1"><?php echo esc_html( $title ); ?> in India</h1>
                        <p class="nss-lead">
                            <?php if ( $rows ) : ?>
                            Prices for <?php echo count( $rows ); ?> common <?php echo esc_html( $b['label'] ); ?> laptop repairs, starting from <strong><?php echo nss_rc_money( $range[0] ); ?></strong>.
                            These are starting prices: a technician checks your laptop and confirms the final price before any work starts.
                            <?php else : ?>
                            <?php echo esc_html( $b['label'] ); ?> laptop repairs are priced after a quick check of your model and the fault. Send your model number and we'll share a price before any work starts.
                            <?php endif; ?>
                        </p>
                        <?php if ( ! empty( $f['rating'] ) ) : ?>
                        <p class="nss-proof">
                            <span class="nss-proof__rating"><?php echo nss_pp_icon( 'star' ); ?> <?php echo esc_html( $f['rating'] ); ?></span>
                            <span>Google rating from <?php echo esc_html( $f['reviews'] ); ?> reviews</span>
                            <span class="nss-dot" aria-hidden="true"></span>
                            <span><?php echo esc_html( $f['customers'] ); ?> customers since <?php echo (int) $f['since']; ?></span>
                        </p>
                        <?php endif; ?>
                        <div class="nss-rc-cta">
                            <a class="nss-btn nss-btn--wa" href="<?php echo esc_url( $ctx['wa'] ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Book a repair</a>
                            <a class="nss-btn nss-btn--line" href="<?php echo esc_attr( $ctx['tel'] ); ?>"><?php echo nss_pp_icon( 'phone' ); ?> <?php echo esc_html( isset( $f['phone_display'] ) ? $f['phone_display'] : '' ); ?></a>
                        </div>
                    </div>
                    <ul class="nss-rc-facts">
                        <li><?php echo nss_pp_icon( 'pin' ); ?><span><strong>Doorstep pickup &amp; drop</strong>, or walk in at one of our <?php echo nss_sc_link(); ?> in <?php echo esc_html( nss_sc_regions_text() ); ?></span></li>
                        <li><?php echo nss_pp_icon( 'quote' ); ?><span><strong>Price confirmed first.</strong> Nothing is repaired without your approval.</span></li>
                        <li><?php echo nss_pp_icon( 'tool' ); ?><span><strong>Models we work on:</strong> <?php echo esc_html( $b['models'] ); ?> and more.</span></li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="nss-section" id="nss-rc-prices">
            <div class="nss-wrap">
                <h2 class="nss-h2"><?php echo esc_html( $b['label'] ); ?> laptop repair price list</h2>
                <?php if ( $rows ) : ?>
                <p class="nss-muted">Starting prices for most models. Tap a repair for details and to book.</p>
                <div class="nss-rc-list" role="list">
                    <?php foreach ( $rows as $r ) :
                        $img = $r['product']->get_image_id() ? wp_get_attachment_image_url( $r['product']->get_image_id(), 'thumbnail' ) : '';
                        $on_sale = $r['regular'] > $r['price'] && $r['price'] > 0; ?>
                    <a class="nss-rc-item" role="listitem" href="<?php echo esc_url( $r['url'] ); ?>">
                        <?php if ( $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $r['product']->get_name() ); ?>" width="56" height="56" loading="lazy"><?php else : ?><span class="nss-rc-item__ph"><?php echo nss_pp_icon( 'tool' ); ?></span><?php endif; ?>
                        <span class="nss-rc-item__name"><?php echo esc_html( $r['label'] ); ?><small><?php echo esc_html( $b['label'] ); ?> laptop</small></span>
                        <span class="nss-rc-item__price">
                            <?php if ( $r['price'] > 0 ) : ?>
                            <small>From</small> <?php echo nss_rc_money( $r['price'] ); ?>
                            <?php if ( $on_sale ) : ?><s><?php echo nss_rc_money( $r['regular'] ); ?></s><?php endif; ?>
                            <?php else : ?>
                            <small>Price on request</small>
                            <?php endif; ?>
                        </span>
                        <span class="nss-rc-item__go" aria-hidden="true">&rarr;</span>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php else : ?>
                <div class="nss-rc-empty">
                    <p>We repair screens, batteries, keyboards, motherboards, charging ports, hinges, fans and more on <?php echo esc_html( $b['label'] ); ?> laptops. Send your model number and the problem, and we'll share the price.</p>
                    <a class="nss-btn nss-btn--wa" href="<?php echo esc_url( $ctx['wa'] ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Get a price on WhatsApp</a>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <section class="nss-section nss-section--tint">
            <div class="nss-wrap">
                <h2 class="nss-h2">How the repair works</h2>
                <ol class="nss-steps">
                    <li><span class="nss-steps__n">1</span><strong>Tell us the problem</strong><p>WhatsApp or call with your <?php echo esc_html( $b['label'] ); ?> model and what's wrong.</p></li>
                    <li><span class="nss-steps__n">2</span><strong>Pickup or walk in</strong><p>Book doorstep pickup, or walk in at one of our <?php echo nss_sc_link(); ?> in <?php echo esc_html( nss_sc_regions_text() ); ?>.</p></li>
                    <li><span class="nss-steps__n">3</span><strong>Check and confirm price</strong><p>A technician checks the laptop and confirms the price. Nothing is repaired without your approval.</p></li>
                    <li><span class="nss-steps__n">4</span><strong>Repair and return</strong><p>We fix and test the laptop, then hand it back or drop it to you.</p></li>
                </ol>
            </div>
        </section>

        <?php if ( function_exists( 'nss_render_why_nss' ) ) nss_render_why_nss(); ?>

        <?php nss_rc_render_faq( $key, $rows, $range ); ?>

        <?php nss_rc_render_other_brands( $key ); ?>

        <?php if ( function_exists( 'nss_render_final_cta' ) ) nss_render_final_cta( $ctx ); ?>
    </div>
    <?php
}

function nss_rc_render_faq( $key, $rows, $range ) {
    $b     = nss_rc_brands()[ $key ];
    $f     = function_exists( 'nss_pp_facts' ) ? nss_pp_facts() : array( 'phone_display' => '' );
    $label = $b['label'];
    $faqs  = array();
    if ( $rows ) {
        $cheap = $rows[0];
        $dear  = $rows[0];
        foreach ( $rows as $r ) {
            if ( $r['price'] > 0 && ( $cheap['price'] <= 0 || $r['price'] < $cheap['price'] ) ) $cheap = $r;
            if ( $r['price'] > $dear['price'] ) $dear = $r;
        }
        $from = html_entity_decode( nss_rc_money( $range[0] ) );
        $span = $range[1] > $range[0]
            ? 'start from ' . $from . ' (' . strtolower( $cheap['label'] ) . ') and go up to ' . html_entity_decode( nss_rc_money( $range[1] ) ) . ' (' . strtolower( $dear['label'] ) . ')'
            : 'start from ' . $from;
        $faqs[] = array( 'q' => 'How much does ' . $label . ' laptop repair cost?',
            'a' => 'Common ' . $label . ' laptop repairs at NSS ' . $span . '. The final price depends on your exact model and the part needed, and is confirmed before any work starts.' );
    } else {
        $faqs[] = array( 'q' => 'How much does ' . $label . ' laptop repair cost?',
            'a' => 'It depends on your model and the fault. Send your ' . $label . ' model number and the problem on WhatsApp or call ' . $f['phone_display'] . ', and we will share the price before any work starts.' );
    }
    $faqs[] = array( 'q' => 'Do you offer doorstep pickup for ' . $label . ' laptops?',
        'a' => nss_sc_pickup_answer() );
    $faqs[] = array( 'q' => 'How long does a ' . $label . ' laptop repair take?',
        'a' => 'It depends on the fault and whether the part is in stock. We tell you the expected time when we confirm your price.' );
    $faqs[] = array( 'q' => 'Is there a warranty on ' . $label . ' laptop repairs?',
        'a' => 'Warranty depends on the part used. We confirm it along with your price, before the repair starts.' );
    ?>
    <section class="nss-section" id="nss-faq">
        <div class="nss-wrap nss-wrap--narrow">
            <h2 class="nss-h2"><?php echo esc_html( $label ); ?> laptop repair: questions</h2>
            <div class="nss-faq-list">
            <?php foreach ( $faqs as $i => $q ) : ?>
                <details class="nss-faq-item"<?php echo 0 === $i ? ' open' : ''; ?>>
                    <summary><?php echo esc_html( $q['q'] ); ?></summary>
                    <p><?php echo esc_html( $q['a'] ); ?></p>
                </details>
            <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}

function nss_rc_render_other_brands( $current ) {
    ?>
    <section class="nss-section nss-section--tint nss-rc-others">
        <div class="nss-wrap">
            <h2 class="nss-h2">Repair prices for other brands</h2>
            <div class="nss-rc-chips">
                <?php foreach ( nss_rc_brands() as $key => $b ) :
                    if ( $key === $current ) continue; ?>
                <a href="<?php echo esc_url( nss_rc_url( $key ) ); ?>"><?php echo esc_html( $b['label'] ); ?></a>
                <?php endforeach; ?>
                <a href="<?php echo esc_url( nss_rc_url( 'hub' ) ); ?>" class="is-all">All brands &rarr;</a>
            </div>
        </div>
    </section>
    <?php
}

function nss_rc_render_hub() {
    $ctx = nss_rc_ctx( 'hub' );
    $f   = function_exists( 'nss_pp_facts' ) ? nss_pp_facts() : array();
    ?>
    <div class="nss-page-content nss-rc">
        <section class="nss-rc-hero">
            <div class="nss-wrap">
                <nav class="nss-crumbs" aria-label="Breadcrumb">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span>
                    <span aria-current="page">Repair cost</span>
                </nav>
                <h1 class="nss-rc-h1">Laptop Repair Cost in India</h1>
                <p class="nss-lead">Choose your laptop brand to see repair prices for batteries, screens, keyboards, motherboards, charging ports and more. Final price is confirmed after checking your laptop, before any work starts.</p>
                <div class="nss-rc-cta">
                    <a class="nss-btn nss-btn--wa" href="<?php echo esc_url( $ctx['wa'] ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Book a repair</a>
                    <a class="nss-btn nss-btn--line" href="<?php echo esc_attr( $ctx['tel'] ); ?>"><?php echo nss_pp_icon( 'phone' ); ?> <?php echo esc_html( isset( $f['phone_display'] ) ? $f['phone_display'] : '' ); ?></a>
                </div>
            </div>
        </section>
        <section class="nss-section">
            <div class="nss-wrap">
                <div class="nss-rc-brands">
                    <?php foreach ( nss_rc_brands() as $key => $b ) :
                        $rows  = nss_rc_products( $key );
                        $range = nss_rc_price_range( $rows ); ?>
                    <a class="nss-rc-brand" href="<?php echo esc_url( nss_rc_url( $key ) ); ?>">
                        <strong><?php echo esc_html( $b['label'] ); ?></strong>
                        <span><?php echo $rows ? count( $rows ) . ' repairs &middot; from ' . nss_rc_money( $range[0] ) : 'Price on request'; ?></span>
                        <small><?php echo esc_html( $b['models'] ); ?></small>
                        <em>See prices &rarr;</em>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php if ( function_exists( 'nss_rt_render_overview' ) ) nss_rt_render_overview( 'Laptop repair prices by problem', 'Lowest starting price across all brands. Tap a repair to compare brands.' ); ?>
        <?php if ( function_exists( 'nss_render_why_nss' ) ) nss_render_why_nss(); ?>
        <?php if ( function_exists( 'nss_render_final_cta' ) ) nss_render_final_cta( $ctx ); ?>
    </div>
    <?php
}
