<?php
/**
 * Cart + checkout conversion improvements.
 *
 * Works on WooCommerce's classic [woocommerce_cart] / [woocommerce_checkout]
 * pages through hooks and filters only: no template overrides, no change
 * to shipping or tax settings. Cash on Delivery is switched off here.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function nss_cc_is_cart() {
    return function_exists( 'is_cart' ) && is_cart();
}
function nss_cc_is_checkout() {
    return function_exists( 'is_checkout' ) && is_checkout() && ! ( function_exists( 'is_order_received_page' ) && is_order_received_page() );
}

/* Body class for focused checkout styling. */
add_filter( 'body_class', 'nss_cc_body_class' );
function nss_cc_body_class( $classes ) {
    if ( nss_cc_is_checkout() ) $classes[] = 'nss-focus-checkout';
    return $classes;
}

/* =====================================================
   SHARED PIECES
   ===================================================== */
function nss_cc_steps( $current ) {
    $steps = array( 1 => 'Cart', 2 => 'Delivery & payment', 3 => 'Order placed' );
    echo '<ol class="nss-steps-bar" aria-label="Checkout progress">';
    foreach ( $steps as $n => $label ) {
        $cls = $n < $current ? 'is-done' : ( $n === $current ? 'is-current' : '' );
        $inner = '<span class="nss-steps-bar__n">' . ( $n < $current ? '&#10003;' : (int) $n ) . '</span>' . esc_html( $label );
        if ( 1 === $n && $current > 1 && function_exists( 'wc_get_cart_url' ) ) {
            $inner = '<a href="' . esc_url( wc_get_cart_url() ) . '">' . $inner . '</a>';
        }
        echo '<li class="' . esc_attr( $cls ) . '"' . ( $n === $current ? ' aria-current="step"' : '' ) . '>' . $inner . '</li>';
    }
    echo '</ol>';
}

function nss_cc_trust( $context ) {
    $f  = nss_pp_facts();
    $wa = nss_pp_wa( 'Hi NSS, I have a question before placing my order. ' );
    ?>
    <div class="nss-cc-trust nss-cc-trust--<?php echo esc_attr( $context ); ?>">
        <ul>
            <li><?php echo nss_pp_icon( 'shield' ); ?> Secure payment: UPI, cards, netbanking</li>
            <li><?php echo nss_pp_icon( 'card' ); ?> Prepaid orders only, no Cash on Delivery</li>
            <li><?php echo nss_pp_icon( 'truck' ); ?> Free delivery across India</li>
            <li><?php echo nss_pp_icon( 'return' ); ?> 7-day replacement for faulty parts</li>
        </ul>
        <a class="nss-cc-help" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 16 ); ?> <?php echo 'checkout' === $context ? 'Questions? WhatsApp us or call' : 'Not sure it fits? Check with support before you order: WhatsApp or call'; ?> <?php echo esc_html( $f['phone_display'] ); ?></a>
    </div>
    <?php
}

/* "Delivery: Free" row in cart totals and checkout review, when WooCommerce shows no shipping row. */
function nss_cc_free_row() {
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) return;
    if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) return;
    echo '<tr class="nss-cc-free"><th>Delivery</th><td data-title="Delivery"><strong>Free</strong></td></tr>';
}
add_action( 'woocommerce_cart_totals_before_order_total', 'nss_cc_free_row' );
add_action( 'woocommerce_review_order_before_order_total', 'nss_cc_free_row' );

/* =====================================================
   PREPAID ORDERS ONLY
   ===================================================== */
/* Removes Cash on Delivery everywhere orders can be paid, even if it is still
 * enabled in WooCommerce > Settings > Payments. */
add_filter( 'woocommerce_available_payment_gateways', 'nss_cc_prepaid_only', 100 );
function nss_cc_prepaid_only( $gateways ) {
    if ( is_array( $gateways ) ) unset( $gateways['cod'] );
    return $gateways;
}

/* Shown if online payment is ever unavailable, so buyers can still reach us. */
add_filter( 'woocommerce_no_available_payment_methods_message', 'nss_cc_no_payment_message' );
function nss_cc_no_payment_message() {
    $f = nss_pp_facts();
    return 'Online payment is not available right now. Please WhatsApp or call us on ' . $f['phone_display'] . ' and we will help you place your order.';
}

