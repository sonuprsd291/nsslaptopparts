<?php
/**
 * NSS Laptop Parts - Product Page Layout v3
 *
 * Three page types, detected per product:
 *   service - "... Cost" repair pages
 *   part    - spare parts
 *   refurb  - refurbished laptops
 *
 * Every claim on the page comes from nss_pp_facts() or from the product
 * itself (price, sale price, stock, per-product warranty field). Nothing
 * is invented per page: no fake MRP, ratings, timings or urgency.
 *
 * Output:
 *   buy box   -> appended to the short description (Kitify template)
 *   content   -> output in wp_footer, moved below the product tabs
 *   sticky    -> mobile-only bottom bar
 *
 * PHP 7.4 compatible. ASCII quotes only in PHP strings.
 *
 * @package nss-laptop-parts
 * @version 3.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =====================================================
   BUSINESS FACTS - single source of truth
   Confirmed by NSS on 2026-11-11 (founding year 2012 confirmed 2026-11-12). Edit here only.
   ===================================================== */
function nss_pp_facts() {
    return array(
        'phone_display' => '+91 97113 08884',
        'phone_tel'     => '+919711308884',
        'wa'            => '919711308884',
        'since'         => 2012,
        'customers'     => '50,000+',
        'rating'        => '4.8',
        'reviews'       => '4,000+',
        /* All cities NSS serves: cities with an NSS service centre first, then
           partner cities (see inc/service-centres.php). Value = city page path or ''. */
        'cities'        => array(
            'Delhi'         => '/laptop-repair-in-delhi-ncr/',
            'Gurugram'      => '',
            'Noida'         => '',
            'Mumbai'        => '/laptop-repair-in-mumbai/',
            'Thane'         => '',
            'Pune'          => '/laptop-repair-in-pune/',
            'Vadodara'      => '',
            'Indore'        => '',
            'Bangalore'     => '/laptop-repair-in-bangalore/',
            'Hyderabad'     => '',
            'Chennai'       => '',
            'Kolkata'       => '',
            'Jaipur'        => '',
            'Kota'          => '',
            'Lucknow'       => '',
            'Bhopal'        => '',
            'Visakhapatnam' => '',
            'Dehradun'      => '',
            'Bhubaneswar'   => '',
            'Prayagraj'     => '',
            'Patna'         => '',
        ),
    );
}

/* =====================================================
   HELPERS
   ===================================================== */
function nss_pp_brand( $product ) {
    $b = function_exists( 'nss_get_product_brand' ) ? nss_get_product_brand( $product ) : '';
    return $b ? $b : '';
}

function nss_pp_type( $product ) {
    $name = strtolower( $product->get_name() );
    if ( false !== strpos( $name, 'refurbished' ) ) return 'refurb';
    $terms = get_the_terms( $product->get_id(), 'product_cat' );
    if ( $terms && ! is_wp_error( $terms ) ) {
        foreach ( $terms as $t ) {
            if ( false !== strpos( $t->slug, 'refurb' ) ) return 'refurb';
        }
    }
    if ( function_exists( 'nss_is_cost_page' ) && nss_is_cost_page( $product ) ) return 'service';
    return 'part';
}

/* Kept for callers elsewhere in the theme. */
function nss_pp_is_cost( $product ) {
    return 'service' === nss_pp_type( $product );
}

/* "HP Laptop Power (Button, Jack & IC) Cost" -> "Power (Button, Jack & IC)" */
function nss_pp_service_label( $name, $brand ) {
    $label = $name;
    /* Whole-word only: "HP" must not eat the "hp" in "Touchpad". */
    if ( $brand ) $label = preg_replace( '/\b' . preg_quote( $brand, '/' ) . '\b/i', '', $label );
    $label = preg_replace( '/\b(laptop|replacement|repair|service|cost|price)\b/i', '', $label );
    $label = trim( preg_replace( '/\s+/', ' ', $label ), " -/" );
    return '' !== $label ? $label : 'Repair';
}

function nss_pp_part_label( $name, $id = 0 ) {
    /* From the checked facts first: "LCD screen hinges" are hinges. */
    $kind = $id && function_exists( 'nss_ps_kind' ) ? nss_ps_kind( $id ) : '';
    if ( '' !== $kind ) return 'body' === $kind ? 'body part' : $kind;
    $p = function_exists( 'nss_get_part_type' ) ? nss_get_part_type( $name ) : 'part';
    return $p ? $p : 'part';
}

function nss_pp_warranty( $product ) {
    $w = trim( (string) $product->get_meta( '_nss_warranty' ) );
    if ( '' === $w ) $w = trim( (string) $product->get_attribute( 'warranty' ) );
    return $w;
}

function nss_pp_money( $n ) {
    return '&#8377;' . number_format( (float) $n );
}

function nss_pp_wa( $msg ) {
    $f = nss_pp_facts();
    return 'https://wa.me/' . $f['wa'] . '?text=' . rawurlencode( $msg );
}

function nss_pp_city_count() {
    return count( nss_pp_facts()['cities'] );
}

/* Full list, plain text: "Delhi, Mumbai, ... and Patna" (FAQ answers). */
function nss_pp_cities_text() {
    $c = array_keys( nss_pp_facts()['cities'] );
    $last = array_pop( $c );
    return implode( ', ', $c ) . ' and ' . $last;
}

/* Full list with links where a city page exists. */
function nss_pp_cities_links( $sep = ', ' ) {
    $out = array();
    foreach ( nss_pp_facts()['cities'] as $city => $path ) {
        $out[] = $path ? '<a href="' . esc_url( home_url( $path ) ) . '">' . esc_html( $city ) . '</a>' : esc_html( $city );
    }
    if ( ', ' !== $sep ) return implode( $sep, $out );
    $last = array_pop( $out );
    return implode( ', ', $out ) . ' and ' . $last;
}

/* Short form for one-liners: "21 cities including Delhi, Mumbai, ... and Kolkata". */
function nss_pp_cities_short( $links = false ) {
    $cities = nss_pp_facts()['cities'];
    $top = array_slice( $cities, 0, 6, true );
    $out = array();
    foreach ( $top as $city => $path ) {
        $out[] = ( $links && $path ) ? '<a href="' . esc_url( home_url( $path ) ) . '">' . esc_html( $city ) . '</a>' : ( $links ? esc_html( $city ) : $city );
    }
    $last = array_pop( $out );
    return count( $cities ) . ' cities including ' . implode( ', ', $out ) . ' and ' . $last;
}

