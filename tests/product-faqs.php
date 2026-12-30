<?php
/* php tests/product-faqs.php */
define( 'ABSPATH', '/' );
function add_filter() {} function add_action() {}
function get_post_field() { return ''; }
function get_stylesheet_directory() { return dirname( __DIR__ ); }
foreach ( array( 'product-data', 'product-specs', 'product-links', 'product-faqs' ) as $f ) require dirname( __DIR__ ) . "/inc/$f.php";
$fail = 0;
function t( $ok, $m ) { global $fail; echo ( $ok ? 'PASS' : 'FAIL' ) . ": $m\n"; if ( ! $ok ) $fail++; }
$bad = array();
$claims = '/\b(genuine|original|OEM|OG|cash|guarantee|best|since 2014)\b|97171/i';
foreach ( array_keys( nss_pl_repair_brands() ) as $b ) foreach ( array_keys( nss_pl_repair_kinds() ) as $k ) {
    $f = nss_pf_repair_faqs( nss_pl_repair( 1, "$b-laptop-$k-cost" ) + array( 'id' => 1 ), '₹850' );
    if ( count( $f ) < 2 || false === strpos( $f[0]['a'], '₹850' ) || 0 !== strpos( $f[0]['q'], 'What is the ' ) || preg_match( $claims, json_encode( $f, JSON_UNESCAPED_UNICODE ) ) ) $bad[] = "$b $k";
    if ( 'hp' === $b ) echo '  ' . $f[0]['q'] . ' ' . $f[0]['a'] . "\n";
}
t( ! $bad && ! array_diff_key( nss_pl_repair_kinds(), nss_pf_kinds() ) && ! array_diff_key( nss_pl_repair_kinds(), nss_pl_title_words() ), 'Every repair answers the searched question ' . implode( ', ', $bad ) );
$c = nss_pf_repair_faqs( nss_pl_repair( 12171, 'x' ) + array( 'id' => 12171 ), '₹12,500' );
t( 1 === count( $c ) && false === strpos( $c[0]['a'], 'laptop' ), 'Console repair: ' . $c[0]['q'] . ' ' . $c[0]['a'] );
foreach ( nss_pl_short_names() as $id => $n ) {
    $laptop = isset( nss_ps_get( $id )['Processor'], nss_ps_get( $id )['Brand'] );
    $f = nss_pf_product_faqs( $id, $n, 1250, 'part', $laptop, '+91 1' );
    $s = json_encode( $f, JSON_UNESCAPED_UNICODE );
    if ( ! $f || preg_match( $claims, $s ) || preg_match( '/, \.|\.\.|  | ,/', $s ) ) $bad[] = "$id $s";
    if ( in_array( $id, array( 9600, 10101, 12173, 12180, 12198, 12156, 9609, 11873, 12176, 9935 ), true ) ) foreach ( $f as $x ) echo "  $id {$x['q']} {$x['a']}\n";
}
t( ! $bad, 'Parts and laptops ' . implode( "\n", $bad ) );

/* December 2026 parts: every listing has a title, facts, text and a clean photo. */
$bad = array();
foreach ( nss_pd_poster_map() as $file => $id ) {
    if ( $id < 12000 || 12171 === $id ) continue;
    $text = ( nss_pd_feed_titles()[ $id ] ?? '' ) . ' ' . ( nss_pd_descriptions()[ $id ] ?? '' ) . ' ' . implode( ' ', nss_ps_get( $id ) );
    if ( ! isset( nss_pd_feed_titles()[ $id ], nss_pd_descriptions()[ $id ], nss_pl_short_names()[ $id ] ) || ! nss_ps_get( $id ) || preg_match( $claims, $text ) || mb_strlen( nss_pd_feed_titles()[ $id ] ) > 150 ) $bad[] = $id;
    if ( nss_pd_clean_file( $id ) !== "/assets/part-photos/$id.jpg" ) $bad[] = "$id photo";
}
t( ! $bad, 'New parts complete ' . implode( ', ', $bad ) );
t( array( 'brand' => '' ) === nss_pd_identifiers( 12186 ) && 'InnoLux' === nss_pd_identifiers( 12154 )['brand'], 'No laptop brand claimed on replacement parts' );
exit( $fail ? 1 : 0 );
