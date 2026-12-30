<?php
/* Model check: which products are listed for a typed model.
 * Run: php tests/model-check.php */
if ( PHP_SAPI !== 'cli' ) exit;
define( 'ABSPATH', __DIR__ );
define( 'HOUR_IN_SECONDS', 3600 );
error_reporting( E_ALL );
set_error_handler( function ( $s, $m, $f, $l ) { throw new ErrorException( $m, 0, $s, $f, $l ); } );

class WC_Product {
    public $d;
    function __construct( $d ) { $this->d = $d; }
    function get_id() { return $this->d['id']; }
    function get_name() { return $this->d['name']; }
    function get_slug() { return strtolower( str_replace( ' ', '-', $this->d['name'] ) ); }
    function get_price() { return (string) $this->d['price']; }
    function get_image_id() { return 1; }
    function get_meta( $k ) { return $this->d['meta'][ $k ] ?? ''; }
    function is_in_stock() { return true; }
}
class NSS_Test_Theme { function get( $k ) { return '1.0'; } }
class NSS_Test_Response { public $data; public $h = array(); function __construct( $d ) { $this->data = $d; } function header( $k, $v ) { $this->h[ $k ] = $v; } }
$GLOBALS['products'] = array(); $GLOBALS['cats'] = array(); $GLOBALS['transients'] = array();
function add_action() {} function add_filter() {} function add_shortcode() {}
function is_admin() { return false; } function is_wp_error() { return false; }
function home_url( $p = '' ) { return 'https://example.test' . $p; }
function get_permalink( $id = 0 ) { return home_url( "/product/$id/" ); }
function has_term( $slugs, $tax, $id ) { return (bool) array_intersect( (array) $slugs, $GLOBALS['cats'][ $id ] ?? array() ); }
function get_the_terms( $id, $tax ) { return array_map( function ( $s ) { return (object) array( 'slug' => $s ); }, $GLOBALS['cats'][ $id ] ?? array() ); }
function wc_get_products( $a ) { return array_values( $GLOBALS['products'] ); }
function wp_get_attachment_image_url( $id, $size ) { return "/img/$id.jpg"; }
function wp_get_theme() { return new NSS_Test_Theme(); }
function get_attached_file() { return false; } function wp_upload_dir() { return array(); }
function get_transient( $k ) { return $GLOBALS['transients'][ $k ] ?? false; }
function set_transient( $k, $v, $t ) { $GLOBALS['transients'][ $k ] = $v; }
function delete_transient( $k ) { unset( $GLOBALS['transients'][ $k ] ); }
function wp_strip_all_tags( $t ) { return strip_tags( $t ); }
function rest_ensure_response( $d ) { return new NSS_Test_Response( $d ); }
function esc_html( $t ) { return htmlspecialchars( $t, ENT_QUOTES, 'UTF-8', false ); }
function esc_attr( $t ) { return esc_html( $t ); } function esc_url( $t ) { return esc_html( $t ); }

foreach ( array( 'schema', 'product-page', 'listing-text', 'product-data', 'product-specs', 'white-photos', 'merchant-feed', 'part-search', 'model-check' ) as $f ) require dirname( __DIR__ ) . "/inc/$f.php";

$fail = 0;
function t( $ok, $label ) { global $fail; if ( ! $ok ) $fail++; echo ( $ok ? 'PASS: ' : 'FAIL: ' ) . $label . "\n"; }
function add_product( $id, $name, $cats = array(), $meta = array() ) {
    $GLOBALS['products'][ $id ] = new WC_Product( array( 'id' => $id, 'name' => $name, 'price' => 1000, 'meta' => $meta ) );
    $GLOBALS['cats'][ $id ]     = $cats;
}

/* The real catalogue: every product with a models line, under its feed title. */
$titles = nss_pd_feed_titles();
foreach ( nss_mc_models() as $id => $x ) add_product( $id, $titles[ $id ] ?? "Product $id" );
add_product( 9941, 'HP 65W 4.5mm Laptop Adapter', array( 'laptop-chargers-adapters' ) );
add_product( 9743, 'Laptop LCD FHD Screen For Lenovo Ideapad 100S 80R900FYUS, Matte', array( 'laptop-screens' ) );
add_product( 9598, 'MacBook Pro A1990 15-inch Screen', array( 'macbook-display' ), array( '_nss_fits' => 'MacBook Pro A1990' ) );
add_product( 10104, 'HP EliteBook 840 G3 Refurbished' );
add_product( 11318, 'HP Laptop Screen Cost' );
add_product( 11306, 'HP Laptop Battery Cost' );
add_product( 20001, 'New battery', array( 'laptop-batteries' ), array( '_nss_fits' => "Dell Vostro 3400, HP 14-dk*" ) );