function nss_pp_icon( $name ) {
    $p = array(
        'check'  => '<path d="M20 6 9 17l-5-5"/>',
        'truck'  => '<path d="M1 3h15v13H1z"/><path d="M16 8h4l3 3v5h-7z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
        'card'   => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/>',
        'cash'   => '<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/>',
        'return' => '<path d="M3 7v6h6"/><path d="M3 13a9 9 0 1 0 3-7.7L3 8"/>',
        'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        'pin'    => '<path d="M12 22s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/>',
        'quote'  => '<path d="M9 11H5a2 2 0 0 1-2-2V5h6z"/><path d="M21 11h-4a2 2 0 0 1-2-2V5h6z"/><path d="M5 11c0 3-1 5-2 6"/><path d="M17 11c0 3-1 5-2 6"/>',
        'phone'  => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8.1 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
        'box'    => '<path d="M21 8 12 3 3 8v8l9 5 9-5z"/><path d="m3 8 9 5 9-5"/><path d="M12 13v8"/>',
        'tool'   => '<path d="M14.7 6.3a4 4 0 0 0 5 5L22 13.6 13.6 22l-2.3-2.3a4 4 0 0 0-5-5L4 12.4 12.4 4z"/>',
        'star'   => '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>',
    );
    $body = isset( $p[ $name ] ) ? $p[ $name ] : $p['check'];
    $fill = 'star' === $name ? 'currentColor' : 'none';
    return '<svg class="nss-ic" width="20" height="20" viewBox="0 0 24 24" fill="' . $fill . '" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $body . '</svg>';
}

function nss_pp_wa_svg( $size = 20 ) {
    return '<svg width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1-.3-.1-.5-.1-.7.1-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-.3-.1-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.4-.5c.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.1.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.8-.7 2-1.4.2-.7.2-1.3.2-1.4-.1-.1-.3-.2-.6-.3zM12 21.8a9.9 9.9 0 0 1-5-1.4l-.4-.2-3.7 1 1-3.6-.2-.4a9.9 9.9 0 1 1 8.3 4.6zm8.4-18.3A11.8 11.8 0 0 0 12 0C5.5 0 .2 5.3.2 11.9c0 2.1.5 4.1 1.6 5.9L0 24l6.3-1.7a11.9 11.9 0 0 0 5.7 1.4c6.6 0 11.9-5.3 11.9-11.9 0-3.2-1.2-6.2-3.5-8.4z"/></svg>';
}

/* =====================================================
   ADMIN: per-product Warranty field
   Product > General tab. Blank = not shown on the page.
   ===================================================== */
add_action( 'woocommerce_product_options_general_product_data', 'nss_pp_warranty_field' );
function nss_pp_warranty_field() {
    if ( ! function_exists( 'woocommerce_wp_text_input' ) ) return;
    woocommerce_wp_text_input( array(
        'id'          => '_nss_warranty',
        'label'       => 'Warranty',
        'placeholder' => 'e.g. 6 months',
        'desc_tip'    => true,
        'description' => 'Shown on the product page. Leave blank to hide.',
    ) );
}
add_action( 'woocommerce_admin_process_product_object', 'nss_pp_save_warranty' );
function nss_pp_save_warranty( $product ) {
    if ( isset( $_POST['_nss_warranty'] ) ) {
        $product->update_meta_data( '_nss_warranty', sanitize_text_field( wp_unslash( $_POST['_nss_warranty'] ) ) );
    }
}

/* =====================================================
   CONTEXT - everything a block needs, computed once
   ===================================================== */
function nss_pp_ctx() {
    static $ctx = null;
    if ( null !== $ctx ) return $ctx;
    $product = nss_get_current_product();
    if ( ! $product ) return $ctx = false;

    $name    = $product->get_name();
    $brand   = nss_pp_brand( $product );
    $type    = nss_pp_type( $product );
    $price   = (float) $product->get_price();
    $regular = (float) $product->get_regular_price();
    $label   = 'service' === $type ? nss_pp_service_label( $name, $brand ) : nss_pp_part_label( $name, $product->get_id() );

    if ( 'service' === $type ) {
        $wa_msg = 'Hi NSS, I need ' . $name . '. My laptop model is: ';
    } elseif ( 'refurb' === $type ) {
        $wa_msg = 'Hi NSS, I am interested in: ' . $name . '. ';
    } else {
        $wa_msg = 'Hi NSS, please confirm this part fits my laptop: ' . $name . '. My model number is: ';
    }

    return $ctx = array(
        'product'  => $product,
        'name'     => $name,
        'brand'    => $brand,
        'type'     => $type,
        'label'    => $label,
        'price'    => $price,
        'regular'  => $regular,
        'on_sale'  => $regular > $price && $price > 0,
        'warranty' => nss_pp_warranty( $product ),
        'wa'       => nss_pp_wa( $wa_msg ),
        'tel'      => 'tel:' . nss_pp_facts()['phone_tel'],
    );
}

/* =====================================================
   1. BUY BOX - sits under the short description
   ===================================================== */
/* $part: 'all', or 'top' (rating, price note) and 'rest' (facts, fit check)
   for the product page in inc/product-view.php, which has the buttons in between. */
