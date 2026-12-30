<?php
/* Homepage: product picks, prices, links and markup.
 * Run: php tests/home-page.php */
if ( PHP_SAPI !== 'cli' ) exit;
define( 'ABSPATH', __DIR__ );
define( 'OBJECT', 'OBJECT' );
define( 'HOUR_IN_SECONDS', 3600 );
error_reporting( E_ALL );
set_error_handler( function ( $s, $m, $f, $l ) { throw new ErrorException( $m, 0, $s, $f, $l ); } );

/* ---------- WordPress stand-ins ---------- */
class WC_Product {
    public $d;
    function __construct( $d ) { $this->d = $d + array( 'image' => $d['id'], 'stock' => true, 'sales' => 0, 'regular' => $d['price'] ); }
    function get_id() { return $this->d['id']; }
    function get_slug() { return strtolower( str_replace( ' ', '-', $this->d['name'] ) ); }
    function get_name() { return $this->d['name']; }
    function get_price() { return (string) $this->d['price']; }
    function get_regular_price() { return (string) $this->d['regular']; }
    function get_meta( $k ) { return $this->d['meta'][ $k ] ?? ''; }
    function get_attribute( $k ) { return ''; }
    function get_image_id() { return $this->d['image']; }
    function get_total_sales() { return $this->d['sales']; }
    function is_type( $t ) { return 'simple' === $t; }
    function is_purchasable() { return true; }
    function is_visible() { return true; }
    function is_in_stock() { return $this->d['stock']; }
}
class NSS_Test_Theme { function get( $k ) { return '1.0'; } }
$GLOBALS['files'] = array(); $GLOBALS['updir'] = sys_get_temp_dir() . '/nss-test-' . getmypid();
$GLOBALS['front'] = true; $GLOBALS['transients'] = array(); $GLOBALS['terms'] = array(); $GLOBALS['products'] = array();
function add_action() {} function add_filter() {} function add_shortcode() {}
function is_admin() { return false; }
function is_front_page() { return $GLOBALS['front']; }
function is_wp_error( $x ) { return false; }
function is_page() { return false; } function is_product() { return false; } function is_product_category() { return false; }
function home_url( $p = '' ) { return 'https://example.test' . $p; }
function get_permalink( $id = 0 ) { return home_url( '/product/' . $id . '/' ); }
function get_term_by( $f, $slug, $tax ) { return $GLOBALS['terms'][ $slug ] ?? false; }
function get_term( $id, $tax ) { return null; }
function get_term_link( $t ) { return home_url( '/' . $t->slug . '/' ); }
function term_is_ancestor_of() { return false; }
function wc_get_product( $id ) { return $GLOBALS['products'][ $id ] ?? false; }
function wc_get_products( $a ) { if ( ! isset( $a['category'] ) ) return array_values( $GLOBALS['products'] ); return array_values( array_filter( $GLOBALS['products'], function ( $p ) use ( $a ) { return in_array( $a['category'][0], $p->d['cats'], true ); } ) ); }
function wp_get_attachment_image( $id, $size, $icon, $attr ) { return '<img src="/img/' . $id . '.jpg" alt="' . esc_attr( $attr['alt'] ) . '">'; }
function wp_get_theme() { return new NSS_Test_Theme(); }
function get_stylesheet_directory() { return dirname( __DIR__ ); }
function get_stylesheet_directory_uri() { return home_url( '/theme' ); }
function get_transient( $k ) { return $GLOBALS['transients'][ $k ] ?? false; }
function set_transient( $k, $v, $t ) { $GLOBALS['transients'][ $k ] = $v; }
function delete_transient( $k ) { unset( $GLOBALS['transients'][ $k ] ); }
function get_attached_file( $id ) { return $GLOBALS['files'][ $id ] ?? false; }
function wp_upload_dir() { return array( 'basedir' => $GLOBALS['updir'], 'baseurl' => home_url( '/uploads' ) ); }
function wp_mkdir_p( $d ) { return is_dir( $d ) || mkdir( $d, 0777, true ); }
function wp_strip_all_tags( $t ) { return strip_tags( $t ); }
function wp_kses( $t, $a ) { return $t; }
function wp_json_encode( $v, $f = 0 ) { return json_encode( $v, $f | JSON_THROW_ON_ERROR ); }
function esc_url( $t ) { return htmlspecialchars( $t, ENT_QUOTES, 'UTF-8', false ); }
function esc_html( $t ) { return htmlspecialchars( $t, ENT_QUOTES, 'UTF-8', false ); }
function esc_attr( $t ) { return esc_html( $t ); }
function has_term( $slugs, $tax, $id ) { return (bool) array_intersect( (array) $slugs, $GLOBALS['products'][ $id ]->d['cats'] ); }
function get_the_terms( $id, $tax ) { return array(); }
function wp_get_attachment_image_url( $id, $size ) { return "/img/$id.jpg"; }
function add_query_arg( $k, $v, $u ) { return $u . '?' . $k . '=' . $v; }

