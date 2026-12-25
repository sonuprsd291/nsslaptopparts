<?php
/* Stock app: access and input rules that need no database.
 * Run: php tests/stock-app.php */
if ( PHP_SAPI !== 'cli' ) exit;
define( 'ABSPATH', __DIR__ );
error_reporting( E_ALL );
class WC_Product {
    public $html;
    function __construct( $html ) { $this->html = $html; }
    function get_id() { return 1; }
    function get_description() { return $this->html; }
}
$GLOBALS['routes'] = array(); $GLOBALS['caps'] = array();
function add_action() {} function add_filter() {}
function current_user_can( $c ) { return in_array( $c, $GLOBALS['caps'], true ); }
function register_rest_route( $ns, $path, $args ) { foreach ( isset( $args['methods'] ) ? array( $args ) : $args as $a ) $GLOBALS['routes'][] = $a; }
require dirname( __DIR__ ) . '/inc/listing-text.php';
require dirname( __DIR__ ) . '/inc/product-data.php';
require dirname( __DIR__ ) . '/inc/stock-app.php';

$fail = 0;
function t( $ok, $label ) { global $fail; if ( ! $ok ) $fail++; echo ( $ok ? 'PASS: ' : 'FAIL: ' ) . $label . "\n"; }

nss_stock_rest();
nss_stock_orders_rest();
t( 7 === count( $routes ) && array( 'nss_stock_can' ) === array_values( array_unique( array_column( $routes, 'permission_callback' ) ) ), 'Every endpoint checks access' );
t( ! nss_stock_can(), 'Visitors have no access' );
$caps = array( 'read', 'edit_posts' );
t( ! nss_stock_can(), 'Other accounts have no access' );
$caps = array( 'nss_manage_stock' );
t( nss_stock_can(), 'Stock managers have access' );
$caps = array( 'manage_woocommerce' );
t( nss_stock_can(), 'Shop managers have access' );

t( 4200.0 === nss_stock_money( '₹ 4,200' ) && 99.5 === nss_stock_money( '99.50' ), 'Prices with commas and the rupee sign' );
t( null === nss_stock_money( 'abc' ) && null === nss_stock_money( '-5' ) && null === nss_stock_money( '1e9' ), 'Wrong prices are refused' );
t( "A & B\n\nC\nD" === nss_stock_plain_description( new WC_Product( '<p>A &amp; B</p><p>C<br />D</p>' ) ), 'Simple descriptions can be edited' );
t( null === nss_stock_plain_description( new WC_Product( '<h2>Specs</h2><ul><li>x</li></ul>' ) ) && null === nss_stock_plain_description( new WC_Product( '[table id=1]' ) ), 'Formatted descriptions are left alone' );

exit( $fail ? 1 : 0 );
