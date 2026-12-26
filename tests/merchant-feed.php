<?php
/* Unit checks for inc/merchant-feed.php. Run: php tests/merchant-feed.php */
define( 'ABSPATH', 1 );
function home_url( $p = '' ) { return 'https://x.in' . $p; }
function add_action() {} function add_filter() {}
function get_woocommerce_currency() { return 'INR'; }
function wp_attachment_stub() {}
function wp_get_attachment_image_url( $id ) { return $id ? "https://x.in/img/$id.jpg" : false; }
function wp_strip_all_tags( $s ) { return strip_tags( $s ); }
function get_option( $k, $d = '' ) { return $d; }
function get_ancestors() { return array( 1 ); }
function get_term( $id ) { $n = array( 1 => 'Laptop Parts', 2 => 'Laptop Screens' ); return (object) array( 'name' => $n[ $id ], 'slug' => 'x' ); }
function is_wp_error() { return false; }
class P {
    public $d;
    function __construct( $d ) { $this->d = $d + array( 'sku' => '', 'regular' => '5000', 'price' => '4500', 'stock' => 'instock', 'name' => 'Laptop Screen for Lenovo IdeaPad 110', 'slug' => 'lenovo-ideapad-110-screen', 'img' => 7, 'desc' => '<p>Fits [nss_price] IdeaPad &amp; more</p>', 'type' => 'simple' ); }
    function __call( $m, $a ) { return null; }
    function get_id() { return $this->d['id'] ?? 10; } function get_sku() { return $this->d['sku']; }
    function get_regular_price() { return $this->d['regular']; } function get_price() { return $this->d['price']; }
    function get_name() { return $this->d['name']; } function get_slug() { return $this->d['slug']; }
    function get_description() { return $this->d['desc']; } function get_short_description() { return ''; }
    function get_permalink() { return 'https://www.nsslaptopparts.in/product/' . $this->d['slug'] . '/'; }
    function get_image_id() { return $this->d['img']; } function get_gallery_image_ids() { return array( 8 ); }
    function get_stock_status() { return $this->d['stock']; } function get_attribute() { return ''; }
    function get_category_ids() { return array( 2 ); } function get_status() { return 'publish'; }
    function get_post_password() { return ''; } function get_catalog_visibility() { return 'visible'; }
    function is_type( $t ) { return $t === $this->d['type']; } function get_global_unique_id() { return $this->d['gtin'] ?? ''; }
    function get_weight() { return ''; }
}
class WC_Product extends P {}
require dirname( __DIR__ ) . '/inc/schema.php';
require dirname( __DIR__ ) . '/inc/category-pages.php';
function is_admin() { return false; }
function get_queried_object_id() { return 10; }
function is_product() { return true; }
function get_stylesheet_directory() { return sys_get_temp_dir() . '/nss-test-theme'; }
function get_stylesheet_directory_uri() { return 'https://x.in/theme'; }
require dirname( __DIR__ ) . '/inc/helpers.php';
require dirname( __DIR__ ) . '/inc/listing-text.php';
require dirname( __DIR__ ) . '/inc/product-data.php';
require dirname( __DIR__ ) . '/inc/product-specs.php';
require dirname( __DIR__ ) . '/inc/merchant-feed.php';
$fail = 0;
function t( $ok, $label ) { global $fail; echo ( $ok ? 'PASS' : 'FAIL' ) . ": $label\n"; if ( ! $ok ) $fail++; }

$i = nss_mf_items( new WC_Product( array() ) )[0];
t( '5000.00 INR' === $i['g:price'] && '4500.00 INR' === $i['g:sale_price'], 'Regular price and sale price in INR' );
t( 'in_stock' === $i['g:availability'] && 'new' === $i['g:condition'], 'Availability and condition' );
t( 'Lenovo' === $i['g:brand'] && 'no' === $i['g:identifier_exists'], 'Brand inferred, identifier_exists=no without GTIN' );
t( 'https://x.in/img/7.jpg' === $i['g:image_link'] && 'https://x.in/img/8.jpg' === $i['g:additional_image_link#0'], 'Main and gallery images' );
t( 'Laptop Parts > Laptop Screens' === $i['g:product_type'], 'product_type from category path' );
t( 'Fits IdeaPad & more' === $i['g:description'], 'Description stripped of tags, shortcodes and entities' );
t( array() === nss_mf_items( new WC_Product( array( 'slug' => 'hp-screen-replacement-cost' ) ) ), 'Repair-cost listings excluded from parts feed' );
$rp = nss_mf_items( new WC_Product( array( 'slug' => 'hp-screen-replacement-cost', 'name' => 'HP Screen Replacement Cost' ) ), 'repairs' );
t( 1 === count( $rp ) && 'repair-service' === $rp[0]['g:custom_label_0'], 'Repair-cost listings in repairs feed, labelled repair-service' );
t( array() === nss_mf_items( new WC_Product( array() ), 'repairs' ), 'Parts excluded from repairs feed' );
t( 'part' === $i['g:custom_label_0'], 'Parts labelled part' );
t( '10' === $i['g:id'], 'g:id is the plain WooCommerce ID' );
t( array() === nss_mf_items( new WC_Product( array( 'regular' => '', 'price' => '' ) ) ), 'Unpriced products excluded' );
class NoImg extends WC_Product { function get_image_id() { return 0; } function get_gallery_image_ids() { return array(); } }
t( array() === nss_mf_items( new NoImg( array() ) ), 'Products without an image excluded' );
$r = nss_mf_items( new WC_Product( array( 'name' => '(Refurbished) Dell Latitude 5410', 'stock' => 'outofstock', 'price' => '5000' ) ) )[0];
t( 'refurbished' === $r['g:condition'] && 'out_of_stock' === $r['g:availability'] && ! isset( $r['g:sale_price'] ), 'Refurbished, out of stock, no sale' );
$xml = nss_mf_item_xml( $i );
t( false !== strpos( $xml, '<g:additional_image_link>' ) && false !== strpos( $xml, 'Fits IdeaPad &amp; more' ), 'XML tags and escaping' );
t( 150 >= mb_strlen( nss_mf_cut( str_repeat( 'word ', 60 ), 150 ) ), 'Title cut to 150' );