/* Above the payment options: check the part with support, then pay. */
add_action( 'woocommerce_review_order_before_payment', 'nss_cc_check_first' );
function nss_cc_check_first() {
    $f = nss_pp_facts();
    ?>
    <p class="nss-cc-check"><strong>Not sure the part fits?</strong> Talk to our support team first, then place your order. <a href="<?php echo esc_url( nss_pp_wa( 'Hi NSS, please check this part fits my laptop before I order. My laptop model is: ' ) ); ?>" target="_blank" rel="noopener">WhatsApp</a> or call <a href="<?php echo esc_attr( 'tel:' . preg_replace( '/[^0-9+]/', '', $f['phone_display'] ) ); ?>"><?php echo esc_html( $f['phone_display'] ); ?></a>.</p>
    <?php
}

/* =====================================================
   CART
   ===================================================== */
add_action( 'woocommerce_before_cart', 'nss_cc_cart_steps', 1 );
function nss_cc_cart_steps() {
    nss_cc_steps( 1 );
}

add_action( 'woocommerce_proceed_to_checkout', 'nss_cc_cart_trust', 30 );
function nss_cc_cart_trust() {
    nss_cc_trust( 'cart' );
}

/* Button wording */
add_filter( 'gettext_woocommerce', 'nss_cc_strings', 20, 3 );
function nss_cc_strings( $translation, $text, $domain ) {
    if ( 'Proceed to checkout' === $text ) return 'Checkout securely';
    if ( 'Cart totals' === $text ) return 'Order summary';
    return $translation;
}

/* Empty cart: give people somewhere to go. */
add_action( 'woocommerce_cart_is_empty', 'nss_cc_empty_cart', 20 );
function nss_cc_empty_cart() {
    $links = array();
    foreach ( array( 'laptop-parts' => 'Laptop parts', 'refurbished-laptops' => 'Refurbished laptops' ) as $slug => $label ) {
        $t = get_term_by( 'slug', $slug, 'product_cat' );
        if ( $t && ! is_wp_error( $t ) ) $links[] = '<a class="nss-btn nss-btn--line" href="' . esc_url( get_term_link( $t ) ) . '">' . esc_html( $label ) . '</a>';
    }
    $hub = function_exists( 'nss_rc_hub_slug' ) ? nss_rc_hub_slug() : 'laptop-repair-cost';
    $links[] = '<a class="nss-btn nss-btn--line" href="' . esc_url( home_url( '/' . $hub . '/' ) ) . '">Repair cost by brand</a>';
    ?>
    <div class="nss-cc-empty">
        <p>Looking for a part? Send your laptop model number and we'll find it for you.</p>
        <div class="nss-cc-empty__links">
            <?php echo implode( '', $links ); ?>
            <a class="nss-btn nss-btn--wa" href="<?php echo esc_url( nss_pp_wa( 'Hi NSS, I am looking for a laptop part. My laptop model is: ' ) ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Ask on WhatsApp</a>
        </div>
    </div>
    <?php
}

/* Mobile: sticky total + checkout bar on the cart. Total is refreshed after AJAX cart updates. */
add_action( 'wp_footer', 'nss_cc_cart_footer', 30 );
function nss_cc_cart_footer() {
    if ( ! nss_cc_is_cart() || ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) return;
    ?>
    <div class="nss-cc-bar" id="nssCartBar">
        <div><span>Total</span><strong data-nss-cart-total><?php echo wp_kses_post( WC()->cart->get_total() ); ?></strong></div>
        <a class="nss-cc-bar__btn" href="<?php echo esc_url( wc_get_checkout_url() ); ?>">Checkout securely</a>
    </div>
    <script>
    (function($){
        if (!$) return;
        /* +/- buttons, and update the cart automatically when quantity changes */
        var timer;
        function addSteppers(){
            $('.woocommerce-cart-form .quantity').each(function(){
                var q = $(this);
                if (q.find('.nss-qty-btn').length || q.find('input[type=hidden]').length) return;
                q.addClass('nss-qty');
                q.prepend('<button type="button" class="nss-qty-btn" data-d="-1" aria-label="Decrease quantity">&minus;</button>');
                q.append('<button type="button" class="nss-qty-btn" data-d="1" aria-label="Increase quantity">+</button>');
            });
        }
        function autoUpdate(){
            clearTimeout(timer);
            timer = setTimeout(function(){
                var b = $('.woocommerce-cart-form [name="update_cart"]');
                b.prop('disabled', false).attr('aria-disabled', 'false').trigger('click');
            }, 600);
        }
        $(document.body).on('click', '.nss-qty-btn', function(){
            var i = $(this).siblings('input.qty');
            var v = Math.max(0, (parseInt(i.val(), 10) || 0) + parseInt($(this).data('d'), 10));
            var max = parseInt(i.attr('max'), 10);
            if (max > 0 && v > max) v = max;
            i.val(v).trigger('change');
        });
        $(document.body).on('change', '.woocommerce-cart-form input.qty', autoUpdate);
        $(document.body).on('updated_cart_totals updated_wc_div', function(){
            addSteppers();
            var t = $('.cart_totals .order-total .amount').last().text();
            if (t) $('[data-nss-cart-total]').text(t);
            if (!$('.woocommerce-cart-form').length) $('#nssCartBar').remove();
        });
        addSteppers();
    })(window.jQuery);
    </script>
    <?php
}