function nss_pp_buybox( $part = 'all' ) {
    $c = nss_pp_ctx();
    if ( ! $c ) return;
    $f = nss_pp_facts();
    $years = (int) date( 'Y' ) - $f['since'];
    ?>
    <div class="nss-buybox nss-buybox--<?php echo esc_attr( $c['type'] ); ?>">

        <?php if ( 'rest' !== $part ) : ?>
        <p class="nss-proof">
            <span class="nss-proof__rating"><?php echo nss_pp_icon( 'star' ); ?> <?php echo esc_html( $f['rating'] ); ?></span>
            <span>Google rating from <?php echo esc_html( $f['reviews'] ); ?> reviews</span>
            <span class="nss-dot" aria-hidden="true"></span>
            <span><?php echo esc_html( $f['customers'] ); ?> customers since <?php echo (int) $f['since']; ?></span>
        </p>

        <?php if ( 'all' === $part && $c['on_sale'] ) :
            $save = $c['regular'] - $c['price'];
            $pct  = (int) round( $save / $c['regular'] * 100 ); ?>
        <p class="nss-saving">
            <span class="nss-saving__tag">You save <?php echo nss_pp_money( $save ); ?> (<?php echo $pct; ?>%)</span>
        </p>
        <?php endif; ?>

        <?php if ( 'service' === $c['type'] && $c['price'] > 0 ) : ?>
        <p class="nss-price-hint">Starting price for most models. We confirm the final price after checking your laptop, before any work starts.</p>
        <?php endif; ?>
        <?php endif; ?>

        <?php if ( 'top' !== $part ) : ?>
        <ul class="nss-keyfacts">
        <?php if ( 'service' === $c['type'] ) : ?>
            <li><?php echo nss_pp_icon( 'pin' ); ?><span>Doorstep pickup &amp; drop, or walk in at <?php echo (int) nss_sc_count(); ?> NSS service centres</span></li>
            <li><?php echo nss_pp_icon( 'quote' ); ?><span>Price confirmed before repair starts</span></li>
            <?php if ( $c['warranty'] ) : ?>
            <li><?php echo nss_pp_icon( 'shield' ); ?><span><?php echo esc_html( $c['warranty'] ); ?> warranty</span></li>
            <?php endif; ?>
            <li><?php echo nss_pp_icon( 'phone' ); ?><span>Talk to a technician: <a href="<?php echo esc_attr( $c['tel'] ); ?>"><?php echo esc_html( $f['phone_display'] ); ?></a></span></li>
        <?php else : ?>
            <?php if ( $c['product']->is_in_stock() ) : ?>
            <li class="nss-keyfacts__stock"><?php echo nss_pp_icon( 'box' ); ?><span>In stock</span></li>
            <?php endif; ?>
            <li><?php echo nss_pp_icon( 'truck' ); ?><span>Free delivery across India</span></li>
            <li><?php echo nss_pp_icon( 'card' ); ?><span>Prepaid orders only: UPI, cards, netbanking</span></li>
            <li><?php echo nss_pp_icon( 'return' ); ?><span>7-day replacement</span></li>
            <?php if ( $c['warranty'] ) : ?>
            <li><?php echo nss_pp_icon( 'shield' ); ?><span><?php echo esc_html( $c['warranty'] ); ?> warranty</span></li>
            <?php endif; ?>
        <?php endif; ?>
        </ul>

        <?php if ( function_exists( 'nss_mc_has_check' ) && nss_mc_has_check( $c ) ) : nss_mc_box( $c ); ?>
        <?php elseif ( 'part' === $c['type'] ) : ?>
        <a class="nss-fitcheck" href="<?php echo esc_url( $c['wa'] ); ?>" target="_blank" rel="noopener">
            <?php echo nss_pp_icon( 'search' ); ?>
            <span><strong>Not sure it fits?</strong> Send your model number on WhatsApp and we'll check before you order.</span>
        </a>
        <?php elseif ( 'refurb' === $c['type'] ) : ?>
        <a class="nss-fitcheck" href="<?php echo esc_url( $c['wa'] ); ?>" target="_blank" rel="noopener">
            <?php echo nss_pp_icon( 'search' ); ?>
            <span><strong>Questions before you buy?</strong> Ask us on WhatsApp about condition, battery or upgrades.</span>
        </a>
        <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php
}

/* =====================================================
   2. ACTIONS - Add to cart / Buy now / Enquiry popup
   Replaces the theme's stacked Add to Cart, "Get best deal on
   WhatsApp" button and inline Fluent Form. The existing Fluent
   Form (entries, notifications, WhatsApp redirect) is moved into
   a popup, not replaced.
   ===================================================== */
function nss_pp_can_buy( $c ) {
    $p = $c['product'];
    return 'service' !== $c['type']
        && $p->is_type( 'simple' )
        && $p->is_purchasable()
        && $p->is_in_stock()
        && $c['price'] > 0;
}

/* Repair-cost (service) pages stay lead-first: the booking form and call
 * are the main actions. Pay-online is offered only as a quiet secondary
 * link for visitors who already know they want the repair. */
function nss_pp_can_prepay( $c ) {
    $p = $c['product'];
    return 'service' === $c['type']
        && $p->is_type( 'simple' )
        && $p->is_purchasable()
        && $p->is_in_stock()
        && $c['price'] > 0;
}

function nss_pp_buy_now_url( $c ) {
    return add_query_arg( 'nss_buy_now', $c['product']->get_id(), get_permalink( $c['product']->get_id() ) );
}

/* Buy now: add one unit if it is not already in the cart, go to checkout. */
add_action( 'template_redirect', 'nss_pp_buy_now', 5 );
function nss_pp_buy_now() {
    if ( empty( $_GET['nss_buy_now'] ) || ! function_exists( 'WC' ) || ! WC()->cart ) return;
    $id      = absint( $_GET['nss_buy_now'] );
    $product = wc_get_product( $id );
    if ( ! $product || ! $product->is_type( 'simple' ) || ! $product->is_purchasable() || ! $product->is_in_stock() ) return;
    $in_cart = false;
    foreach ( WC()->cart->get_cart() as $item ) {
        if ( (int) $item['product_id'] === $id ) { $in_cart = true; break; }
    }
    if ( ! $in_cart ) WC()->cart->add_to_cart( $id, 1 );
    nocache_headers();
    wp_safe_redirect( wc_get_checkout_url() );
    exit;
}

function nss_pp_modal_copy( $c ) {
    if ( 'service' === $c['type'] ) {
        return array( 'Book your repair', 'Leave your details and the problem. We\'ll call you back to confirm the price and arrange pickup or a branch visit.', 'Book repair' );
    }
    if ( 'refurb' === $c['type'] ) {
        return array( 'Ask about this laptop', 'Leave your details and your question about condition, battery, upgrades or delivery. We\'ll get back to you shortly.', 'Ask a question' );
    }
    return array( 'Get the best price', 'Leave your details and laptop model. We\'ll call you back with the best price and confirm it fits.', 'Get best price' );
}

/* Enquiry form: Gravity Form 1 (as requested). Falls back to the theme's
 * Fluent Form if Gravity Forms or form 1 is unavailable. */
function nss_pp_gf_id() {
    return 1;
}
function nss_pp_gf_available() {
    if ( ! class_exists( 'GFAPI' ) || ! function_exists( 'gravity_form' ) ) return false;
    $form = GFAPI::get_form( nss_pp_gf_id() );
    return $form && ! empty( $form['is_active'] ) && empty( $form['is_trash'] );
}
add_action( 'wp_enqueue_scripts', 'nss_pp_gf_enqueue', 20 );
function nss_pp_gf_enqueue() {
    if ( ( nss_is_product() || ( function_exists( 'nss_search_is_new' ) && nss_search_is_new() ) ) && function_exists( 'gravity_form_enqueue_scripts' ) && nss_pp_gf_available() ) {
        gravity_form_enqueue_scripts( nss_pp_gf_id(), true );
    }
}
function nss_pp_gf_submit_label( $button ) {
    return preg_replace( "/value='[^']*'|value=\"[^\"]*\"/", "value='Request a call back'", $button, 1 );
}
function nss_pp_gf_html() {
    if ( ! nss_pp_gf_available() ) return '';
    /* id, title, description, display inactive, field values, AJAX, tabindex, echo */
    add_filter( 'gform_submit_button_' . nss_pp_gf_id(), 'nss_pp_gf_submit_label' );
    $html = gravity_form( nss_pp_gf_id(), false, false, false, null, true, 0, false );
    remove_filter( 'gform_submit_button_' . nss_pp_gf_id(), 'nss_pp_gf_submit_label' );
    return is_string( $html ) ? $html : '';
}

