<?php
define('ABSPATH',1); $_SERVER['REQUEST_URI']='/';
error_reporting(E_ALL);
function add_action(){} function add_filter(){} function add_shortcode(){} function esc_html($s){return htmlspecialchars($s);} function esc_attr($s){return htmlspecialchars($s);} function esc_url($s){return $s;}
function home_url($p=''){return 'https://x.test'.$p;} function has_nav_menu(){return false;} function get_search_query(){return '';} function wc_get_cart_url(){return 'https://x.test/cart/';}
function content_url($p){return 'https://x.test/wp-content'.$p;} function trailingslashit($s){return rtrim($s,'/').'/';} function wp_parse_url($u,$c){return parse_url($u,$c);}
function is_admin(){return false;} function wp_doing_ajax(){return false;} function is_feed(){return false;} function is_embed(){return false;}
require dirname( __DIR__ ) . '/inc/header-footer.php';
ob_start(); /* outer buffer, like PHP output_buffering */
nss_hf_buffer_start();
echo '<html><body class="x"><div class="site-wrapper"><p>content</p><footer itemtype="https://schema.org/WPFooter" id="colophon">old</footer></div></body></html>';
ob_end_flush();          /* runs nss_hf_inject into the outer buffer */
$out = ob_get_clean();
if ( substr_count( $out, 'id="nss-header"' ) !== 1 || substr_count( $out, 'class="nss-footer"' ) !== 1 || false === strpos( $out, '<p>content</p>' ) ) { fwrite( STDERR, "FAIL: header/footer injection under a real output buffer\n" ); exit( 1 ); }
echo "PASS: header/footer injection under a real output buffer\n";

/* WhatsApp number rewrite: WhatsApp contexts change, call number does not. */
$in  = 'wa.me/919560998071?t=1 | wa.me\/919560998071 | api.whatsapp.com/send?phone=919560998071 | {"number":"919560998071"} | {&quot;number&quot;:&quot;919560998071&quot;} | https://wa.link/jxvct6 | tel:+919560998071 | +91 95609 98071';
$out = nss_hf_rewrite_whatsapp( $in );
if ( substr_count( $out, '919711308884' ) !== 6 || false === strpos( $out, 'tel:+919560998071' ) || false === strpos( $out, '+91 95609 98071' ) ) {
    fwrite( STDERR, "FAIL: WhatsApp number rewrite\n" . $out . "\n" ); exit( 1 );
}
echo "PASS: WhatsApp number rewrite\n";

/* All 14 repair-by-problem pages are in the computer menu, the phone menu and the footer. */
preg_match_all( "/^        '(laptop-[a-z-]+)' => array\(/m", file_get_contents( dirname( __DIR__ ) . '/inc/repair-types.php' ), $m );
if ( count( $m[1] ) !== 14 || array_diff( $m[1], array_keys( nss_hf_repair_types() ) ) ) { fwrite( STDERR, "FAIL: menu list differs from inc/repair-types.php\n" ); exit( 1 ); }
$head = nss_hf_header_html(); $foot = nss_hf_footer_html();
foreach ( $m[1] as $slug ) {
    $a = 'href="https://x.test/' . $slug . '/"';
    if ( 2 !== substr_count( $head, $a ) || 1 !== substr_count( $foot, $a ) ) { fwrite( STDERR, "FAIL: $slug is missing from the menu or footer\n" ); exit( 1 ); }
}
echo "PASS: 14 repair price pages linked from menu and footer\n";

/* Old wishlist links and removed shop pages. */
require dirname( __DIR__ ) . '/inc/seo-fixes.php';
$cases = array(
    array( '/laptop-fan/', array( 'per_page' => 15, 'add_to_wishlist' => 1 ), false, '/laptop-fan/' ),
    array( '/laptop-keyboard/page/1/', array( 'add_to_wishlist' => 1 ), false, '/laptop-keyboard/' ),
    array( '/shop/page/2/', array( 'add_to_wishlist' => 1 ), false, '/shop/page/2/' ),
    array( '/shop/page/27/', array( 'add_to_wishlist' => 1 ), true, '/shop/' ),
    array( '/shop/page/15/', array(), true, '/shop/' ),
    array( '/', array( 'add_to_wishlist' => 1 ), false, '/' ),
    array( '/shop/page/2/', array(), false, '' ),
    array( '/laptop-fan/', array( 'per_page' => 15 ), false, '' ),
    array( '/missing/', array(), true, '' ),
);
foreach ( $cases as $c ) {
    $got = nss_seo_leftover_target( $c[0], $c[1], $c[2] );
    if ( $got !== $c[3] ) { fwrite( STDERR, "FAIL: redirect for {$c[0]} gave '$got'\n" ); exit( 1 ); }
}
echo "PASS: wishlist and removed shop page redirects\n";