foreach ( array( 'helpers', 'schema', 'product-page', 'repair-cost', 'category-pages', 'category-copy', 'repair-types', 'service-centres', 'listing-text', 'product-data', 'merchant-feed', 'home-seo', 'white-photos', 'home-page', 'part-search', 'product-specs', 'model-check' ) as $f ) require dirname( __DIR__ ) . "/inc/$f.php";

$fail = 0;
function t( $ok, $label ) { global $fail; if ( ! $ok ) $fail++; echo ( $ok ? 'PASS: ' : 'FAIL: ' ) . $label . "\n"; }

/* ---------- catalogue ---------- */
function add_product( $id, $name, $price, $cats, $more = array() ) {
    $GLOBALS['products'][ $id ] = new WC_Product( array( 'id' => $id, 'name' => $name, 'price' => $price, 'cats' => $cats ) + $more );
    foreach ( $cats as $c ) if ( ! isset( $GLOBALS['terms'][ $c ] ) ) $GLOBALS['terms'][ $c ] = (object) array( 'term_id' => 1000 + count( $GLOBALS['terms'] ), 'slug' => $c, 'name' => $c, 'parent' => 0, 'taxonomy' => 'product_cat' );
}
add_product( 9932, 'HP Battery', 2250, array( 'laptop-batteries', 'laptop-parts' ), array( 'regular' => 4800 ) );
add_product( 2, 'Dell Battery', 2200, array( 'laptop-batteries', 'laptop-parts' ), array( 'sales' => 9 ) );
add_product( 3, 'HP Battery sold out', 900, array( 'laptop-batteries' ), array( 'stock' => false ) );
add_product( 4, 'HyperX Gaming Keyboard', 3590, array( 'laptop-keyboards' ) );
add_product( 5, 'Lenovo Keyboard', 1850, array( 'laptop-keyboards' ), array( 'meta' => array( '_nss_fits' => 'Lenovo ThinkPad E430' ) ) );
add_product( 8451, 'HP Pavilion Keyboard', 850, array( 'laptop-keyboards' ) );
add_product( 6, 'Refurbished Dell Latitude', 18500, array( 'refurbished-laptops' ) );
add_product( 7, 'Refurbished Dell Precision', 32500, array( 'refurbished-laptops' ) );
add_product( 8, 'HP 450 Refurbished', 12000, array( 'refurbished-laptops' ) );
add_product( 9, 'New Macbook Air Seal Pack', 58500, array( 'refurbished-laptops' ) );
add_product( 10, 'MacBook Air A1466 Screen', 14999, array( 'macbook-spare-parts' ) );
add_product( 11, 'Apple A1417 Battery for MacBook Pro', 3800, array( 'macbook-spare-parts' ) );
add_product( 12, 'HP Laptop Screen Cost', 2250, array( 'laptop-screen' ) );

/* ---------- routing ---------- */
t( nss_home_is_new() && str_ends_with( nss_home_template( 'old.php' ), '/templates/home.php' ), 'Homepage uses the new template' );
$_GET['nss_classic'] = '1';
t( 'old.php' === nss_home_template( 'old.php' ), 'nss_classic=1 keeps the old homepage' );
unset( $_GET['nss_classic'] );
$GLOBALS['front'] = false;
t( 'old.php' === nss_home_template( 'old.php' ), 'Other pages are untouched' );
$GLOBALS['front'] = true;

/* ---------- picks ---------- */
$ids = nss_home_part_ids();
t( array( 2, 5, 9932 ) === $ids, 'Best seller first, categories in turn, no sold-out, held or non-laptop items' );
t( array( 6, 8, 7 ) === nss_home_refurb_ids(), 'Refurbished laptops vary by brand and leave out new laptops' );
t( array( 'A1466' ) === nss_home_macbook_models(), 'MacBook list has model numbers, not battery codes' );
nss_home_data();
t( 1 === count( $GLOBALS['transients'] ), 'Homepage data is cached' );
nss_home_flush();
t( ! $GLOBALS['transients'], 'Cache is dropped when a product changes' );