/* The buttons. $placed: printed where they belong, so no script has to move them. */
function nss_pp_actions( $placed = false ) {
    $c = nss_pp_ctx();
    if ( ! $c || ! nss_pp_claim( 'actions' ) ) return;
    $buy   = nss_pp_can_buy( $c );
    $copy  = nss_pp_modal_copy( $c );
    $id    = $c['product']->get_id();
    ?>
    <div class="nss-actions nss-actions--<?php echo esc_attr( $c['type'] ); ?>" id="nss-actions" data-buy="<?php echo $buy ? '1' : '0'; ?>"<?php echo $placed ? ' data-placed' : ' hidden'; ?>>
        <?php if ( $buy ) : ?>
        <div class="nss-actions__row">
            <a href="<?php echo esc_url( add_query_arg( 'add-to-cart', $id, get_permalink( $id ) ) ); ?>" data-quantity="1" data-product_id="<?php echo (int) $id; ?>" class="nss-act nss-act--cart add_to_cart_button ajax_add_to_cart" rel="nofollow">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
                Add to cart
            </a>
            <a href="<?php echo esc_url( nss_pp_buy_now_url( $c ) ); ?>" class="nss-act nss-act--buy" rel="nofollow">Buy now</a>
        </div>
        <button type="button" class="nss-act nss-act--enquire" data-nss-open="enquiry"><?php echo nss_pp_icon( 'quote' ); ?> <?php echo esc_html( $copy[2] ); ?></button>
        <?php elseif ( 'service' === $c['type'] ) : ?>
        <div class="nss-actions__row">
            <button type="button" class="nss-act nss-act--wa" data-nss-open="enquiry"><?php echo nss_pp_wa_svg( 18 ); ?> Book repair</button>
            <a href="<?php echo esc_attr( $c['tel'] ); ?>" class="nss-act nss-act--ghost"><?php echo nss_pp_icon( 'phone' ); ?> Call us</a>
        </div>
        <?php if ( nss_pp_can_prepay( $c ) ) : ?>
        <p class="nss-actions__prepay">Already sure? <a href="<?php echo esc_url( nss_pp_buy_now_url( $c ) ); ?>" class="nss-prepay-link" rel="nofollow">Buy now: pay starting price <?php echo nss_pp_money( $c['price'] ); ?></a>. We'll call to confirm your model, and agree any extra cost with you before starting.</p>
        <?php endif; ?>
        <?php else : ?>
        <button type="button" class="nss-act nss-act--wa" data-nss-open="enquiry"><?php echo nss_pp_icon( 'quote' ); ?> <?php echo esc_html( $copy[2] ); ?></button>
        <?php endif; ?>
        <p class="nss-actions__note"><?php echo nss_pp_icon( 'shield' ); ?> Secure checkout<?php if ( 'service' !== $c['type'] ) : ?> &middot; Prepaid orders only<?php endif; ?></p>
    </div>
    <?php
}

/* The enquiry popup. */
function nss_pp_modal() {
    $c = nss_pp_ctx();
    if ( ! $c ) return;
    $copy = nss_pp_modal_copy( $c );
    ?>
    <div class="nss-modal" id="nss-enquiry" role="dialog" aria-modal="true" aria-labelledby="nss-enquiry-title" hidden>
        <div class="nss-modal__overlay" data-nss-close></div>
        <div class="nss-modal__box" role="document">
            <button type="button" class="nss-modal__close" data-nss-close aria-label="Close">&times;</button>
            <p class="nss-modal__eyebrow"><?php echo esc_html( $c['name'] ); ?></p>
            <h2 class="nss-modal__title" id="nss-enquiry-title"><?php echo esc_html( $copy[0] ); ?></h2>
            <p class="nss-modal__sub"><?php echo esc_html( $copy[1] ); ?></p>
            <?php $nss_gf = nss_pp_gf_html(); ?>
            <div class="nss-modal__form" id="nss-enquiry-slot" data-source="<?php echo $nss_gf ? 'gf' : 'ff'; ?>"><?php echo $nss_gf; // Gravity Forms output is already escaped ?></div>
            <p class="nss-modal__alt">Prefer to chat directly? <a href="<?php echo esc_url( $c['wa'] ); ?>" target="_blank" rel="noopener">Open WhatsApp</a> or call <a href="<?php echo esc_attr( $c['tel'] ); ?>"><?php echo esc_html( nss_pp_facts()['phone_display'] ); ?></a></p>
        </div>
    </div>
    <?php
}

function nss_pp_actions_script() {
    $c = nss_pp_ctx();
    if ( ! $c ) return;
    ?>
    <script>
    (function(){
        var actions = document.getElementById('nss-actions');
        var modal   = document.getElementById('nss-enquiry');
        var slot    = document.getElementById('nss-enquiry-slot');
        if (!actions || !modal) return;
        document.body.appendChild(modal);
        var scope = document.querySelector('.elementor-location-single.product') || document;
        function widget(type){ return scope.querySelector('[data-widget_type^="' + type + '."], .elementor-widget-' + type); }

        /* 1. Popup form: Gravity Form 1 is rendered into the slot server-side.
              The theme's inline Fluent Form is hidden; it is only moved into
              the popup as a fallback when Gravity Forms is unavailable. */
        var ff = scope.querySelector('.frm-fluent-form');
        var formWidget = ff ? (ff.closest('.elementor-widget') || ff.parentNode) : null;
        var form = slot.querySelector('form');
        if (!form && ff) {
            slot.appendChild(ff.closest('.fluentform') || ff);
            form = ff;
        }
        if (formWidget) formWidget.classList.add('nss-hide');

        /* 2. Put our action block where the theme's Add to Cart was */
        if (!actions.hasAttribute('data-placed')) (function(){
        var atcWidget = widget('kitify-addtocart');
        var anchor = atcWidget || (formWidget && formWidget.parentNode ? formWidget : null);
        if (!anchor) { actions.hidden = false; return; }
        anchor.parentNode.insertBefore(actions, anchor);
        actions.hidden = false;
        if (actions.getAttribute('data-buy') === '1' || <?php echo 'service' === $c['type'] ? 'true' : 'false'; ?>) {
            if (atcWidget) atcWidget.classList.add('nss-hide');
        }
        /* Theme's "Get best deal on WhatsApp" button: replaced by our enquiry button */
        scope.querySelectorAll('[data-widget_type^="kitify-button."], [data-widget_type^="button."]').forEach(function(w){
            if (/whatsapp/i.test(w.textContent) && !w.contains(actions)) w.classList.add('nss-hide');
        });
        })();

        /* 3. Popup open / close */
        var lastFocus = null;
        function open(){
            if (!form) { var wa = <?php echo wp_json_encode( $c['wa'] ); ?>; window.open(wa, '_blank'); return; }
            lastFocus = document.activeElement;
            modal.hidden = false;
            document.documentElement.classList.add('nss-modal-open');
            var q = modal.querySelector('textarea');
            if (q && !q.value) q.value = <?php echo wp_json_encode( ( 'service' === $c['type'] ? 'Hi, I need: ' : 'Hi, I am interested in: ' ) . $c['name'] . '. My laptop model: ' ); ?>;
            setTimeout(function(){ var first = modal.querySelector('form input:not([type=hidden]):not([type=submit]), form textarea'); (first || q || modal.querySelector('button')).focus(); }, 50);
        }
        function close(){
            modal.hidden = true;
            document.documentElement.classList.remove('nss-modal-open');
            if (lastFocus) lastFocus.focus();
        }
        document.addEventListener('click', function(e){
            var t = e.target.closest('[data-nss-open]');
            if (t) { e.preventDefault(); open(); return; }
            if (e.target.closest('[data-nss-close]')) { e.preventDefault(); close(); }
        });
        document.addEventListener('keydown', function(e){ if (e.key === 'Escape' && !modal.hidden) close(); });
        window.nssOpenEnquiry = open;
    })();
    </script>
    <?php
}

