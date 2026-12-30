<?php
/* php tests/listing-text.php */
define( 'ABSPATH', '/' );
function add_filter() {} function is_admin() { return false; }
require dirname( __DIR__ ) . '/inc/listing-text.php';
$fail = 0;
function t( $ok, $m ) { global $fail; echo ( $ok ? 'PASS' : 'FAIL' ) . ": $m\n"; if ( ! $ok ) $fail++; }

$pasted = "<p>Buy HP Fan at NSS Laptop Parts</p><p>Looking for an original HP laptop fan? NSS Laptop Service Center has it.</p>\n<h3>### Key Features</h3><p>&#8211; Original HP options.<br />\n&#8211; Quiet &amp; cool.<br />&#8211; Full HD and other<br />resolutions.</p>"
    . "<p>2. Compatible Series</p><ul><li>HP Envy</li></ul><p>Other Shop IN+1</p><p>Why Buy from NSS?</p><p>&#8211; Genuine parts</p><p>Serving since 2014.</p><p>Send your original part number first.</p><p>WhatsApp: +91 97113 08884</p><p>4. Rank Math SEO Settings</p><p>Focus Keyword hp fan</p>";
$want = '<p>Looking for an HP laptop fan? NSS Laptop Parts has it.</p><p><strong>Key Features</strong></p><ul><li>Quiet &amp; cool</li><li>Full HD and other resolutions</li></ul><p><strong>Compatible Series</strong></p><ul><li>HP Envy</li></ul><p>Send your original part number first.</p>';
t( $want === nss_lt_clean( $pasted ), 'Pasted notes are left out: ' . nss_lt_clean( $pasted ) );
t( $want === nss_lt_clean( nss_lt_clean( $pasted ) ), 'Cleaning twice changes nothing' );
t( '' === nss_lt_clean( '' ), 'Empty text' );
t( false === strpos( nss_lt_clean( '<p>Fits <script>alert(1)</script>&lt;b&gt;all&lt;/b&gt; laptops we list here.</p>' ), '<b>' ), 'No markup gets through' );
$notes = '<p>Looking for the LOQ original battery price? We help you match it.</p><p>Product authenticity: Use the term &quot;Original Lenovo Battery&quot; on your product page only if verified.<br />Important: Use the term &quot;Original Lenovo Display&quot; only when verified.<br />Lenovo PSREF+1</p>';
t( '<p>Looking for the LOQ battery price? We help you match it.</p>' === nss_lt_clean( $notes ), 'Editor advice is left out: ' . nss_lt_clean( $notes ) );
$site = '<p>We fit fans for ASUS laptops of every kind.</p><p>Estimated Fan Replacement Cost</p><p>&#8211; Fan: ₹800&#8211;₹1,800</p><p>Website: www.nsslaptopservicecenter.com</p><p>Call or WhatsApp: +91 97113 08884</p>';
t( '<p>We fit fans for ASUS laptops of every kind.</p>' === nss_lt_clean( $site ), 'Other site and price lists are left out: ' . nss_lt_clean( $site ) );
foreach ( array(
    ': Lenovo IdeaPad Slim 3 Hinge'                         => 'Lenovo IdeaPad Slim 3 Hinge',
    'HP Victus OG Battery Replacement'                      => 'HP Victus Battery Replacement',
    'Touchpad Cost – OG &amp; Compatible Touchpad'          => 'Touchpad Cost – Compatible Touchpad',
    'Touchpad Cost – OG &#038; Compatible Touchpad'         => 'Touchpad Cost – Compatible Touchpad',
    'Screen Replacement OriginalGaming Laptop Display'      => 'Screen Replacement Gaming Laptop Display',
    'Originally listed LOGO Dog bed'                        => 'Originally listed LOGO Dog bed',
) as $in => $out ) t( $out === nss_lt_name( $in ), "$in -> " . nss_lt_name( $in ) );
exit( $fail ? 1 : 0 );