/* Every line can be read, and matches the model it names. */
foreach ( nss_mc_models() as $id => $line ) {
    foreach ( explode( ',', $line ) as $m ) {
        $e = nss_mc_parse( $m );
        if ( ! $e ) { t( false, "Model line $id: $m" ); continue; }
        $q = $e['part'] ? $e['name'] : str_replace( ' series', '', $e['name'] ) . ( $e['years'] ? ' ' . $e['years'][0] : '' );
        if ( ! nss_mc_match( $e, $q ) ) t( false, "$id does not match its own model: $q" );
    }
}

/* typed => id => expected status */
function status( $q, $id ) { return nss_mc_check( nss_mc_index()[ $id ], $q )['status']; }
$cases = array(
    array( 'HP 15s-du0094tu', 9735, 'listed' ), array( 'hp 15s du0094tu', 9735, 'listed' ), array( '15S-DU0094TU', 9735, 'listed' ),
    array( 'HP 15s', 9735, 'check' ), array( 'HP 15s-du3047tx', 9735, 'check' ), array( 'HP 15s-eq2143au', 9735, '' ), array( 'Dell 15s', 9735, '' ),
    array( 'HP 15-da1041tu', 8489, 'listed' ), array( 'HP 15-da', 8489, 'listed' ), array( 'HP 15-dy2000', 8489, '' ), array( 'HP 15', 8489, '' ),
    array( 'HP Pavilion 15-da0326tu', 8489, 'listed' ),
    array( 'MacBook Air A1466 2015', 9595, 'listed' ), array( 'A1466', 9595, 'check' ), array( 'A1466 2012', 9595, '' ), array( 'A1465', 9595, '' ),
    array( 'A1278', 9588, 'listed' ), array( 'macbook pro', 9588, '' ), array( 'A1465 2013', 9553, 'listed' ), array( 'A1465 2013', 9556, '' ),
    array( 'A1398 2015', 9591, 'listed' ), array( 'A1398 2015', 9559, '' ), array( 'A1417', 9559, 'listed' ),
    array( 'Dell Inspiron 15 3511', 11873, 'listed' ), array( 'Inspiron 3511', 11873, 'listed' ), array( 'Dell 3511', 11873, 'check' ), array( 'Dell Vostro 3511', 11873, '' ), array( 'Dell Latitude 3520', 11873, '' ), array( 'Inspiron 5511', 11873, '' ),
    array( 'Dell Vostro 3500', 9726, '' ), array( 'Dell G3 3500', 9726, 'check' ), array( 'Dell G3 3590', 9726, '' ),
    array( 'Alienware 15 R4', 9720, 'check' ), array( 'Alienware 15 R2', 9720, '' ), array( 'Alienware 15 R2', 9904, 'listed' ), array( 'Alienware 15 R2', 10185, '' ), array( '15 R2', 10185, 'check' ),
    array( 'HP 430', 9891, 'listed' ), array( 'HP ProBook 430 G3', 9891, '' ), array( 'HP 430 G3', 9891, '' ), array( '430', 9891, 'check' ), array( 'Lenovo 430', 9891, '' ),
    array( 'ThinkPad E430', 9908, 'listed' ), array( 'ThinkPad E430c', 9908, 'listed' ), array( 'ThinkPad Edge E430', 9908, 'listed' ), array( 'ThinkPad E431', 9908, '' ),
    array( 'IdeaPad 110-15ISK', 9746, 'check' ), array( 'IdeaPad 110S', 9746, '' ), array( 'IdeaPad 1100', 9746, '' ),
    array( 'Acer Nitro AN16-41-R4XX', 8478, 'listed' ), array( 'Acer Nitro 5 AN515', 8478, '' ), array( 'AP21D8M', 8478, 'listed' ),
    array( 'SR03XL', 9932, 'listed' ), array( 'SR04XL', 9932, '' ), array( 'LA-B972P', 10185, 'check' ),
    array( 'Surface Laptop 5', 9777, 'check' ), array( 'Surface Laptop 4', 9777, '' ), array( 'Surface Book 2', 9764, 'check' ), array( 'Surface Book 2', 9774, '' ),
    array( 'Asus G531GT-AL017T', 8456, 'listed' ), array( 'ROG Zephyrus Duo 16', 9761, 'check' ), array( 'UX433FA', 9752, 'listed' ), array( 'UX433FN', 9752, '' ),
    array( 'HP Pavilion x360 13-u131TU', 9675, 'check' ),
    array( 'A1990', 9598, '' ), array( 'Vostro 3400', 20001, 'listed' ), array( 'HP 14-dk1003au', 20001, 'listed' ),
    array( 'HP 65W', 9941, '' ), array( '', 9735, '' ), array( '*?[2015]#', 9735, '' ),
);
foreach ( $cases as $c ) if ( $c[2] !== status( $c[0], $c[1] ) ) t( false, "\"{$c[0]}\" on $c[1]: expected \"{$c[2]}\", got \"" . status( $c[0], $c[1] ) . '"' );
t( ! $fail, count( $cases ) . ' typed models give the right answer' );
t( false !== strpos( nss_mc_check( nss_mc_index()[9726], 'Dell G3 3500' )['text'], '30 or 40 pin' ), 'A connector to check is named' );
t( false !== strpos( nss_mc_check( nss_mc_index()[10182], 'Inspiron 3530' )['text'], 'i3-N305' ), 'A motherboard names its processor' );
foreach ( nss_mc_index() as $row ) if ( preg_match( '/genuine|guarantee|fits perfectly/i', nss_mc_check( $row, $row['models'] )['text'] ) ) t( false, 'Claim in the text of ' . $row['id'] );

