<?php
/* Category copy, repair-by-problem pages, city pages, redirects and policy text.
 * Run: php tests/landing-pages.php   (add a folder to also save the HTML) */
if ( PHP_SAPI !== 'cli' ) exit;
define( 'ABSPATH', __DIR__ );
define( 'OBJECT', 'OBJECT' );
error_reporting( E_ALL );
set_error_handler( function ( $s, $m, $f, $l ) { throw new ErrorException( $m, 0, $s, $f, $l ); } );

/* ---------- WordPress stand-ins ---------- */
$GLOBALS['q'] = null; $GLOBALS['is_cat'] = false; $GLOBALS['terms'] = array(); $GLOBALS['products'] = array();
class WC_Product {
    public $d;
    function __construct( $d ) { $this->d = $d; }
    function get_id() { return $this->d['id']; }
    function get_name() { return $this->d['name']; }
    function get_slug() { return $this->d['slug'] ?? 'x-cost'; }
    function get_price() { return (string) $this->d['price']; }
    function get_regular_price() { return (string) $this->d['price']; }
    function get_attribute( $k ) { return ''; }
    function get_image_id() { return 0; }
    function is_type( $t ) { return 'simple' === $t; }
    function is_purchasable() { return true; }
    function is_in_stock() { return true; }
}
function add_action() {} function add_filter() {} function add_shortcode() {}
function is_page( $s = null ) { return ! $GLOBALS['is_cat'] && $GLOBALS['q'] && ( null === $s || $s === $GLOBALS['q']->post_name ); }
function is_product_category( $s = null ) { return $GLOBALS['is_cat'] && ( null === $s || $s === $GLOBALS['q']->slug ); }
function is_product() { return false; }
function is_front_page() { return false; }
function get_queried_object() { return $GLOBALS['q']; }
function is_wp_error( $x ) { return false; }
function home_url( $p = '' ) { return 'https://example.test' . $p; }
function get_permalink( $id = 0 ) { return home_url( '/product/' . $id . '/' ); }
function get_term_by( $f, $slug, $tax ) { return $GLOBALS['terms'][ $slug ] ?? false; }
function get_term( $id, $tax ) { foreach ( $GLOBALS['terms'] as $t ) if ( $t->term_id === (int) $id ) return $t; return null; }
function get_term_link( $t ) { return home_url( '/' . $t->slug . '/' ); }
function get_term_meta( $id, $k, $s ) { return $GLOBALS['meta'][ $id ][ $k ] ?? ''; }
function get_terms( $a ) { return array(); }
function get_ancestors( $id, $tax, $type ) { $o = array(); $t = get_term( $id, $tax ); while ( $t && $t->parent ) { $o[] = $t->parent; $t = get_term( $t->parent, $tax ); } return $o; }
function term_is_ancestor_of( $a, $b, $tax ) { return in_array( $a->term_id, get_ancestors( $b->term_id, $tax, 'taxonomy' ), true ); }
function wc_get_products( $a ) { return array_values( array_filter( $GLOBALS['products'], function ( $p ) use ( $a ) { return in_array( $a['category'][0], $p->d['cats'], true ); } ) ); }
function wc_placeholder_img( $s ) { return ''; }
function wp_get_attachment_image_url() { return ''; }
function wp_strip_all_tags( $t ) { return strip_tags( $t ); }
function wp_kses_post( $t ) { return $t; }
function wp_json_encode( $v, $f = 0 ) { return json_encode( $v, $f | JSON_THROW_ON_ERROR ); }
function esc_url( $t ) { return htmlspecialchars( $t, ENT_QUOTES ); }
function esc_html( $t ) { return htmlspecialchars( $t, ENT_QUOTES, 'UTF-8', false ); }
function esc_attr( $t ) { return esc_html( $t ); }
function add_query_arg( $k, $v, $u ) { return $u . '?' . $k . '=' . $v; }
function get_page_by_path( $slug, $o, $type ) { return in_array( $type . ':' . $slug, $GLOBALS['posts'], true ) ? (object) array( 'ID' => 1, 'post_status' => 'publish' ) : null; }

foreach ( array( 'helpers', 'schema', 'seo', 'product-page', 'repair-cost', 'category-pages', 'category-copy', 'repair-types', 'service-centres', 'city-pages', 'seo-fixes', 'policy-pages' ) as $f ) require dirname( __DIR__ ) . "/inc/$f.php";