/* =====================================================
   2b. MOBILE STICKY BAR
   ===================================================== */
function nss_sticky_cta_mobile() {
    $c = nss_pp_ctx();
    if ( ! $c ) return;
    $buy = nss_pp_can_buy( $c );
    ?>
    <div class="nss-sticky-mobile" id="nssStickyBar" aria-label="Quick actions">
        <?php if ( $c['price'] > 0 ) : ?>
        <div class="nss-sticky-price">
            <small><?php echo 'service' === $c['type'] ? 'From' : 'Price'; ?></small>
            <?php echo nss_pp_money( $c['price'] ); ?>
        </div>
        <?php endif; ?>
        <?php if ( 'service' === $c['type'] ) : ?>
        <button type="button" class="nss-sticky-btn nss-sticky-btn--wa" data-nss-open="enquiry"><?php echo nss_pp_wa_svg( 18 ); ?> Book repair</button>
        <a href="<?php echo esc_attr( $c['tel'] ); ?>" class="nss-sticky-btn nss-sticky-btn--icon" aria-label="Call NSS"><?php echo nss_pp_icon( 'phone' ); ?></a>
        <?php elseif ( $buy ) : ?>
        <a href="<?php echo esc_url( nss_pp_buy_now_url( $c ) ); ?>" class="nss-sticky-btn nss-sticky-btn--cart" rel="nofollow">Buy now</a>
        <button type="button" class="nss-sticky-btn nss-sticky-btn--icon nss-sticky-btn--waicon" data-nss-open="enquiry" aria-label="Ask on WhatsApp"><?php echo nss_pp_wa_svg( 20 ); ?></button>
        <?php else : ?>
        <button type="button" class="nss-sticky-btn nss-sticky-btn--wa" data-nss-open="enquiry"><?php echo nss_pp_wa_svg( 18 ); ?> Get best price</button>
        <?php endif; ?>
    </div>
    <script>
    (function(){
        var bar = document.getElementById('nssStickyBar');
        if (!bar) return;
        var target = document.getElementById('nss-actions') || document.querySelector('.nss-buybox');
        if (!target || !('IntersectionObserver' in window)) { bar.classList.add('nss-sticky--visible'); document.body.classList.add('nss-sticky-on'); return; }
        new IntersectionObserver(function(e){
            var show = !e[0].isIntersecting && e[0].boundingClientRect.top < 0;
            bar.classList.toggle('nss-sticky--visible', show);
            document.body.classList.toggle('nss-sticky-on', show);
        }).observe(target);
    })();
    </script>
    <?php
}

/* =====================================================
   3. CONTENT BELOW THE TABS
   ===================================================== */
function nss_keyword_content_section() {
    $c = nss_pp_ctx();
    if ( ! $c ) return;
    echo '<div class="nss-page-content">';
    if ( 'service' === $c['type'] )      nss_render_service_content( $c );
    elseif ( 'refurb' === $c['type'] )   { nss_ps_render( $c ); nss_render_refurb_content( $c ); }
    else                                 { nss_ps_render( $c ); nss_render_parts_content( $c ); }
    nss_render_why_nss();
    nss_pl_render( $c );
    nss_render_faq( $c );
    nss_render_final_cta( $c );
    echo '</div>';
}