/* ---------- search ---------- */
$s = nss_mc_suggest( 'HP 15s-du0094tu screen' );
t( 'laptop-screens' === $s['part'] && 'HP 15s-du0094tu' === $s['model'] && array( 9735, 12214 ) === array_keys( $s['fits'] ), 'The part and model are read from one search' );
t( array( 11318 ) === array_keys( nss_mc_suggest( 'HP 250 G8 screen' )['repairs'] ), 'A model we have no part for offers the repair price' );
t( array( 9941 ) === array_keys( nss_mc_suggest( 'HP 15s charger' )['other'] ), 'Chargers of the brand are offered for a model' );
t( ! nss_mc_suggest( 'HP 250 G8 keyboard' )['other'], 'A keyboard for other models is not offered' );
t( isset( nss_mc_suggest( 'SR03XL' )['fits'][9932] ) && isset( nss_mc_suggest( '100S' )['other'][9743] ), 'Part numbers and names are found' );
t( ! isset( nss_mc_suggest( 'elitebook 840' )['fits'][10104] ) && isset( nss_mc_suggest( 'elitebook 840' )['other'][10104] ), 'Refurbished laptops are found by name' );
t( 'laptop-batteries' === nss_mc_index()[8478]['part'] && 'laptop-chargers-adapters' === nss_mc_index()[9941]['part'], 'The kind of part does not depend on the category alone' );
$a = nss_mc_rest_parts( array( 'q' => '<b>A1398</b> 2015', 'part' => 'nope', 'id' => 9559 ) );
t( 'A1398 2015' === $a->data['q'] && '' === $a->data['check']['status'] && ! $a->data['instead'], 'Endpoint: a battery for another year is not confirmed' );
$a = nss_mc_rest_parts( array( 'q' => 'HP 15s-du0094tu', 'part' => '', 'id' => 9726 ) );
t( 9735 === $a->data['instead'][0]['id'] && '₹1,000' === $a->data['instead'][0]['price'], 'Endpoint: names the part that is listed for the model' );
$a = nss_mc_rest_parts( array( 'q' => str_repeat( 'é', 200 ), 'part' => '', 'id' => 0 ) );
t( false !== json_encode( $a->data ) && ! $a->data['fits'], 'Endpoint: long and unusual text is safe' );
nss_mc_flush();
t( ! $GLOBALS['transients'], 'Product list is cleared when a product changes' );

echo $fail ? "\n$fail failed\n" : "\nAll passed\n";
exit( $fail ? 1 : 0 );
