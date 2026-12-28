<?php
/* php tests/product-links.php */
define( 'ABSPATH', '/' );
function add_filter() {} function add_action() {}
function esc_html( $s ) { return htmlspecialchars( $s ); } function esc_url( $s ) { return $s; } function esc_attr( $s ) { return htmlspecialchars( $s ); }
function get_stylesheet_directory() { return dirname( __DIR__ ); }
require dirname( __DIR__ ) . '/inc/listing-text.php'; require dirname( __DIR__ ) . '/inc/product-data.php';
require dirname( __DIR__ ) . '/inc/product-specs.php';
require dirname( __DIR__ ) . '/inc/product-links.php';
$fail = 0;
function t( $ok, $m ) { global $fail; echo ( $ok ? 'PASS' : 'FAIL' ) . ": $m\n"; if ( ! $ok ) $fail++; }

$r = nss_pl_repair( 1, 'dell-laptop-power-button-jack-ic-cost' );
t( 'Dell Laptop Charging Port & Power IC Repair' === $r['name'] && 'Dell laptop charging port and power IC repair' === $r['phrase'], 'Repair name' );
t( 'MacBook SSD & Hard Drive Replacement' === nss_pl_repair( 1, 'macbook-laptop-hard-drive-cost' )['name'], 'MacBook name' );
t( null === nss_pl_repair( 1, 'laptop-dc-power-jack' ) && 'HP Pavilion 14-CE fan replacement' === nss_pl_repair( 11878, 'x' )['phrase'], 'Parts are not repairs; model repair' );
t( 'HP Laptop Hinge Repair Cost in India from ₹850 | NSS' === nss_pl_cost_title( nss_pl_repair( 1, 'hp-laptop-hinge-cost' ), 850 ), 'Price in title' );

$long = array(); $seen = array();
foreach ( array_keys( nss_pl_repair_brands() ) as $b ) foreach ( array_keys( nss_pl_repair_kinds() ) as $k ) {
    $x = nss_pl_cost_title( nss_pl_repair( 1, "$b-laptop-$k-cost" ), 16999 ); echo "  $x\n";
    if ( mb_strlen( $x ) > 60 || false === strpos( $x, '₹' ) ) $long[] = $x;
    $seen[] = $x;
}
foreach ( nss_pl_model_repairs() as $mid => $m ) { $x = nss_pl_cost_title( nss_pl_repair( $mid, '' ), 16999 ); if ( mb_strlen( $x ) > 65 ) $long[] = $x; $seen[] = $x; }
t( ! $long, 'Repair titles fit and show the price ' . implode( '; ', $long ) );
$bad = array();
foreach ( nss_pl_short_names() as $id => $n ) {
    $x = nss_pl_part_title( $n ); $seen[] = $x;
    if ( mb_strlen( $x ) > 60 || false === strpos( $x, 'Price' ) ) $bad[] = $x;
    $d = nss_pl_part_description( $n, 125000, nss_ps_get( $id ), true, false );
    $d = preg_replace( '/ (?:Ask us|Check the fit) on WhatsApp first\.$/', '', $d ); /* cut when it does not fit */
    if ( mb_strlen( $d ) > 158 || preg_match( '/genuine|original|cash/i', $d . $x ) ) $bad[] = $d;
    if ( in_array( $id, array( 8489, 9735, 10101, 10111, 9606 ), true ) ) echo "  $x\n  $d (" . mb_strlen( $d ) . ")\n";
}
t( ! $bad, 'Part titles and descriptions ' . implode( '; ', $bad ) );
t( count( $seen ) === count( array_unique( $seen ) ), 'Every title is different' );
t( ! array_diff_key( nss_pl_short_names(), nss_ps_data() ), 'Every short name has checked facts' );

/* Every part must be linked from several others. */
$rows = array();
foreach ( nss_pl_short_names() as $id => $n ) $rows[ $id ] = array( 'id' => $id, 'type' => 'part', 'offer' => 8468 !== $id, 'brand' => strtolower( strtok( $n, ' ' ) ), 'kind' => nss_ps_kind( $id ), 'cat' => 0, 'name' => $n );
$in = array(); $self = 0; $sizes = array();
foreach ( $rows as $id => $me ) { $s = nss_pl_similar( $rows, $me, 'part' ); $sizes[ count( $s ) ] = 1; foreach ( $s as $x ) { $in[ $x['id'] ] = ( $in[ $x['id'] ] ?? 0 ) + 1; if ( $x['id'] === $id ) $self++; } if ( count( $s ) !== count( array_unique( array_column( $s, 'id' ) ) ) ) $self++; }
t( ! $self && array( 6 => 1 ) === $sizes && ! isset( $in[8468] ) && min( $in ) >= 2 && count( $in ) === count( $rows ) - 1, 'Links spread: least ' . min( $in ) . ', most ' . max( $in ) );
t( array() === nss_pl_similar( array(), $me, 'part' ), 'Empty catalogue' );
foreach ( array(
    'ASUS TUF A16 Display Price in India | Screen Replacement Cost' => 'ASUS TUF A16 Display',
    'Dell G15 laptop fan replacement cost'                          => 'Dell G15 Laptop Fan',
    'ASUS TUF A15 Laptop Screen Price'                              => '',
    'Dell Laptop Hinge Repair Cost'                                 => '',
    'HP Pen'                                                        => '',
) as $a => $b ) t( $b === nss_pl_auto_name( $a ), "New part name: $a -> " . nss_pl_auto_name( $a ) );
$e = nss_pl_sitemap_entry( array( 'loc' => 'https://x.in/product/a/', 'mod' => '2025-01-01T00:00:00+00:00' ), 'post', null );
t( NSS_PL_UPDATED === $e['mod'] && '2027-01-01' === nss_pl_sitemap_entry( array( 'loc' => 'https://x.in/product/a/', 'mod' => '2027-01-01' ) )['mod'] && '2025' === nss_pl_sitemap_entry( array( 'loc' => 'https://x.in/about/', 'mod' => '2025' ) )['mod'], 'Sitemap dates' );
exit( $fail ? 1 : 0 );