$fail = 0;
function t( $ok, $label ) { global $fail; if ( ! $ok ) { $fail++; echo "FAIL: $label\n"; } else echo "PASS: $label\n"; }
function out( $cb ) { ob_start(); $cb(); return ob_get_clean(); }
function len( $s ) { return mb_strlen( $s ); }
function save( $name, $html ) { global $argv; if ( ! empty( $argv[1] ) ) file_put_contents( $argv[1] . "/$name.html", $html ); }

/* ---------- fixtures ---------- */
$id = 1;
$term = function ( $slug, $name = '', $parent = 0 ) use ( &$id ) {
    $GLOBALS['terms'][ $slug ] = (object) array( 'term_id' => $id++, 'slug' => $slug, 'name' => $name ?: ucwords( str_replace( '-', ' ', $slug ) ), 'parent' => $parent, 'taxonomy' => 'product_cat', 'description' => '' );
    return $GLOBALS['terms'][ $slug ]->term_id;
};
$lp = $term( 'laptop-parts' ); $rf = $term( 'refurbished-laptops' ); $mb = $term( 'macbook-spare-parts' );
foreach ( nss_cc_all() as $slug => $x ) $term( $slug, '', in_array( $slug, array( 'monitors', 'electronic' ), true ) ? 0 : ( null !== nss_cc_in_group( $slug, '', 0 ) ? $rf : ( 0 === strpos( $slug, 'macbook' ) ? $mb : $lp ) ) );
foreach ( array( 'laptop-chargers-adapters', 'laptop-hinges-body-parts', 'laptop-screens', 'laptop-batteries', 'laptop-keyboards', 'laptop-motherboards' ) as $s ) $term( $s, '', $lp );
foreach ( nss_rt_types() as $slug => $x ) {
    $term( $slug );
    foreach ( array( 'HP Laptop' => 850, 'Dell Laptop' => 850, 'Lenovo Laptop' => 900, 'MacBook' => 799, 'Microsoft Laptop' => 2499 ) as $b => $price )
        $GLOBALS['products'][] = new WC_Product( array( 'id' => $id++, 'name' => "$b Repair Cost", 'price' => $price, 'cats' => array( $slug ) ) );
}
$refurb = array(
    'Renewed Lenovo ThinkPad X390 - Ryzen 5, 16GB RAM, 512GB SSD' => 22500,
    '(Brand Refurbished) ASUS ZenBook Flip S OLED Core i7 11th Gen (16 GB/1 TB SSD/Windows 10 Home)' => 49999,
    'Dell Latitude 5470 i5 6th Gen Refurbished Laptop 8GB / 256GB' => 14500,
    'New Macbook Air Seal Pack 16gb 256gb M4 chip 2025 Model' => 58500,
    'Refurbished Lenovo ThinkPad T480 i5 (8/16 GB DDR4 RAM/256 GB SSD/14 FHD)' => 21500,
    'HP 450 (320 GB, i3, 3rd Generation, 4 GB) Refurbished' => 12000,
    'Apple MacBook Pro | A1278 | Core i5 4GB+500GB | Refurbished' => 17999,
);
foreach ( $refurb as $n => $p ) $GLOBALS['products'][] = new WC_Product( array( 'id' => $id++, 'name' => $n, 'price' => $p, 'cats' => array( 'refurbished-laptops' ) ) );
foreach ( nss_cc_all() as $slug => $x ) $GLOBALS['products'][] = new WC_Product( array( 'id' => $id++, 'name' => 'Dell sample part', 'price' => 1450, 'cats' => array( $slug ) ) );
$GLOBALS['posts'] = array( 'page:laptop-repair-cost', 'page:laptop-repair-in-mumbai', 'product:laptop-motherboard', 'product:hp-laptop-fan-cost' );
foreach ( nss_rc_brands() as $b ) $GLOBALS['posts'][] = 'page:' . $b['page'];

