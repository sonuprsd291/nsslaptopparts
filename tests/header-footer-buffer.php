<?php
define('ABSPATH',1); $_SERVER['REQUEST_URI']='/';
error_reporting(E_ALL);
function add_action(){} function add_filter(){} function esc_html($s){return htmlspecialchars($s);} function esc_attr($s){return htmlspecialchars($s);} function esc_url($s){return $s;}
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
