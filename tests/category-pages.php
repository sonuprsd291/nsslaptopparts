<?php
/* Unit checks for inc/category-pages.php helpers. Run: php tests/category-pages.php */
define( 'ABSPATH', 1 );
function add_action() {} function add_filter() {}
require dirname( __DIR__ ) . '/inc/category-pages.php';
$fail = 0;
function t( $ok, $label ) { global $fail; echo ( $ok ? 'PASS' : 'FAIL' ) . ": $label\n"; if ( ! $ok ) $fail++; }

$faqs = nss_cat_parse_faqs( "Will it fit?\nSend your model number.\n\nQ: Is delivery free?\nA: Yes.\nAcross India.\n\nlonely line" );
t( 2 === count( $faqs ), 'FAQ parser finds 2 FAQs and skips incomplete block' );
t( 'Is delivery free?' === $faqs[1]['q'] && 'Yes. Across India.' === $faqs[1]['a'], 'FAQ parser strips Q:/A: and joins multi-line answers' );

t( 'Apple' === nss_cat_brand_of( 'Apple MacBook Air A2337 Keyboard' ), 'Brand: MacBook -> Apple' );
t( 'Dell' === nss_cat_brand_of( 'Dell Alienware 13 R2 LCD Laptop Screen' ), 'Brand: Dell' );
t( 'Lenovo' === nss_cat_brand_of( 'Laptop LCD Screen For Lenovo ThinkPad L420' ), 'Brand: Lenovo mid-name' );
t( 'Other' === nss_cat_brand_of( 'Universal 65W Type-C Adapter' ), 'Brand: unknown -> Other' );
t( 'HP' === nss_cat_brand_of( 'HP 65W 4.5mm Laptop Adapter' ) && 'Other' === nss_cat_brand_of( 'Touchpad cable' ), 'Brand: whole word (touchpad is not HP)' );

$d = nss_cat_defaults();
foreach ( array( 'laptop-parts', 'laptop-screens', 'laptop-keyboards', 'laptop-batteries', 'laptop-chargers-adapters', 'laptop-motherboards', 'laptop-hinges-body-parts' ) as $slug ) {
    t( isset( $d[ $slug ] ) && count( $d[ $slug ]['faqs'] ) >= 3 && '' !== $d[ $slug ]['intro'], "Defaults present for $slug" );
}
exit( $fail ? 1 : 0 );
