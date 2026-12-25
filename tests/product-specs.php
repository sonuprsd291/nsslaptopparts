<?php
/* php tests/product-specs.php */
define( 'ABSPATH', '/' );
function add_filter() {} function add_action() {}
function is_admin() { return false; } function nss_is_product() { return true; }
function get_queried_object_id() { return $GLOBALS['qid'] ?? 10101; }
function did_action() { return $GLOBALS['head']; } function doing_action() { return false; }
function esc_html( $s ) { return htmlspecialchars( $s ); } function esc_url( $s ) { return $s; }
function get_post_status() { return 'publish'; } function get_permalink( $id ) { return "https://x.in/$id/"; }
function get_stylesheet_directory() { return dirname( __DIR__ ); } function get_stylesheet_directory_uri() { return 'https://x.in/t'; }
function get_post_meta( $id ) { return 5 === $id ? '2025/10/Acer-Laptop-Screen-Cost-Ad.webp' : '2025/10/Other.webp'; }
require dirname( __DIR__ ) . '/inc/listing-text.php';
require dirname( __DIR__ ) . '/inc/product-data.php';
require dirname( __DIR__ ) . '/inc/product-specs.php';
$fail = 0;
function t( $ok, $m ) { global $fail; echo $ok ? "PASS $m\n" : "FAIL $m\n"; if ( ! $ok ) $fail++; }
class P { public $id; function __construct( $i ) { $this->id = $i; } function get_id() { return $this->id; } }
foreach ( array_keys( nss_ps_data() ) as $id ) {
    $s = nss_ps_get( $id );
    if ( count( $s ) < 2 || in_array( '', array_map( 'trim', $s ), true ) ) t( false, "Spec rows $id" );
}
t( 'Battery' === nss_ps_get( 9600 )['Part'] && 'battery' === nss_ps_kind( 9600 ) && 'charging port' === nss_ps_kind( 8489 ) && 'motherboard' === nss_ps_kind( 9583 ), 'Kinds' );
t( 'screen' === nss_ps_kind( 9591 ) && 'body' === nss_ps_kind( 11873 ) && '' === nss_ps_kind( 9606 ) && '' === nss_ps_kind( 9910 ), 'Assembly is a screen; chargers and keyboards sold as goods have no signs' );
ob_start(); nss_ps_render( array( 'product' => new P( 9726 ), 'type' => 'part', 'brand' => 'Dell' ) ); $h = ob_get_clean();
t( false !== strpos( $h, 'Specifications' ) && false !== strpos( $h, 'https://x.in/11402/' ) && false !== strpos( $h, 'Dell laptop screen repair and price' ), 'Part section with repair link' );
ob_start(); nss_ps_render( array( 'product' => new P( 10101 ), 'type' => 'refurb', 'brand' => 'Dell' ) ); $h = ob_get_clean();
t( false !== strpos( $h, 'Latitude 7490' ) && false === strpos( $h, 'Signs' ), 'Laptop section' );
ob_start(); nss_ps_render( array( 'product' => new P( 1 ), 'type' => 'part', 'brand' => '' ) ); t( '' === ob_get_clean(), 'No data, no section' );
$GLOBALS['head'] = 0; t( 'X' === nss_ps_heading( 'X', 10101 ), 'SEO title untouched' );
$GLOBALS['head'] = 1; t( 0 === strpos( nss_ps_heading( 'X', 10101 ), 'Dell Latitude 7490' ) && 'X' === nss_ps_heading( 'X', 9606 ), 'Heading only for the current product' );
$e = nss_ps_schema( array(), 10101 ); t( 'Model' === $e['additionalProperty'][0]['name'], 'Schema properties' );
$GLOBALS['qid'] = 10185; t( 'LA-A992P. Replacement motherboard' === nss_pd_summary_text( 'LA-A992PGenuine replacement motherboard' ), 'Summary text' );
$i = nss_pd_poster_src( array( 'u', 300, 300, true ), 5 );
t( 'https://x.in/t/assets/repair-photos/11486.jpg' === $i[0] && $i[1] >= 500 && 'u' === nss_pd_poster_url( 'u', 6 ), 'Wrong-number posters replaced' );
foreach ( nss_pd_poster_map() as $n => $rid ) if ( '' === nss_pd_clean_file( $rid ) ) t( false, "Photo $rid" );
t( 'HP SR03XL Laptop Battery. HP SR03XL' === nss_pd_summary_text( 'HP SR03XL Original OEM Laptop BatteryGenuine HP SR03XL' ), 'Glued sentence' );
t( '<br />Replacement board' === nss_pd_summary_text( '<br />Genuine replacement board' ) && '<br /><strong a="1">HP</strong>' === nss_pd_summary_text( '<br />Genuine <strong a="1">HP</strong>' ), 'Sentence start' );
exit( $fail ? 1 : 0 );