$banned = '/\bgenuine\b|100%|certified|like.new|same.day|within \d+ hours|cheapest|guarantee|\{(n|from|url)|authori[sz]ed(?! service centre for these brands)/i';
$seen = array( 'title' => array(), 'desc' => array(), 'h1' => array() );
$common = function ( $slug, $title, $desc, $html ) use ( &$seen, $banned ) {
    $bad = array();
    if ( len( $title ) > 60 || len( $title ) < 30 ) $bad[] = 'title ' . len( $title );
    if ( len( $desc ) > 158 || len( $desc ) < 105 ) $bad[] = 'desc ' . len( $desc );
    if ( 1 !== substr_count( $html, '<h1' ) ) $bad[] = 'h1 count';
    if ( preg_match( $banned, strip_tags( $title . ' ' . $desc . ' ' . $html ), $m ) ) $bad[] = 'claim: ' . $m[0];
    preg_match( '#<h1[^>]*>(.*?)</h1>#s', $html, $h );
    foreach ( array( 'title' => $title, 'desc' => $desc, 'h1' => $h[1] ) as $k => $v ) { if ( isset( $seen[ $k ][ $v ] ) ) $bad[] = "duplicate $k"; $seen[ $k ][ $v ] = 1; }
    t( ! $bad, 'SEO basics: ' . rawurldecode( $slug ) . ( $bad ? ' (' . implode( ', ', $bad ) . ')' : '' ) );
};
$json = function ( $html ) { preg_match( '#<script type="application/ld\+json">(.*?)</script>#s', $html, $m ); return json_decode( $m[1], true, 512, JSON_THROW_ON_ERROR )['@graph']; };
$faq_match = function ( $graph, $html ) {
    foreach ( $graph as $e ) if ( 'FAQPage' === $e['@type'] ) {
        foreach ( $e['mainEntity'] as $q ) if ( false === strpos( $html, esc_html( $q['name'] ) ) || false === strpos( $html, esc_html( $q['acceptedAnswer']['text'] ) ) ) return false;
        return true;
    }
    return false;
};

/* ---------- category copy ---------- */
$GLOBALS['is_cat'] = true;
foreach ( nss_cc_all() as $slug => $copy ) {
    $GLOBALS['q'] = $t = $GLOBALS['terms'][ $slug ];
    $html = out( function () use ( $t ) { nss_cat_render( $t ); } );
    $common( $slug, nss_cat_seo_title( 'x' ), nss_cat_seo_description( 'x' ), $html );
    if ( in_array( $slug, array( 'hp-screens', 'by-price-range' ), true ) ) save( $slug, $html );
}
$t = $GLOBALS['terms']['hp-screens'];
$GLOBALS['q'] = $t;
$GLOBALS['meta'][ $t->term_id ] = array( 'rank_math_title' => 'Mine', 'nss_cat_h1' => 'My H1' );
t( 'Saved' === nss_cat_seo_title( 'Saved' ) && 'My H1' === nss_cat_h1( $t ), 'Saved WordPress title and H1 win over the written copy' );
t( 'Buy it online. Free delivery.' === nss_cat_fill( 'Buy it online from {from}. Free delivery.', 0, 0 ), 'Description drops the price when nothing is priced' );

/* ---------- refurbished groups ---------- */
$names = function ( $slug ) { return array_map( function ( $p ) { return $p->get_name(); }, nss_cat_products( $GLOBALS['terms'][ $slug ] ) ); };
t( 2 === count( $names( 'refurbished-lenovo-laptops' ) ), 'Lenovo group lists every Lenovo laptop' );
t( 1 === count( $names( 'refurbished-apple-macbooks' ) ), 'A new sealed MacBook is not listed as refurbished' );
t( 5 === count( $names( 'under-%e2%82%b930000' ) ) && 1 === count( $names( '%e2%82%b930000-%e2%82%b950000' ) ), 'Price groups follow live prices' );
t( array( 8, 16 ) === nss_cc_ram( 'T480 i5 (8/16 GB DDR4 RAM/256 GB SSD)' ) && array( '256gb' ) === nss_cc_storage( 'T480 i5 (8/16 GB DDR4 RAM/256 GB SSD)' ), 'RAM and SSD are read from the title' );
t( array( 16 ) === nss_cc_ram( 'ZenBook (16 GB/1 TB SSD/Windows)' ) && array( '1tb' ) === nss_cc_storage( 'ZenBook (16 GB/1 TB SSD/Windows)' ) && array() === nss_cc_storage( 'HP 450 (320 GB, i3, 4 GB)' ), '1 TB SSD found, hard drive sizes ignored' );
t( 'HP 450 (320 GB, i3, 3rd Generation, 4 GB) Refurbished' === $names( 'by-price-range' )[0], 'Price page starts with the cheapest laptop' );