/* =====================================================
   CHECKOUT
   ===================================================== */
add_action( 'woocommerce_before_checkout_form', 'nss_cc_checkout_steps', 1 );
function nss_cc_checkout_steps() {
    nss_cc_steps( 2 );
}

add_action( 'woocommerce_before_thankyou', 'nss_cc_thankyou_steps', 1 );
function nss_cc_thankyou_steps() {
    nss_cc_steps( 3 );
}

/* Field order for India: name, mobile, email, then PIN code first so city + state can be filled in. */
add_filter( 'woocommerce_default_address_fields', 'nss_cc_address_fields', 20 );
function nss_cc_address_fields( $fields ) {
    if ( isset( $fields['company'] ) ) unset( $fields['company'] );
    if ( isset( $fields['last_name'] ) ) $fields['last_name']['required'] = false;
    $order = array( 'first_name' => 10, 'last_name' => 20, 'country' => 40, 'postcode' => 45, 'city' => 50, 'state' => 55, 'address_1' => 60, 'address_2' => 65 );
    foreach ( $order as $k => $p ) {
        if ( isset( $fields[ $k ] ) ) $fields[ $k ]['priority'] = $p;
    }
    if ( isset( $fields['postcode'] ) ) {
        $fields['postcode']['class'] = array( 'form-row-first', 'address-field' );
        $fields['postcode']['custom_attributes'] = array( 'inputmode' => 'numeric', 'maxlength' => '6', 'autocomplete' => 'postal-code' );
    }
    if ( isset( $fields['city'] ) ) $fields['city']['class'] = array( 'form-row-last', 'address-field' );
    if ( isset( $fields['address_1'] ) ) {
        $fields['address_1']['label'] = 'Full address';
        $fields['address_1']['placeholder'] = 'House no., building, street, area';
    }
    return $fields;
}

/* Woo's country locale script re-applies classes and order from the locale; keep ours for India. */
add_filter( 'woocommerce_get_country_locale', 'nss_cc_country_locale', 20 );
function nss_cc_country_locale( $locale ) {
    if ( ! isset( $locale['IN'] ) ) $locale['IN'] = array();
    $locale['IN']['postcode'] = array_merge( isset( $locale['IN']['postcode'] ) ? $locale['IN']['postcode'] : array(), array( 'priority' => 45, 'label' => 'PIN code' ) );
    $locale['IN']['city']     = array_merge( isset( $locale['IN']['city'] ) ? $locale['IN']['city'] : array(), array( 'priority' => 50 ) );
    $locale['IN']['state']    = array_merge( isset( $locale['IN']['state'] ) ? $locale['IN']['state'] : array(), array( 'priority' => 55 ) );
    $locale['IN']['address_1'] = array_merge( isset( $locale['IN']['address_1'] ) ? $locale['IN']['address_1'] : array(), array( 'priority' => 60 ) );
    return $locale;
}