/* ---------- markup ---------- */
ob_start(); nss_home_render(); $html = ob_get_clean();
t( 1 === substr_count( $html, '<h1' ), 'One H1' );
$d = new DOMDocument(); libxml_use_internal_errors( true ); $d->loadHTML( '<?xml encoding="utf-8"?>' . $html );
$x = new DOMXPath( $d );
$bad = array(); $prev = 0;
foreach ( $x->query( '//h1|//h2|//h3|//h4' ) as $h ) { $n = (int) substr( $h->nodeName, 1 ); if ( $n > $prev + 1 ) $bad[] = $h->textContent; $prev = $n; }
t( ! $bad, 'Heading levels do not skip' );
$text = $x->query( '//div[@class="nss-home"]' )->item( 0 )->textContent;
t( ! preg_match( '/genuine|100%|lorem/i', $text ), 'No "genuine" claim' );
t( 0 === $x->query( '//a[not(@href) or @href="" or @href="#"]' )->length, 'Every link has a target' );
t( 0 === $x->query( '//img[not(@alt)]' )->length, 'Every image has an alt' );
foreach ( nss_home_faqs() as $q ) if ( false === strpos( $html, esc_html( $q['q'] ) ) ) t( false, 'FAQ on the page: ' . $q['q'] );
t( count( nss_sc_centres() ) === $x->query( '//ul[@class="nss-clist"]/li' )->length, 'All service centres are listed' );
t( false !== strpos( $html, 'data-product_id="9932"' ) && false !== strpos( $html, '&#8377;4,800' ), 'Cards have add to cart and the old price' );
t( '<p>x</p>' === nss_home_seo_buffer( '<p>x</p>' ), 'Old homepage corrections do not run on the new layout' );

/* ---------- photos on white ---------- */
/* A black ring on grey: grey must go outside and inside the ring. */
function test_photo( $ground, $noise = false ) {
    $im = imagecreatetruecolor( 300, 300 );
    imagefill( $im, 0, 0, $ground );
    imagefilledrectangle( $im, 60, 100, 239, 199, 0x101010 );
    imagefilledrectangle( $im, 120, 130, 179, 169, $ground );
    if ( $noise ) for ( $i = 0; $i < 300; $i++ ) imageline( $im, $i, 0, $i, 299, $i * 0x000101 );
    return $im;
}
$o = nss_white_convert( test_photo( 0xBEBDC0 ) );
$m = intdiv( imagesx( $o ), 2 );
t( 0xFFFFFF === imagecolorat( $o, 2, 2 ) && 0xFFFFFF === imagecolorat( $o, $m, $m ) && 0x101010 === imagecolorat( $o, $m - 70, $m ), 'Grey turns white around and inside the product, the product keeps its colour' );
t( imagesx( $o ) === imagesy( $o ) && abs( imagesx( $o ) - 204 ) < 3, 'Product is centred in a square' );
t( null === nss_white_convert( test_photo( 0x2040A0 ) ) && null === nss_white_convert( test_photo( 0xBEBDC0, true ) ), 'Photos without a flat grey or white background are left alone' );
$src = tempnam( sys_get_temp_dir(), 'nss' );
imagepng( test_photo( 0xA7A6A7 ), $src );
$GLOBALS['files'][9932] = $src;
nss_home_flush();
ob_start(); nss_home_render(); $html = ob_get_clean();
t( preg_match( '~<img src="https://example.test/uploads/nss-white/9932-[^"]+" width="\d+"~', $html ) && false !== strpos( $html, '/img/5.jpg' ), 'Homepage uses the white copy, or the original when there is none' );
unlink( $src ); array_map( 'unlink', glob( $GLOBALS['updir'] . '/nss-white/*' ) ); rmdir( $GLOBALS['updir'] . '/nss-white' ); rmdir( $GLOBALS['updir'] );

