<?php
/** Standalone regression checks for callbacks that run before the product loop. */
if ( PHP_SAPI !== 'cli' ) exit;
define( 'ABSPATH', __DIR__ );
define( 'OBJECT', 'OBJECT' );
define( 'RANK_MATH_VERSION', 'test' );
error_reporting( E_ALL );
set_error_handler( function( $severity, $message, $file, $line ) { throw new ErrorException( $message, 0, $severity, $file, $line ); } );
$product_page = true;
$front_page = false;
$resolved_product = true;
$base_product = null;
$shop_page = false;
class WP_Post {}
class WC_Product {
    function get_id() { return 42; }
    function get_name() { return 'HP Screen Replacement Cost'; }
    function get_slug() { return $GLOBALS['test_slug'] ?? 'hp-screen-replacement-cost'; }
    function get_price() { return $GLOBALS['test_price'] ?? '4999'; }
    function get_attribute( $key ) { return ''; }
    function get_sku() { return 'HP-SCREEN'; }
    function get_description() { return 'Screen repair'; }
    function get_short_description() { return ''; }
    function get_gallery_image_ids() { return array(); }
    function is_in_stock() { return true; }
    function is_type( $t ) { return 'simple' === $t; }
    function is_purchasable() { return $GLOBALS['test_purchasable'] ?? true; }
    function get_review_count() { return 0; }
    function get_average_rating() { return 0; }
    function get_regular_price() { return $GLOBALS['test_regular'] ?? '5999'; }
    function get_meta( $key ) { return $GLOBALS['test_warranty'] ?? ''; }
}
function add_action( ...$args ) {}
function add_shortcode( ...$args ) {}
function add_filter( ...$args ) {}
function is_product() { return $GLOBALS['product_page']; }
function is_front_page() { return $GLOBALS['front_page']; }
function is_home() { return false; }
function is_shop() { return $GLOBALS['shop_page']; }
function is_product_category() { return false; }
function is_admin() { return false; }
function get_queried_object_id() { return 42; }
function wc_get_product( $id ) { return $GLOBALS['resolved_product'] ? new WC_Product() : false; }
function get_theme_mod( ...$args ) { return 0; }
function wp_get_attachment_image_url( ...$args ) { return false; }
function content_url( $path ) { return 'https://example.test/wp-content' . $path; }
function home_url( $path ) { return 'https://example.test' . $path; }
function get_permalink( $id = null ) { return home_url( $id === 99 ? '/product/hp-screen-cost/' : '/product/hp-screen-replacement-cost/' ); }
function get_page_by_path( ...$args ) { return $GLOBALS['base_product']; }
function get_the_post_thumbnail_url( ...$args ) { return false; }
function get_stylesheet_directory() { return dirname( __DIR__ ); }
function get_bloginfo( ...$args ) { return 'NSS Laptop Parts'; }
function get_woocommerce_currency() { return 'INR'; }
function wc_get_price_to_display( $p ) { return $p->get_price(); }
function wc_price( $p ) { return '<span>₹' . number_format( (float) $p, 2 ) . '</span>'; }
function wp_strip_all_tags( $text ) { return strip_tags( $text ); }
function sanitize_text_field( $text ) { return strip_tags( $text ); }
function esc_url( $text ) { return htmlspecialchars( $text, ENT_QUOTES ); }
function esc_html( $text ) { return htmlspecialchars( $text, ENT_QUOTES ); }
function esc_attr( $text ) { return htmlspecialchars( $text, ENT_QUOTES ); }
function get_the_terms( ...$args ) { return false; }
function wp_json_encode( $value, $flags = 0 ) { return json_encode( $value, $flags | JSON_THROW_ON_ERROR ); }
function get_term_by( ...$args ) { return false; }
function get_term_link( $term ) { return 'https://example.test/category/'; }
function is_wp_error( $value ) { return false; }
function add_query_arg( $args, $value = null, $url = null ) {
    if ( is_array( $args ) ) return $value . '?' . http_build_query( $args );
    return $url . '?' . http_build_query( array( $args => $value ) );
}
function check( $condition, $message ) {
    if ( ! $condition ) throw new Exception( $message );
    echo 'PASS: ' . $message . "\n";
}
function get_option( $k, $d = false ) { return $d; }
function get_post_status() { return 'publish'; }
function get_transient( $k ) {
    if ( 'nss_pl_index' !== $k ) return false;
    $row = array( 'model' => false, 'cat' => 0, 'offer' => true, 'img' => '', 'price' => 850.0, 'type' => 'service', 'brand' => 'hp' );
    return array(
        42 => array( 'id' => 42, 'name' => 'HP Laptop Screen Replacement', 'url' => 'https://example.test/42/', 'kind' => 'screen' ) + $row,
        43 => array( 'id' => 43, 'name' => 'HP Laptop Hinge Repair', 'url' => 'https://example.test/43/', 'kind' => 'hinge' ) + $row,
        44 => array( 'id' => 44, 'name' => 'Dell Laptop Screen Replacement', 'url' => 'https://example.test/44/', 'kind' => 'screen', 'brand' => 'dell' ) + $row,
        45 => array( 'id' => 45, 'name' => 'HP Test Screen', 'url' => 'https://example.test/45/', 'kind' => 'screen', 'type' => 'part' ) + $row,
    );
}
function output_of( $callback ) { ob_start(); $callback(); return ob_get_clean(); }
require dirname( __DIR__ ) . '/functions.php';
$GLOBALS['product'] = new WP_Post();
check( nss_get_current_product() instanceof WC_Product, 'Resolve WC_Product before the loop even with a WP_Post global' );
check( ! nss_is_cost_page( new WP_Post() ), 'Reject a non-product object safely' );
check( nss_fix_cost_canonical( get_permalink() ) === get_permalink(), 'Keep canonical when no base listing exists' );
$robots = array( 'index' => 'index', 'max-image-preview' => 'large' );
check( nss_noindex_cost_variants( $robots ) === $robots, 'Keep unique repair listings indexable' );
$base_product = (object) array( 'ID' => 99, 'post_status' => 'publish' );
check( nss_noindex_cost_variants( $robots )['index'] === 'noindex', 'Noindex a variant only when its published base exists' );
check( nss_noindex_cost_variants( $robots )['max-image-preview'] === 'large', 'Preserve other robots directives' );
$base_product->post_status = 'draft';
check( nss_noindex_cost_variants( $robots ) === $robots, 'Never canonicalize to a draft product' );
$schema = output_of( 'nss_schema_faq' );
preg_match( '/<script[^>]*>(.*?)<\/script>/s', $schema, $json );
$faq = json_decode( $json[1], true, 512, JSON_THROW_ON_ERROR );
$html = output_of( function() { nss_render_faq( nss_pp_ctx() ); } );
foreach ( $faq['mainEntity'] as $item ) {
    check( str_contains( $html, esc_html( $item['name'] ) ) && str_contains( $html, esc_html( $item['acceptedAnswer']['text'] ) ), 'FAQ markup matches visible question and answer' );
}
$page = output_of( 'nss_keyword_content_section' ) . output_of( 'nss_pp_buybox' );
check( str_contains( $page, '/43/">HP Laptop Hinge Repair <small>from ₹850' ) && str_contains( $page, 'example.test/44/' ) && str_contains( $page, 'example.test/45/' ) && ! str_contains( $page, 'example.test/42/' ), 'Repair page links to other repairs and the part' );
check( str_contains( $page, 'wa.me/919711308884' ), 'Service page offers a WhatsApp booking without a cart button' );
$actions = output_of( 'nss_pp_actions' );
check( strpos( $actions, 'Book repair' ) < strpos( $actions, 'nss-prepay-link' ), 'Repair page keeps booking first, Buy now as a secondary link' );
check( ! str_contains( $actions, 'nss-act--buy' ) && ! str_contains( $actions, 'nss-act--cart' ), 'Repair page has no primary cart or buy button' );
check( str_contains( $actions, 'nss_buy_now=42' ), 'Repair Buy now link goes to direct checkout' );
check( str_contains( $actions, 'pay starting price &#8377;4,999' ), 'Repair Buy now says it charges the starting price' );
$GLOBALS['test_purchasable'] = false;
check( ! str_contains( output_of( 'nss_pp_actions' ), 'nss-prepay-link' ), 'Hide Buy now when the repair listing cannot be bought' );
unset( $GLOBALS['test_purchasable'] );
check( ! preg_match( '/3-month|24.48|10\\+ years|10,000\\+|within 2 hours/i', $page ), 'No unverified claims in product copy' );
check( str_contains( $page, 'You save &#8377;1,000 (17%)' ), 'Saving uses the real regular price' );
check( ! str_contains( $page, 'warranty</span>' ), 'Warranty line hidden when no warranty is set' );
check( ! isset( nss_service_schema_only( array( 'product' => array( '@type' => 'Product' ), 'page' => array( '@type' => 'ItemPage' ) ) )['product'] ), 'Avoid conflicting physical Product schema on service listings' );
$service = output_of( 'nss_schema_product' );
preg_match( '/<script[^>]*>(.*?)<\/script>/s', $service, $service_json );
check( json_decode( $service_json[1], true )['offers']['price'] === '4999', 'Service offer uses the displayed product price' );
$test_price = '';
check( ! str_contains( output_of( 'nss_schema_product' ), '"offers"' ), 'Do not advertise unpriced services as free' );
unset( $test_price );
$test_slug = 'hp-screen';
check( output_of( 'nss_schema_product' ) === '', 'Use native schema for physical products without a duplicate Product' );
unset( $test_slug );
$resolved_product = false;
check( nss_body_classes( array( 'original' ) ) === array( 'original' ), 'Missing product preserves body classes' );
check( output_of( 'nss_schema_faq' ) === '', 'Missing product does not crash the head' );
$product_page = false;
$front_page = true;
$home = '<h2 class="elementor-heading-title">India’s Most Trusted Laptop Parts Store – Fast <br>Delivery, Genuine Spares</h2><a href="http://@" class="kitify-bannerlist__link"><div class="kitify-bannerlist__title"> Battery </div></a>Craft Own Furniture';
$clean = nss_homepage_content( $home );
check( str_contains( $clean, '<h1 ' ) && str_contains( $clean, '</h1>' ) && ! str_contains( $clean, '</h2>' ), 'Homepage heading promotes to valid H1' );
check( ! str_contains( $clean, 'http://@' ) && str_contains( $clean, 'post_type=product' ), 'Broken category card has working product search fallback' );
check( nss_homepage_content( $clean ) === $clean, 'Homepage correction is idempotent' );
check( ! str_contains( nss_homepage_content( '<a href="http://@" class="kitify-bannerlist__link"><div></div></a>' ), 'http://@' ), 'Unnamed brand cards link to the shop' );
$head = '<!-- Novaworks Meta Tags --><meta property="og:image" content="furniture"/><!-- End Novaworks Meta Tags --><meta property="og:title" content="NSS"/>';
$head = nss_clean_social_head( $head );
check( ! str_contains( $head, 'furniture' ) && substr_count( $head, 'property="og:image"' ) === 1, 'Remove parent demo social block and add one real image' );
check( nss_clean_social_head( $head ) === $head, 'Social cleanup does not duplicate image tags' );
$shop_page = true;
check( nss_archive_heading( '<h3 class="kitify-breadcrumbs__title">Shop</h3>' ) === '<h1 class="kitify-breadcrumbs__title">Laptop Parts &amp; Accessories</h1>', 'Promote the existing Kitify archive title to one H1' );
$shop_page = false;
$org = output_of( 'nss_schema_website_org' );
check( str_contains( $org, '9711308884' ) && str_contains( $org, 'New Delhi' ) && ! str_contains( $org, '9999999999' ), 'Business schema matches published contact details' );
echo "All regression checks passed.\n";
check( 'Touchpad' === nss_pp_service_label( 'HP Laptop Touchpad Cost', 'HP' ), 'Brand removal is whole-word (HP does not eat touchpad)' );

/* Guard: nothing called from the page buffer may use ob_start() (PHP fatal, blank page). */
$buf_src = file_get_contents( __DIR__ . '/../inc/home-seo.php' );
if ( preg_match( '/function nss_home_seo_buffer\(.*?\n}\n/s', $buf_src, $mm ) && false !== strpos( $mm[0], 'nss_home_seo_html(' ) ) {
    fwrite( STDERR, "FAIL: nss_home_seo_buffer calls nss_home_seo_html() (uses ob_start) inside the page buffer\n" );
    exit( 1 );
}
echo "PASS: homepage buffer does not render templates with ob_start()\n";