$d = nss_mf_items( new WC_Product( array( 'id' => 9726 ) ) )[0];
$dx = nss_mf_item_xml( $d );
t( false !== strpos( $dx, '<g:product_detail><g:section_name>Specifications</g:section_name><g:attribute_name>Fits</g:attribute_name><g:attribute_value>Dell G3 3500</g:attribute_value></g:product_detail>' ) && false === strpos( $dx, 'Before you order' ), 'Checked specifications in the feed' );
t( '328' === nss_mf_items( new WC_Product( array( 'id' => 10101 ) ) )[0]['g:google_product_category'] && '328' === nss_mf_items( new WC_Product( array( 'id' => 10147 ) ) )[0]['g:google_product_category'] && '305' === nss_mf_items( new WC_Product( array( 'id' => 9980 ) ) )[0]['g:google_product_category'] && ! isset( $d['g:google_product_category'] ), 'Google category for laptops and monitors' );
$n = simplexml_load_string( '<rss xmlns:g="http://base.google.com/ns/1.0">' . $dx . '</rss>' );
t( false !== $n, 'Feed item is valid XML' );

/* product-data.php */
t( nss_pd_valid_gtin( '4006381333931' ) && ! nss_pd_valid_gtin( '4006381333932' ) && ! nss_pd_valid_gtin( '8456' ) && ! nss_pd_valid_gtin( '00000000' ), 'GTIN check digit' );
$g = nss_mf_items( new WC_Product( array( 'gtin' => '4006381333931' ) ) )[0];
t( '4006381333931' === $g['g:gtin'] && ! isset( $g['g:identifier_exists'] ), 'Valid GTIN sent' );
$g = nss_mf_items( new WC_Product( array( 'gtin' => '87095982', 'slug' => 'macbook-screen-cost', 'name' => 'MacBook Laptop Screen Cost' ) ), 'repairs' )[0];
t( ! isset( $g['g:gtin'] ) && 'no' === $g['g:identifier_exists'] && 'MacBook Laptop Screen Replacement Cost' === $g['g:title'], 'Repairs: no GTIN, clearer title' );
t( 'https://x.in/img/7.jpg' === $g['g:image_link'], 'Repairs without a clean photo keep the original' );
@mkdir( get_stylesheet_directory() . '/assets/repair-photos', 0777, true );
touch( get_stylesheet_directory() . '/assets/repair-photos/77.jpg' );
$g = nss_mf_items( new WC_Product( array( 'id' => 77, 'slug' => 'x-cost' ) ), 'repairs' )[0];
t( 'https://x.in/theme/assets/repair-photos/77.jpg' === $g['g:image_link'] && ! isset( $g['g:additional_image_link#0'] ), 'Repairs use the clean photo only' );
$g = nss_mf_items( new WC_Product( array( 'id' => 9726, 'name' => 'Dell G3' ) ) )[0];
t( 'https://x.in/img/8.jpg' === $g['g:image_link'] && 'https://x.in/img/7.jpg' === $g['g:additional_image_link#0'], 'Part photo first' );
$g = nss_mf_items( new WC_Product( array( 'id' => 8473, 'name' => '1TB Seagate' ) ) )[0];
t( 'Seagate' === $g['g:brand'] && 'ST1000LM035' === $g['g:mpn'] && ! isset( $g['g:identifier_exists'] ), 'Seagate brand and MPN' );
$g = nss_mf_items( new WC_Product( array( 'id' => 9945, 'name' => 'Laptop adaptor Compatible for HP 90W' ) ) )[0];
t( ! isset( $g['g:brand'] ), 'Compatible part does not claim the laptop brand' );
t( array() === nss_mf_items( new WC_Product( array( 'id' => 8463 ) ) ), 'Mismatched listing held out' );
$long = array_filter( nss_pd_feed_titles(), function ( $x ) { return mb_strlen( $x ) > 150; } );
t( ! $long && count( nss_pd_feed_titles() ) === count( array_unique( nss_pd_feed_titles() ) ), 'Titles unique and within 150' );
foreach ( array( 10101, 10104, 10107, 10111, 10116, 10119, 10122, 10127, 10134, 10144, 10150, 10157, 10163, 10166 ) as $rid ) if ( false === strpos( nss_pd_feed_titles()[ $rid ], 'Refurbished' ) ) t( false, "Refurbished in title $rid" );
$s = nss_pd_product_schema( array( '@type' => 'Product', 'gtin' => '10', 'offers' => array( '@type' => 'Offer', 'itemCondition' => 'NewCondition' ) ), new WC_Product( array( 'name' => 'Refurbished Dell' ) ) );
t( ! isset( $s['gtin'] ) && 'https://schema.org/RefurbishedCondition' === $s['offers']['itemCondition'], 'Schema condition and fake GTIN' );
t( 'is a power solution' === nss_pd_description( 9948, 'is a genuine power solution' ) && 'Original specifications' === nss_pd_description( 1, 'Original specifications' ), 'Genuine removed, other wording kept' );
foreach ( nss_pd_descriptions() as $d ) if ( preg_match( '/\+\d|\.com|genuine/i', $d ) ) t( false, 'Clean descriptions' );
exit( $fail ? 1 : 0 );
