<?php
/* Unit checks for inc/policy-pages.php. Run: php tests/policy-pages.php */
define( 'ABSPATH', 1 );
function add_filter() {} function esc_url( $u ) { return $u; } function home_url( $p = '' ) { return 'https://www.nsslaptopparts.in' . $p; }
$GLOBALS['slug'] = 'terms-conditions';
function is_page( $s = null ) { return null === $s ? true : $s === $GLOBALS['slug']; }
require dirname( __DIR__ ) . '/inc/policy-pages.php';
$fail = 0;
function t( $ok, $label ) { global $fail; echo ( $ok ? 'PASS' : 'FAIL' ) . ": $label\n"; if ( ! $ok ) $fail++; }
$terms = '<li>No order is confirmed until full payment is received.</li><li>All images are for illustrative purposes only.</li><li>We are not responsible for any damages caused during transit but will assist in filing claims with courier partners where applicable.</li>';
$out = nss_policy_content( $terms );
t( false !== strpos( $out, 'confirmed once payment is received' ) && false === strpos( $out, 'Cash on Delivery orders' ), 'Terms say orders are prepaid' );
t( false === strpos( $out, 'illustrative' ), 'No "illustrative images" line' );
t( false === strpos( $out, 'not responsible' ) && false !== strpos( $out, 'within 7 days' ), 'Transit damage covered' );
$GLOBALS['slug'] = 'shipping-policy';
$ship = nss_policy_content( 'old' );
t( false !== strpos( $ship, 'free on every order' ) && false !== strpos( $ship, 'prepaid orders only' ) && false === strpos( $ship, 'choose Cash on Delivery' ) && false !== strpos( $ship, '1&ndash;3 business days' ), 'Shipping policy states free delivery, prepaid only, dispatch time' );
t( false === strpos( nss_policy_shipping_meta( 'We are not responsible for any damages' ), 'not responsible' ), 'Shipping meta description replaced' );
$GLOBALS['slug'] = 'privacy-policy';
$priv = nss_policy_content( 'old text' );
t( 0 === strpos( $priv, 'old text' ) && false !== strpos( $priv, 'Google Analytics' ) && false !== strpos( $priv, 'hashed' ), 'Privacy policy keeps its text and discloses analytics' );
$GLOBALS['slug'] = 'shipping-return';
t( 1 === substr_count( nss_policy_content( 'old' ), '<h1' ), 'Shipping & Return has its own H1' );
exit( $fail ? 1 : 0 );
