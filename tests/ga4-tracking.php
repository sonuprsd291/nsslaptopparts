<?php
/* Unit checks for inc/ga4-tracking.php. Run: php tests/ga4-tracking.php */
define( 'ABSPATH', 1 );
function add_action() {} function apply_filters( $n, $v ) { return $v; }
function is_order_received_page() { return true; } function get_query_var() { return 501; }
function absint( $n ) { return abs( (int) $n ); } function wp_unslash( $s ) { return $s; } function sanitize_text_field( $s ) { return $s; }
function wp_strip_all_tags( $s ) { return strip_tags( $s ); } function wc_get_order() { return $GLOBALS['order']; }
class Item {
    function get_quantity() { return 2; } function get_total() { return '3000'; } function get_product() { return null; }
    function get_variation_id() { return 0; } function get_product_id() { return 77; } function get_name() { return 'HP <b>Screen</b>'; }
}
class Order {
    public $status = 'processing';
    function __call( $m, $a ) { return ''; }
    function get_order_key() { return 'wc_order_abc'; } function has_status( $s ) { return in_array( $this->status, $s, true ); }
    function get_items() { return array( new Item() ); } function get_order_number() { return '501'; } function get_currency() { return 'INR'; }
    function get_total_tax() { return '540'; } function get_shipping_total() { return '0'; } function get_coupon_codes() { return array(); }
    function get_payment_method() { return 'cod'; }
    function get_billing_email() { return ' Asha@Example.com '; } function get_billing_phone() { return '098765 43210'; }
    function get_billing_first_name() { return 'Asha'; } function get_billing_last_name() { return 'Rao'; }
    function get_billing_city() { return 'Delhi'; } function get_billing_state() { return 'DL'; }
    function get_billing_postcode() { return '110059'; } function get_billing_country() { return 'IN'; }
}
require dirname( __DIR__ ) . '/inc/ga4-tracking.php';
$fail = 0;
function t( $ok, $label ) { global $fail; echo ( $ok ? 'PASS' : 'FAIL' ) . ": $label\n"; if ( ! $ok ) $fail++; }

foreach ( array( '9876543210', '+91 98765 43210', '09876543210', '919876543210', '0091 9876543210' ) as $n ) t( '+919876543210' === nss_ga4_phone( $n ), "Phone $n to E.164" );
t( '' === nss_ga4_phone( '12345' ) && '' === nss_ga4_phone( '5551234567', 'US' ), 'Invalid or ambiguous phones dropped' );

$GLOBALS['order'] = new Order();
$u = nss_ga4_order_user_data( $GLOBALS['order'] );
t( hash( 'sha256', 'asha@example.com' ) === $u['sha256_email_address'], 'Email normalised and hashed' );
t( hash( 'sha256', '+919876543210' ) === $u['sha256_phone_number'], 'Phone hashed in E.164' );
t( hash( 'sha256', 'asha' ) === $u['address']['sha256_first_name'] && '110059' === $u['address']['postal_code'], 'Address data' );
$json = json_encode( array( $u, nss_ga4_purchase( $GLOBALS['order'] ) ) );
t( ! preg_match( '/asha|rao|9876543210/i', $json ), 'No raw name, email or phone in the output' );

$p = nss_ga4_purchase( $GLOBALS['order'] );
t( 3000.0 === $p['value'] && 1500.0 === $p['items'][0]['price'] && 540.0 === $p['tax'], 'Value excludes tax and equals items total' );
t( 'HP Screen' === $p['items'][0]['item_name'] && '77' === $p['items'][0]['item_id'], 'Item name and ID (same ID as the Merchant feed)' );

$_GET['key'] = 'wrong';
t( null === nss_ga4_received_order(), 'Wrong order key sends nothing' );
$_GET['key'] = 'wc_order_abc';
t( $GLOBALS['order'] === nss_ga4_received_order(), 'Order with the right key is tracked' );
$GLOBALS['order']->status = 'failed';
t( null === nss_ga4_received_order(), 'Failed payment is not a purchase' );
exit( $fail ? 1 : 0 );