/* ---------- Service pages ---------- */
function nss_render_service_content( $c ) {
    $brand = $c['brand'] ? $c['brand'] : 'laptop';
    $label = $c['label'];
    $lower = strtolower( $label );
    $named = nss_pl_repair_of( $c['product'] );
    $title = $named ? $named['name'] : trim( $c['brand'] . ' laptop ' . $lower ) . ' repair';

    $searched = $named ? nss_pf_searched( $named ) : '';

    $signs_map = array(
        'battery'     => array( 'Laptop shuts down soon after unplugging', 'Battery percentage drops or jumps suddenly', 'Laptop runs only when the charger is connected', 'Battery looks swollen or the case is lifting' ),
        'screen'      => array( 'Cracked or broken display', 'Lines, dead pixels or patches on screen', 'Display flickers or goes black', 'Very dim image or no backlight' ),
        'display'     => array( 'Cracked or broken display', 'Lines, dead pixels or patches on screen', 'Display flickers or goes black', 'Very dim image or no backlight' ),
        'touchscreen' => array( 'Touch does not respond in some areas', 'Phantom touches or random clicks', 'Cracked glass on the touch panel', 'Touch works only after a restart' ),
        'panel'       => array( 'Cracked or broken display', 'Lines, dead pixels or patches on screen', 'Display flickers or goes black', 'Very dim image or no backlight' ),
        'keyboard'    => array( 'Keys not responding or stuck', 'Keys typing the wrong characters', 'Keys damaged after a liquid spill', 'Keyboard backlight not working' ),
        'motherboard' => array( 'Laptop powers on but shows no display', 'Laptop does not start at all', 'Ports stop working', 'Laptop stopped working after a liquid spill' ),
        'fan'         => array( 'Laptop gets very hot and slows down', 'Loud, grinding or rattling fan noise', 'Laptop shuts down under load', 'Fan does not spin at all' ),
        'touchpad'    => array( 'Cursor jumps or does not move', 'Clicks not registering', 'Scroll and gestures not working', 'Touchpad surface damaged' ),
        'hinge'       => array( 'Lid does not stay at an angle', 'Hinge area is cracked', 'Screen wobbles while typing', 'Hinge is loose or detached' ),
        'speaker'     => array( 'No sound from the speakers', 'Crackling or distorted sound', 'Only one side plays sound', 'Sound cuts out randomly' ),
        'charging'    => array( 'Laptop does not charge when plugged in', 'Charging works only at a certain angle', 'Charging port feels loose', 'Burn marks around the charging port' ),
        'power'       => array( 'Laptop does not turn on', 'Power button needs repeated presses', 'Laptop does not charge', 'Laptop turns off on its own' ),
        'hard drive'  => array( 'Laptop is very slow to start', 'Files disappear or will not open', 'Clicking noise from the drive', 'Error messages about the disk on start-up' ),
        'ssd'         => array( 'Laptop is very slow to start', 'Files disappear or will not open', 'Laptop freezes during use', 'Error messages about the disk on start-up' ),
        'ram'         => array( 'Laptop freezes or restarts on its own', 'Blue screen errors', 'Beeping and no display on start-up', 'Slow with many apps open' ),
        'webcam'      => array( 'Camera not detected in apps', 'Black or frozen camera image', 'Blurry or discoloured image', 'Camera light on but no picture' ),
        'hardware'    => array( 'Laptop restarts or freezes and you do not know why', 'Beeps or blinking lights on start-up', 'Laptop does not turn on after a fall or a spill', 'A repair elsewhere did not fix the problem' ),
        'upgrade'     => array( 'Laptop is slow with several apps or tabs open', 'Start-up takes minutes', 'Storage is almost full', 'You still use a hard disk instead of an SSD' ),
        'headphone'   => array( 'No sound from headphones', 'Sound only in one ear', 'Headphones not detected', 'Crackling when the plug moves' ),
    );
    $signs = array();
    foreach ( $signs_map as $key => $list ) {
        if ( false !== strpos( $lower, $key ) ) { $signs = $list; break; }
    }

    $models = array(
        'hp'        => 'Pavilion, Envy, Spectre, Victus, Omen, ProBook, EliteBook, 14s / 15s series',
        'dell'      => 'Inspiron, Vostro, Latitude, XPS, G series, Precision',
        'lenovo'    => 'IdeaPad, ThinkPad, ThinkBook, Yoga, Legion, V series',
        'acer'      => 'Aspire, Nitro, Swift, Spin, Predator, Extensa, TravelMate',
        'asus'      => 'VivoBook, ZenBook, TUF, ROG, ExpertBook',
        'msi'       => 'Modern, Prestige, Katana, GF series, Stealth, Raider',
        'microsoft' => 'Surface Pro, Surface Laptop, Surface Go, Surface Book',
        'apple'     => 'MacBook Air, MacBook Pro',
    );
    $model_str = isset( $models[ strtolower( $c['brand'] ) ] ) ? $models[ strtolower( $c['brand'] ) ] : '';
    ?>
    <section class="nss-section" id="nss-overview">
        <div class="nss-wrap nss-grid-2">
            <div>
                <p class="nss-eyebrow"><?php echo esc_html( trim( $c['brand'] . ' laptop repair' ) ); ?></p>
                <h2 class="nss-h2"><?php echo esc_html( $searched ? ucfirst( $searched ) . ' in India' : $title . ': price and what to expect' ); ?></h2>
                <p class="nss-lead">
                    <?php if ( $c['price'] > 0 ) : ?>
                    <?php echo esc_html( $title ); ?> at NSS starts at <strong><?php echo nss_pp_money( $c['price'] ); ?></strong>.
                    <?php endif; ?>
                    The final price depends on your exact model and the part it needs, so a technician checks your laptop first and confirms the price with you before starting work.
                </p>
                <?php if ( $signs ) : ?>
                <h3 class="nss-h3">Signs you may need this repair</h3>
                <ul class="nss-list nss-list--signs">
                    <?php foreach ( $signs as $s ) : ?><li><?php echo esc_html( $s ); ?></li><?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
            <aside class="nss-card">
                <h3 class="nss-h3"><?php echo $c['brand'] ? esc_html( $c['brand'] ) . ' models we work on' : 'Models we work on'; ?></h3>
                <?php if ( $model_str ) : ?>
                <p><?php echo esc_html( $model_str ); ?>, and other <?php echo esc_html( $brand ); ?> models.</p>
                <?php else : ?>
                <p>HP, Dell, Lenovo, Acer, Asus, MSI, Microsoft Surface and Apple laptops.</p>
                <?php endif; ?>
                <p class="nss-muted">Send your model number on WhatsApp and we'll confirm part availability and price.</p>
                <a class="nss-btn nss-btn--wa nss-btn--block" href="<?php echo esc_url( $c['wa'] ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Get a quote on WhatsApp</a>
            </aside>
        </div>
    </section>

    <section class="nss-section nss-section--tint" id="nss-process">
        <div class="nss-wrap">
            <h2 class="nss-h2">How the repair works</h2>
            <ol class="nss-steps">
                <li><span class="nss-steps__n">1</span><strong>Tell us the problem</strong><p>WhatsApp or call with your laptop model and what's wrong.</p></li>
                <li><span class="nss-steps__n">2</span><strong>Pickup or walk in</strong><p>Book doorstep pickup, or walk in at one of our <?php echo nss_sc_link(); ?> in <?php echo esc_html( nss_sc_regions_text() ); ?>.</p></li>
                <li><span class="nss-steps__n">3</span><strong>Check and confirm price</strong><p>A technician checks the laptop and confirms the price. Nothing is repaired without your approval.</p></li>
                <li><span class="nss-steps__n">4</span><strong>Repair and return</strong><p>We fix and test the laptop, then hand it back or drop it to you.</p></li>
            </ol>
        </div>
    </section>
    <?php
}

/* ---------- Spare parts ---------- */
function nss_render_parts_content( $c ) {
    $part = $c['label'];
    $f    = nss_pp_facts();
    $specs = nss_ps_get( $c['product']->get_id() );
    $goods = $specs && ! isset( $specs['Part'] ); /* monitors, new laptops, retail keyboards */
    ?>
    <section class="nss-section" id="nss-fit">
        <div class="nss-wrap<?php echo $goods ? '' : ' nss-grid-2'; ?>">
            <?php if ( ! $goods ) : ?>
            <div>
                <p class="nss-eyebrow">Before you order</p>
                <h2 class="nss-h2">Check that this <?php echo esc_html( $part ); ?> fits your laptop</h2>
                <p class="nss-lead">Laptop parts are matched by model number, not just brand or series. Two laptops from the same series can need different parts, so check your model number first.</p>
                <h3 class="nss-h3">How to find your laptop's model number</h3>
                <ol class="nss-list nss-list--num">
                    <li><strong>Sticker under the laptop.</strong> Look for "Model", "P/N" or "Product No." On older laptops it can be under the battery.</li>
                    <li><strong>In Windows.</strong> Press Windows + R, type <code>msinfo32</code> and press Enter. Note the "System Model" and "System SKU".</li>
                    <li><strong>On the old part.</strong> Batteries, chargers and screens usually have a part number printed on their label.</li>
                </ol>
                <a class="nss-btn nss-btn--wa" href="<?php echo esc_url( $c['wa'] ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Send model number on WhatsApp</a>
            </div>
            <?php endif; ?>
            <aside class="nss-card">
                <h3 class="nss-h3">Delivery, payment and returns</h3>
                <ul class="nss-list nss-list--icons">
                    <li><?php echo nss_pp_icon( 'truck' ); ?><span><strong>Free delivery</strong> across India</span></li>
                    <li><?php echo nss_pp_icon( 'card' ); ?><span><strong>Prepaid orders only:</strong> UPI, cards or netbanking</span></li>
                    <li><?php echo nss_pp_icon( 'return' ); ?><span><strong>7-day replacement</strong> for faulty parts</span></li>
                    <li><?php echo nss_pp_icon( 'shield' ); ?><span><strong>Warranty:</strong> <?php echo $c['warranty'] ? esc_html( $c['warranty'] ) : 'ask us for this part'; ?></span></li>
                </ul>
                <div class="nss-card__foot">
                    <?php echo nss_pp_icon( 'tool' ); ?>
                    <p><strong>Need it fitted?</strong> NSS has <?php echo nss_sc_link(); ?> in <?php echo esc_html( nss_sc_regions_text() ); ?>, plus partner centres in <?php echo count( nss_sc_partner_cities() ); ?> more cities. Ask us about installation when you order.</p>
                </div>
            </aside>
        </div>
    </section>
    <?php
}