/* ---------- part finder and search results ---------- */
/* Matches every word in the name, like the shop search. */
class WP_Query {
    public $posts = array(); public $found_posts = 0; public $v;
    function __construct( $v = array() ) {
        $this->v = $v;
        foreach ( $GLOBALS['products'] as $p ) {
            $ok = true;
            foreach ( explode( ' ', $v['s'] ?? '' ) as $w ) if ( false === stripos( $p->get_name(), $w ) ) $ok = false;
            if ( $ok && isset( $v['tax_query'] ) && ! array_intersect( end( $v['tax_query'] )['terms'], $p->d['cats'] ) ) $ok = false;
            if ( $ok ) $this->posts[] = isset( $v['fields'] ) ? $p->get_id() : (object) array( 'ID' => $p->get_id() );
        }
        $this->found_posts = count( $this->posts );
    }
    function get( $k ) { return $this->v[ $k ] ?? ''; }
    function set( $k, $x ) { $this->v[ $k ] = $x; }
    function is_main_query() { return true; }
    function is_search() { return true; }
}
function wp_list_pluck( $l, $k ) { return array_column( $l, $k ); }
function get_search_query( $e = true ) { return $GLOBALS['wp_query']->v['s']; }
function run_search( $q, $part = '' ) {
    $_GET = array( 'nss_part' => $part );
    $v = new WP_Query( array( 's' => $q, 'post_type' => 'product' ) );
    nss_search_query( $v );
    $GLOBALS['wp_query'] = new WP_Query( array_filter( $v->v ) );
    ob_start(); nss_search_render(); $h = ob_get_clean();
    $_GET = array();
    return $h;
}
t( 1 === preg_match( '/<select id="nss-finder-part" name="nss_part">/', $html ) && false !== strpos( $html, 'data-one="a battery"' ), 'The finder sends the chosen part' );
$h = run_search( 'HP' );
t( false !== strpos( $h, 'Results for “HP”' ) && strpos( $h, '/product/9932/' ) < strpos( $h, 'Repair prices' ) && strpos( $h, 'Repair prices' ) < strpos( $h, '/product/12/' ), 'Parts come before repair listings' );
$h = run_search( 'HP', 'laptop-batteries' );
t( false !== strpos( $h, 'Batteries for “HP”' ) && false !== strpos( $h, '/product/9932/' ) && false === strpos( $h, '/product/12/' ) && false === strpos( $h, '/product/8/' ), 'A chosen part limits the results' );
t( false === strpos( $h, 'add-to-cart=3"' ) && false !== strpos( $h, '/product/3/' ), 'A sold-out product has no add to cart' );
t( false !== strpos( $h, rawurlencode( 'I need a battery for HP.' ) ), 'WhatsApp message names the part and the model' );
$h = run_search( 'zzxx999', 'laptop-batteries' );
t( false !== strpos( $h, 'No batteries listed for “zzxx999”' ) && false !== strpos( $h, 'wa.me' ) && false !== strpos( $h, '/laptop-batteries/' ), 'No match offers WhatsApp and the category' );
$h = run_search( 'A1466-du3047tx' );
t( false !== strpos( $h, 'these are for A1466' ) && false !== strpos( $h, '/product/10/' ), 'A full model code falls back to the model' );
$h = run_search( 'ThinkPad E430' );
t( false !== strpos( $h, 'Parts for ThinkPad E430' ) && false !== strpos( $h, 'Listed for Lenovo ThinkPad E430.' ) && false !== strpos( $h, '/product/5/' ), 'A part listed for the model is found, although its name does not have it' );
$h = run_search( 'ThinkPad E430', 'laptop-batteries' );
t( false === strpos( $h, '/product/5/' ) && false !== strpos( $h, 'No batteries listed' ), 'A chosen part also limits the parts listed for a model' );
t( '' === nss_search_shorter( 'Dell Latitude 7490' ) && 'HP Pavilion 15' === nss_search_shorter( 'HP Pavilion 15-p001tx' ), 'Only the variant code is dropped' );
t( false === strpos( run_search( '"><script>x' ), '"><script>x' ), 'Search text is escaped' );
$_GET = array( 'nss_part' => 'laptop-screens' ); $one = nss_search_redirect( true ); $_GET = array( 'nss_part' => '' );
t( false === $one && true === nss_search_redirect( true ), 'A part number still opens its product' );
$_GET = array();
$flat = test_photo( 0xA7A6A7 );
imagefilledrectangle( $flat, 60, 100, 239, 199, 0xB0AFB0 );
imagefilledrectangle( $flat, 120, 130, 179, 169, 0x101010 );
t( null === nss_white_convert( $flat ), 'A product the colour of its background is left alone' );

/* An empty shop must not break the page. */
$GLOBALS['products'] = array(); $GLOBALS['terms'] = array(); nss_home_flush();
ob_start(); nss_home_render(); $empty = ob_get_clean();
t( false !== strpos( $empty, '<h1' ) && false === strpos( $empty, 'nss-board' ), 'Page renders without products' );

echo $fail ? "\n$fail failed\n" : "\nAll passed\n";
exit( $fail ? 1 : 0 );