add_filter( 'woocommerce_checkout_fields', 'nss_cc_checkout_fields', 20 );
function nss_cc_checkout_fields( $fields ) {
    if ( isset( $fields['billing']['billing_phone'] ) ) {
        $fields['billing']['billing_phone']['priority'] = 25;
        $fields['billing']['billing_phone']['label'] = 'Mobile number';
        $fields['billing']['billing_phone']['placeholder'] = '10-digit mobile number';
        $fields['billing']['billing_phone']['class'] = array( 'form-row-first' );
        $fields['billing']['billing_phone']['custom_attributes'] = array( 'inputmode' => 'tel', 'maxlength' => '14' );
    }
    if ( isset( $fields['billing']['billing_email'] ) ) {
        $fields['billing']['billing_email']['priority'] = 26;
        $fields['billing']['billing_email']['placeholder'] = 'For order updates';
        $fields['billing']['billing_email']['class'] = array( 'form-row-last' );
    }
    if ( isset( $fields['billing']['billing_company'] ) ) unset( $fields['billing']['billing_company'] );
    if ( isset( $fields['order']['order_comments'] ) ) {
        $fields['order']['order_comments']['label'] = 'Laptop model or delivery note';
        $fields['order']['order_comments']['placeholder'] = 'e.g. HP 15s-fq5007TU, or "call before delivery"';
    }
    return $fields;
}

/* Indian mobile number check: catches typos before an order is created. */
add_action( 'woocommerce_after_checkout_validation', 'nss_cc_validate_phone', 10, 2 );
function nss_cc_validate_phone( $data, $errors ) {
    if ( empty( $data['billing_phone'] ) ) return;
    if ( ! empty( $data['billing_country'] ) && 'IN' !== $data['billing_country'] ) return;
    $d = preg_replace( '/\D+/', '', (string) $data['billing_phone'] );
    if ( 12 === strlen( $d ) && 0 === strpos( $d, '91' ) ) $d = substr( $d, 2 );
    if ( 11 === strlen( $d ) && '0' === $d[0] ) $d = substr( $d, 1 );
    if ( ! preg_match( '/^[6-9]\d{9}$/', $d ) ) {
        $errors->add( 'validation', '<strong>Mobile number</strong> should be a valid 10-digit Indian mobile number.' );
    }
}

/* Product images in the order summary. */
add_filter( 'woocommerce_cart_item_name', 'nss_cc_review_thumb', 20, 3 );
function nss_cc_review_thumb( $name, $item, $key ) {
    if ( ! nss_cc_is_checkout() || empty( $item['data'] ) || ! is_object( $item['data'] ) ) return $name;
    $img = $item['data']->get_image( array( 56, 56 ), array( 'class' => 'nss-cc-thumb', 'loading' => 'lazy' ) );
    return '<span class="nss-cc-item">' . $img . '<span>' . $name . '</span></span>';
}

add_action( 'woocommerce_review_order_after_submit', 'nss_cc_checkout_trust', 20 );
function nss_cc_checkout_trust() {
    nss_cc_trust( 'checkout' );
}

/* PIN code -> city + state, using India Post's public PIN lookup. Fails silently. */
add_action( 'wp_footer', 'nss_cc_checkout_footer', 30 );
function nss_cc_checkout_footer() {
    if ( ! nss_cc_is_checkout() ) return;
    ?>
    <script>
    (function($){
        if (!$) return;
        var last = '';
        function norm(s){ return (s || '').toLowerCase().replace(/[^a-z]/g, ''); }
        $(document.body).on('input change', '#billing_postcode', function(){
            var pin = (this.value || '').replace(/\D/g, '');
            if (pin.length !== 6 || pin === last) return;
            last = pin;
            if ($('#billing_country').val() && $('#billing_country').val() !== 'IN') return;
            fetch('https://api.postalpincode.in/pincode/' + pin).then(function(r){ return r.json(); }).then(function(res){
                if (!res || !res[0] || res[0].Status !== 'Success' || !res[0].PostOffice || !res[0].PostOffice.length) return;
                var po = res[0].PostOffice[0];
                var city = $('#billing_city');
                if (city.length && !city.val()) city.val(po.District).trigger('change');
                var st = $('#billing_state'), want = norm(po.State);
                if (st.is('select')) {
                    st.find('option').each(function(){
                        if (this.value && norm(this.text) === want) { st.val(this.value).trigger('change'); return false; }
                    });
                }
            }).catch(function(){});
        });
    })(window.jQuery);
    </script>
    <?php
}