/* ---------- Refurbished laptops ---------- */
function nss_render_refurb_content( $c ) {
    ?>
    <section class="nss-section" id="nss-refurb">
        <div class="nss-wrap nss-grid-2">
            <div>
                <p class="nss-eyebrow">Refurbished laptop</p>
                <h2 class="nss-h2">Is this the right laptop for you?</h2>
                <p class="nss-lead">A quick checklist to compare refurbished laptops before you buy.</p>
                <ul class="nss-list nss-list--check">
                    <li><strong>Processor.</strong> Check the generation as well as i3/i5/i7. A newer generation is usually faster and runs current Windows versions better.</li>
                    <li><strong>Memory (RAM).</strong> 8 GB is comfortable for office work and browsing. 16 GB suits heavy multitasking, design or coding.</li>
                    <li><strong>Storage.</strong> An SSD starts up and opens apps much faster than a hard disk. 512 GB or more suits most people.</li>
                    <li><strong>Battery.</strong> Battery life on a used laptop is usually shorter than when new. Ask us for this unit's battery health.</li>
                    <li><strong>Upgrades.</strong> Many models can take more RAM or a bigger SSD later. Ask us what this model supports.</li>
                </ul>
            </div>
            <aside class="nss-card">
                <h3 class="nss-h3">Delivery, payment and returns</h3>
                <ul class="nss-list nss-list--icons">
                    <li><?php echo nss_pp_icon( 'truck' ); ?><span><strong>Free delivery</strong> across India</span></li>
                    <li><?php echo nss_pp_icon( 'card' ); ?><span><strong>Prepaid orders only:</strong> UPI, cards or netbanking</span></li>
                    <li><?php echo nss_pp_icon( 'return' ); ?><span><strong>7-day replacement</strong> for faulty parts</span></li>
                    <li><?php echo nss_pp_icon( 'shield' ); ?><span><strong>Warranty:</strong> <?php echo $c['warranty'] ? esc_html( $c['warranty'] ) : 'ask us for this laptop'; ?></span></li>
                </ul>
                <a class="nss-btn nss-btn--wa nss-btn--block" href="<?php echo esc_url( $c['wa'] ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Ask about this laptop</a>
            </aside>
        </div>
    </section>
    <?php
}

/* ---------- Shared: Why NSS ---------- */
function nss_render_why_nss() {
    $f = nss_pp_facts();
    ?>
    <section class="nss-section nss-section--tint" id="nss-why">
        <div class="nss-wrap">
            <h2 class="nss-h2">Why customers choose NSS</h2>
            <div class="nss-stats">
                <div class="nss-stat"><strong><?php echo esc_html( $f['rating'] ); ?><span class="nss-stat__star"><?php echo nss_pp_icon( 'star' ); ?></span></strong><span>Google rating from <?php echo esc_html( $f['reviews'] ); ?> reviews</span></div>
                <div class="nss-stat"><strong><?php echo esc_html( $f['customers'] ); ?></strong><span>customers served</span></div>
                <div class="nss-stat"><strong><?php echo (int) $f['since']; ?></strong><span>repairing laptops since</span></div>
                <div class="nss-stat"><strong><?php echo (int) nss_sc_count(); ?> centres</strong><span><?php echo nss_sc_link( 'NSS service centres' ); ?>, plus partners in <?php echo count( nss_sc_partner_cities() ); ?> more cities</span></div>
            </div>
        </div>
    </section>
    <?php
}

/* ---------- Shared: FAQ ---------- */
function nss_pp_faqs( $c ) {
    $f     = nss_pp_facts();
    $phone = $f['phone_display'];
    if ( 'service' === $c['type'] && function_exists( 'nss_service_faqs' ) ) {
        return nss_service_faqs( $c['product'] );
    }
    $warranty = $c['warranty']
        ? 'This ' . ( 'refurb' === $c['type'] ? 'laptop' : $c['label'] ) . ' comes with ' . $c['warranty'] . ' warranty.'
        : 'Warranty depends on the item. Ask us on WhatsApp (' . $phone . ') for the warranty on this one before you order.';
    $common = array(
        array( 'q' => 'Is delivery free?', 'a' => 'Yes. Delivery is free across India.' ),
        array( 'q' => 'Can I pay Cash on Delivery?', 'a' => 'No. We take prepaid orders only: pay online by UPI, card or netbanking. Not sure the part fits? Talk to our support team on WhatsApp or by phone first, then place your order.' ),
        array( 'q' => 'Can I return it?', 'a' => 'You can ask for a replacement or refund within 7 days of delivery if the item is damaged, faulty or not as described. Contact us on WhatsApp or call ' . $phone . '. The Return & Refund Policy has the full terms.' ),
        array( 'q' => 'What warranty does it have?', 'a' => $warranty ),
    );
    $id    = (int) $c['product']->get_id();
    $laptop = 'refurb' === $c['type'] || 10147 === $id;
    $short = nss_pl_short_name( $id );
    $own   = nss_pf_product_faqs( $id, '' !== $short ? $short : nss_pd_feed_title( $id, $c['name'] ), $c['price'], $c['label'], $laptop, $phone );
    if ( 'refurb' === $c['type'] ) {
        return array_merge( $own, array(
            array( 'q' => 'What does refurbished mean?', 'a' => 'A refurbished laptop is a pre-owned laptop that has been restored for resale. Ask us on WhatsApp for this unit\'s condition and battery health before you buy.' ),
            array( 'q' => 'Can I upgrade the RAM or SSD?', 'a' => 'Many models support more RAM or a larger SSD. Ask us on WhatsApp and we will tell you what this model supports and what it costs.' ),
        ), $common );
    }
    $goods = '' === nss_ps_kind( $id ); /* chargers, monitors and other goods */
    if ( $laptop || ( nss_ps_get( $id ) && ! isset( nss_ps_get( $id )['Part'] ) ) ) return array_merge( $own, $common );
    return array_merge( $own, count( $own ) > 1 ? ( $goods || false !== stripos( nss_ps_get( $id )['Part'] ?? '', 'detachable' ) ? array() : array(
        array( 'q' => 'Can NSS fit it for me?', 'a' => 'Yes, at our service centres in ' . nss_sc_cities_text() . '. Ask us about the fitting charge when you order.' ),
    ) ) : array(
        array( 'q' => 'Will this ' . $c['label'] . ' fit my laptop?', 'a' => 'Parts are matched by model number, not just brand or series. Send your laptop model number on WhatsApp to ' . $phone . ' and we will confirm before you order.' ),
    ), array(
        array( 'q' => 'How do I find my laptop model number?', 'a' => 'Check the sticker under the laptop for "Model", "P/N" or "Product No.". In Windows, press Windows + R, type msinfo32 and look at System Model and System SKU.' ),
    ), $common );
}

