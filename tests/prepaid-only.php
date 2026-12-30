<?php
/* Prepaid-only checks: no Cash on Delivery at checkout and no page offering it. Run: php tests/prepaid-only.php */
define( 'ABSPATH', 1 );
$GLOBALS['hooks'] = array();
function add_filter( $h, $f ) { $GLOBALS['hooks'][ $h ][] = $f; }
function add_action( $h, $f ) { $GLOBALS['hooks'][ $h ][] = $f; }
function esc_url( $u ) { return $u; } function esc_attr( $s ) { return $s; } function esc_html( $s ) { return $s; }
function nss_pp_facts() { return array( 'phone_display' => '+91 97113 08884' ); }
function nss_pp_wa( $t ) { return 'https://wa.me/919711308884?text=' . rawurlencode( $t ); }
$root = dirname( __DIR__ );
require $root . '/inc/cart-checkout.php';
$fail = 0;
function t( $ok, $label ) { global $fail; echo ( $ok ? 'PASS' : 'FAIL' ) . ": $label\n"; if ( ! $ok ) $fail++; }

t( array( 'nss_cc_prepaid_only' ) === $GLOBALS['hooks']['woocommerce_available_payment_gateways'], 'Payment filter is hooked' );
t( array( 'razorpay' => 1 ) === nss_cc_prepaid_only( array( 'cod' => 1, 'razorpay' => 1 ) ), 'COD removed, Razorpay kept' );
t( array() === nss_cc_prepaid_only( array( 'cod' => 1 ) ), 'COD never comes back as the only option' );
ob_start(); nss_cc_check_first(); $note = ob_get_clean();
t( false !== strpos( $note, 'support team first' ) && false !== strpos( $note, 'tel:+919711308884' ) && false !== strpos( $note, 'wa.me/919711308884' ), 'Checkout asks buyers to check the part with support first' );

$offers = array();
foreach ( glob( $root . '/inc/*.php' ) as $file ) {
    foreach ( file( $file ) as $i => $line ) {
        if ( preg_match( '/cash on delivery (is )?available|choose cash on delivery|<strong>cash on delivery|, cash on delivery|and cash on delivery|with cash on delivery|pay when it arrives|, COD\b/i', $line ) ) $offers[] = basename( $file ) . ':' . ( $i + 1 );
    }
}
t( ! $offers, 'No theme text offers Cash on Delivery ' . implode( ' ', $offers ) );
exit( $fail ? 1 : 0 );