/* ---------- repair types ---------- */
foreach ( nss_rt_types() as $slug => $type ) {
    $GLOBALS['q'] = $t = $GLOBALS['terms'][ $slug ];
    $html = out( function () use ( $t ) { nss_rt_render( $t ); } );
    $common( $slug, nss_rt_seo_title( 'x' ), nss_rt_seo_description( 'x' ), $html );
    $graph = $json( out( 'nss_rt_schema' ) );
    t( $faq_match( $graph, $html ) && '799' === $graph[0]['offers']['lowPrice'], "Schema matches the page: $slug" );
    if ( 'laptop-hinge' === $slug ) {
        save( $slug, $html );
        t( strpos( $html, '&#8377;850' ) < strpos( $html, '&#8377;2,499' ) && false !== strpos( $html, 'starts at ₹799 for MacBook. The highest starting price is ₹2,499 for Microsoft Surface' ), 'Hinge page shows live prices by brand' );
        t( false !== strpos( $html, 'https://example.test/laptop-body/' ), 'Guide links resolve to category URLs' );
    }
}

/* ---------- city pages ---------- */
$GLOBALS['is_cat'] = false;
foreach ( nss_cp_pages() as $slug => $pg ) {
    $GLOBALS['q'] = (object) array( 'post_name' => $slug, 'ID' => 5 );
    $html = out( function () use ( $slug ) { nss_cp_render( $slug ); } );
    $common( $slug, nss_cp_seo_title( 'x' ), nss_cp_seo_description( 'x' ), $html );
    $graph = $json( out( 'nss_cp_schema' ) );
    $shops = array_filter( $graph, function ( $e ) { return 'ComputerStore' === $e['@type']; } );
    t( $faq_match( $graph, $html ) && count( $shops ) === count( $pg['centres'] ), "Schema matches the page: $slug" );
    foreach ( nss_cp_centre_list( $pg['centres'] ) as $c ) t( false !== strpos( $html, esc_html( $c['street'] ) ) && false !== strpos( $html, $c['phone'] ), 'Address and phone shown: ' . $c['name'] );
    save( $slug, $html );
}
t( ! isset( nss_cp_json_ld( array( 'faqs' => array( '@type' => 'FAQPage' ), 'WebPage' => array( '@type' => 'WebPage' ) ) )['faqs'] ), 'Old saved FAQ markup is removed from city pages' );

/* ---------- redirects ---------- */
t( home_url( '/macbook-repair-cost/' ) === nss_seo_duplicate_target( 'macbook', true ) && home_url( '/laptop-repair-cost/' ) === nss_seo_duplicate_target( 'laptop-services', true ), 'Brand categories go to the brand repair-cost pages' );
t( home_url( '/by-brand/' ) === nss_seo_duplicate_target( 'refurbished-laptop-by-brand', false ) && home_url( '/laptop-repair-in-mumbai/' ) === nss_seo_duplicate_target( 'laptop-repair-services-mumbai', false ), 'Duplicate landing pages go to the main page' );
t( '' === nss_seo_duplicate_target( 'laptop-repair-in-pune', false ) && '' === nss_seo_duplicate_target( 'laptop-screens', true ), 'Other pages are not redirected' );
t( null === nss_seo_category_is_product( 'laptop-motherboard' ) && null !== nss_seo_category_is_product( 'hp-laptop-fan-cost' ), 'Motherboard repair page opens although a product shares its slug' );
$GLOBALS['posts'] = array();
t( '' === nss_seo_duplicate_target( 'hp', true ), 'No redirect when the target page does not exist' );

/* ---------- policies ---------- */
$GLOBALS['q'] = (object) array( 'post_name' => 'shipping-return' );
$sr = nss_policy_content( 'Email: [Your Email Address]' );
t( false === strpos( $sr, '[' ) && false !== strpos( $sr, '7&ndash;10 business days' ) && false !== strpos( $sr, 'support@nsslaptopparts.in' ), 'Shipping & Return has real contact details and the same refund time' );
$GLOBALS['q'] = (object) array( 'post_name' => 'privacy-policy' );
$pp = nss_policy_content( '<h5 class="a"><strong>2. Information</strong></h5><h5>Personal Information</h5>' );
t( false !== strpos( $pp, '<h2 class="a"><strong>2. Information</strong></h2><h3>Personal Information</h3>' ) && false === stripos( $pp, '<h5' ), 'Policy headings are H2 and H3' );

echo $fail ? "$fail failed\n" : "All passed\n";
exit( $fail ? 1 : 0 );