function nss_render_faq( $c ) {
    $faqs = nss_pp_faqs( $c );
    if ( ! $faqs ) return;
    ?>
    <section class="nss-section" id="nss-faq">
        <div class="nss-wrap nss-wrap--narrow">
            <h2 class="nss-h2">Frequently asked questions</h2>
            <div class="nss-faq-list">
            <?php foreach ( $faqs as $i => $faq ) : ?>
                <details class="nss-faq-item"<?php echo 0 === $i ? ' open' : ''; ?>>
                    <summary><?php echo esc_html( $faq['q'] ); ?></summary>
                    <p><?php echo esc_html( $faq['a'] ); ?></p>
                </details>
            <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}

/* ---------- Shared: final CTA ---------- */
function nss_render_final_cta( $c ) {
    $f = nss_pp_facts();
    if ( 'service' === $c['type'] ) {
        $h = 'Get your laptop fixed';
        $p = 'Send your model and the problem. We will confirm the price and arrange pickup or a branch visit.';
        $b = 'Book on WhatsApp';
    } elseif ( 'refurb' === $c['type'] ) {
        $h = 'Have a question about this laptop?';
        $p = 'Ask us about condition, battery health, upgrades or delivery.';
        $b = 'Chat on WhatsApp';
    } else {
        $h = 'Not sure which part you need?';
        $p = 'Send your laptop model number and we will confirm the right part before you order.';
        $b = 'Check fit on WhatsApp';
    }
    ?>
    <section class="nss-section nss-cta">
        <div class="nss-wrap nss-cta__inner">
            <div>
                <h2 class="nss-cta__h"><?php echo esc_html( $h ); ?></h2>
                <p><?php echo esc_html( $p ); ?></p>
            </div>
            <div class="nss-cta__btns">
                <a href="<?php echo esc_url( $c['wa'] ); ?>" class="nss-btn nss-btn--wa" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> <?php echo esc_html( $b ); ?></a>
                <a href="<?php echo esc_attr( $c['tel'] ); ?>" class="nss-btn nss-btn--ghost"><?php echo nss_pp_icon( 'phone' ); ?> <?php echo esc_html( $f['phone_display'] ); ?></a>
            </div>
        </div>
    </section>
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
    nss_pp_buybox();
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
    nss_pp_actions();
    nss_pp_modal();
    nss_pp_actions_script();
    nss_sticky_cta_mobile();
}


/* Collapsible product description: shows a preview with a "Read more" toggle.
 * The full text stays in the page HTML, so search engines still see all of it. */
add_action( 'wp_footer', 'nss_pp_desc_collapse', 30 );
function nss_pp_desc_collapse() {
    if ( ! function_exists( 'is_product' ) || ! is_product() ) return;
    ?>
<script>
(function(){
  var p = document.getElementById('panel_description');
  if (!p || p.getAttribute('data-nss-collapse') || (p.textContent || '').length < 900) return;
  p.setAttribute('data-nss-collapse', '1');
  var inner = document.createElement('div');
  inner.className = 'nss-desc-body';
  while (p.firstChild) inner.appendChild(p.firstChild);
  p.appendChild(inner);
  p.classList.add('nss-desc', 'is-collapsed');
  var b = document.createElement('button');
  b.type = 'button';
  b.className = 'nss-desc-toggle';
  b.setAttribute('aria-expanded', 'false');
  b.innerHTML = '<span>Read full description</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
  p.appendChild(b);
  b.addEventListener('click', function(){
    var open = p.classList.toggle('is-collapsed') === false;
    b.setAttribute('aria-expanded', open ? 'true' : 'false');
    b.firstChild.textContent = open ? 'Show less' : 'Read full description';
    if (!open) { var y = p.getBoundingClientRect().top + window.pageYOffset - 120; window.scrollTo({ top: y, behavior: 'smooth' }); }
  });
})();
</script>
    <?php
}

/* Google reviews (Trustindex "Widgets for Google Reviews" plugin) in the
 * Reviews tab of repair-cost (service) products. Does nothing until the
 * plugin is active and connected. Native WooCommerce reviews stay below.
 * Keep the plugin's rich-snippet / schema option OFF: Google does not allow
 * third-party business reviews as Product review markup. */
function nss_pp_gbp_shortcode() {
    return apply_filters( 'nss_gbp_reviews_shortcode', '[trustindex no-registration=google]' );
}
function nss_pp_gbp_ready() {
    return shortcode_exists( 'trustindex' );
}
add_filter( 'woocommerce_product_tabs', 'nss_pp_gbp_tab', 98 );
function nss_pp_gbp_tab( $tabs ) {
    global $product;
    if ( ! nss_pp_gbp_ready() || ! $product || ! is_object( $product ) || 'service' !== nss_pp_type( $product ) ) return $tabs;
    $tabs['reviews'] = array_merge( isset( $tabs['reviews'] ) ? $tabs['reviews'] : array( 'priority' => 30 ), array(
        'title'    => 'Customer Reviews',
        'callback' => 'nss_pp_gbp_tab_content',
    ) );
    return $tabs;
}
function nss_pp_gbp_tab_content() {
    echo '<div class="nss-gbp">';
    echo '<h2 class="nss-gbp__title">What customers say about NSS on Google</h2>';
    echo '<p class="nss-gbp__sub">Reviews from our Google Business Profile, covering all repair services.</p>';
    echo do_shortcode( nss_pp_gbp_shortcode() );
    echo '</div>';
    if ( comments_open() || get_comments_number() ) comments_template();
}
