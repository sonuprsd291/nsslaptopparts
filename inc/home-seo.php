<?php
/**
 * Homepage SEO.
 *
 * Meta description, structured data and FAQs for the homepage. The layout is in
 * inc/home-page.php. The corrections below (H1, banner titles, content block)
 * apply only to the old Elementor homepage, shown with ?nss_classic=1:
 *  - H1 that names the main search ("laptop parts online in India")
 *  - demo banner titles and image alt text (file names, empty alts)
 *  - meta description and structured data (no blog-article schema on a shop
 *    homepage; a store entity; FAQPage for the FAQ block)
 *  - an indexable content block above the footer: intro copy, links to every
 *    key category, repair-cost and location page, and FAQs
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =====================================================
   1. META DESCRIPTION
   ===================================================== */
add_filter( 'rank_math/frontend/description', 'nss_home_description', 50 );
function nss_home_description( $desc ) {
    if ( ! is_front_page() ) return $desc;
    return 'Buy laptop parts online in India: screens, batteries, keyboards, chargers and motherboards for HP, Dell, Lenovo, Apple and more. Free delivery.';
}

/* =====================================================
   2. STRUCTURED DATA
   Rank Math adds Article + Person (author) to the homepage, which describes
   a blog post, not a shop. Drop those on the homepage only.
   ===================================================== */
add_filter( 'rank_math/json_ld', 'nss_home_json_ld', 99, 2 );
function nss_home_json_ld( $data, $jsonld = null ) {
    if ( ! is_front_page() || ! is_array( $data ) ) return $data;
    foreach ( $data as $key => $entity ) {
        $type = is_array( $entity ) && isset( $entity['@type'] ) ? (array) $entity['@type'] : array();
        if ( array_intersect( $type, array( 'Article', 'BlogPosting', 'NewsArticle', 'Person' ) ) ) {
            unset( $data[ $key ] );
        }
    }
    return $data;
}

/* FAQPage for the homepage FAQ block (same questions as shown on the page). */
add_action( 'wp_head', 'nss_home_faq_schema', 30 );
function nss_home_faq_schema() {
    if ( ! is_front_page() ) return;
    $items = array();
    foreach ( nss_home_faqs() as $f ) {
        $items[] = array(
            '@type'          => 'Question',
            'name'           => $f['q'],
            'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $f['a'] ) ),
        );
    }
    $schema = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', '@id' => home_url( '/#faq' ), 'mainEntity' => $items );
    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}

/* =====================================================
   3. CONTENT
   ===================================================== */
function nss_home_faqs() {
    $f    = nss_pp_facts();
    $wa   = isset( $f['phone_display'] ) ? $f['phone_display'] : '+91 97113 08884';
    $ret  = home_url( '/return-refund-policy/' );
    return array(
        array(
            'q' => 'How do I find the right part for my laptop?',
            'a' => 'Check the model number on the sticker under your laptop or on the battery, then search for it or browse by part. If you are not sure, send the model number on WhatsApp (' . $wa . ') and we will confirm the exact part before you order.',
        ),
        array(
            'q' => 'Are your laptop parts original or compatible?',
            'a' => 'We sell both original (OEM) parts and compatible replacement parts for HP, Dell, Lenovo, Asus, Acer, Apple, Microsoft Surface, MSI and other brands. Every part is checked before dispatch. If you need an original part, ask us on WhatsApp before you order and we will tell you which one a listing is.',
        ),
        array(
            'q' => 'Is delivery free, and can I pay cash on delivery?',
            'a' => 'Delivery is free across India. We take prepaid orders only, so there is no Cash on Delivery: pay online by UPI, card or netbanking. If you want to check the part first, talk to our support team, then place your order.',
        ),
        array(
            'q' => 'What is your return policy?',
            'a' => 'You can return a part within 7 days of delivery. See the <a href="' . esc_url( $ret ) . '">return and refund policy</a> for the details.',
        ),
        array(
            'q' => 'Is there a warranty on laptop parts?',
            'a' => 'Yes. The warranty period depends on the part and is shown on each product page. Our team can confirm it before you order.',
        ),
        array(
            'q' => 'Can you fit the part or repair my laptop?',
            'a' => function_exists( 'nss_sc_pickup_answer' ) ? nss_sc_pickup_answer() : 'Yes. Walk in at an NSS service centre or book doorstep pickup.',
        ),
        array(
            'q' => 'Do you supply repair shops and technicians?',
            'a' => 'Yes. We supply laptop parts to repair shops and technicians, including bulk and repeat orders. Send your list on WhatsApp for a quote.',
        ),
    );
}

function nss_home_cat_links() {
    $want = array(
        'laptop-screens'           => 'Laptop screens',
        'laptop-keyboards'         => 'Laptop keyboards',
        'laptop-batteries'         => 'Laptop batteries',
        'laptop-chargers-adapters' => 'Laptop chargers & adapters',
        'laptop-motherboards'      => 'Laptop motherboards',
        'laptop-hinges-body-parts' => 'Hinges & body parts',
        'macbook-spare-parts'      => 'MacBook spare parts',
        'refurbished-laptops'      => 'Refurbished laptops',
    );
    $out = array();
    foreach ( $want as $slug => $label ) {
        $t = get_term_by( 'slug', $slug, 'product_cat' );
        if ( ! $t || is_wp_error( $t ) ) continue;
        $link = get_term_link( $t );
        if ( is_wp_error( $link ) ) continue;
        $out[] = array( 'url' => $link, 'label' => $label );
    }
    return $out;
}

function nss_home_seo_html() {
    $f    = nss_pp_facts();
    $n    = function_exists( 'nss_sc_count' ) ? nss_sc_count() : 9;
    $hub  = function_exists( 'nss_rc_hub_slug' ) ? nss_rc_hub_slug() : 'laptop-repair-cost';
    ob_start();
    ?>
    <section class="nss-page-content nss-home-seo" aria-labelledby="nss-home-seo-h">
        <div class="nss-wrap">
            <h2 class="nss-h2" id="nss-home-seo-h">Laptop parts, repairs and refurbished laptops</h2>
            <div class="nss-home-seo__intro">
                <p>NSS Laptop Parts is the parts division of NSS Laptop Service Center, repairing laptops since <?php echo (int) $f['since']; ?>. We sell laptop screens, batteries, keyboards, chargers, motherboards, hinges and body parts for HP, Dell, Lenovo, Asus, Acer, Apple MacBook, Microsoft Surface and MSI, along with refurbished laptops.</p>
                <p>Every order ships free across India, with secure online payment and 7-day replacement for faulty or wrong parts. Send your laptop model number on WhatsApp and a technician confirms the right part before you pay. Prefer a repair? Walk in at one of our <?php echo (int) $n; ?> service centres or book doorstep pickup. <?php echo esc_html( $f['customers'] ); ?> customers, rated <?php echo esc_html( $f['rating'] ); ?> on Google from <?php echo esc_html( $f['reviews'] ); ?> reviews.</p>
            </div>

            <div class="nss-home-seo__cols">
                <div>
                    <h3>Shop laptop parts</h3>
                    <ul>
                        <?php foreach ( nss_home_cat_links() as $c ) : ?>
                        <li><a href="<?php echo esc_url( $c['url'] ); ?>"><?php echo esc_html( $c['label'] ); ?></a></li>
                        <?php endforeach; ?>
                        <li><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">All products</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Laptop repair cost by brand</h3>
                    <ul>
                        <?php if ( function_exists( 'nss_rc_brands' ) ) foreach ( nss_rc_brands() as $b ) : ?>
                        <li><a href="<?php echo esc_url( home_url( '/' . $b['page'] . '/' ) ); ?>"><?php echo esc_html( preg_match( '/macbook|surface/i', $b['label'] ) ? $b['label'] . ' repair cost' : $b['label'] . ' laptop repair cost' ); ?></a></li>
                        <?php endforeach; ?>
                        <li><a href="<?php echo esc_url( home_url( '/' . $hub . '/' ) ); ?>">All brands</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Laptop service centres</h3>
                    <ul>
                        <?php if ( function_exists( 'nss_sc_centres' ) ) foreach ( nss_sc_centres() as $key => $c ) : ?>
                        <li><a href="<?php echo esc_url( nss_sc_url( $key ) ); ?>"><?php echo esc_html( $c['name'] ); ?></a></li>
                        <?php endforeach; ?>
                        <li><a href="<?php echo esc_url( function_exists( 'nss_sc_url' ) ? nss_sc_url() : home_url( '/laptop-service-centres/' ) ); ?>">All centres and timings</a></li>
                    </ul>
                </div>
            </div>

            <h2 class="nss-h2" id="faq">Frequently asked questions</h2>
            <div class="nss-faq-list">
                <?php foreach ( nss_home_faqs() as $i => $q ) : ?>
                <details class="nss-faq-item"<?php echo 0 === $i ? ' open' : ''; ?>>
                    <summary><?php echo esc_html( $q['q'] ); ?></summary>
                    <p><?php echo wp_kses( $q['a'], array( 'a' => array( 'href' => array() ) ) ); ?></p>
                </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

/* =====================================================
   4. PAGE BUFFER (called from inc/header-footer.php before the footer
      is injected)
   ===================================================== */
function nss_home_alt_map() {
    return array(
        'm11_slide_01'        => 'NSS laptop service store',
        'm11_slide_02'        => 'Laptop spare parts online',
        'm11_slide_03'        => 'Laptop repair and parts across India',
        'm11_b_01'            => 'Laptop spare parts',
        'm11_b_02'            => 'Buy laptop parts online',
        'battery.jpg'         => 'Laptop batteries',
        'keyboard.jpg'        => 'Laptop keyboards',
        'adapter-1-1'         => 'Laptop chargers and adapters',
        'screen.jpg'          => 'Laptop screens',
        'motherboard-1-1'     => 'Laptop motherboards',
        '12.55.52_a999c562'   => 'Find the right laptop part',
        '12.59.11_5883e5c1'   => 'Laptop part search and support',
        '12.56.55_90847f71'   => 'Laptop parts partner across India',
        '2025-06-27-at-17.'   => 'Shop laptop parts online',
        'New-Project'         => 'Laptop parts collection',
        '/N2.jpg'             => 'Laptop parts collection',
        '/n1.jpg'             => 'Laptop parts collection',
        '/n3.jpg'             => 'Laptop parts collection',
        'm11_banner_lookbook' => 'Laptop parts guide',
        'laptop-3-1'          => 'Laptop',
        'payment_icon'        => 'Accepted payment methods',
    );
}

/* Empty alt, or an alt that is just a file name / camera name. */
function nss_home_alt_is_bad( $alt ) {
    $alt = trim( html_entity_decode( (string) $alt, ENT_QUOTES, 'UTF-8' ) );
    return '' === $alt || (bool) preg_match( '/^(WhatsApp Image|m11_|IMG[-_ ]?\d|DSC|Screenshot)|\.(jpe?g|png|webp|gif|svg)$/i', $alt );
}

function nss_home_fix_alts( $html ) {
    $map = nss_home_alt_map();
    return preg_replace_callback( '#<img\b[^>]*>#i', function ( $m ) use ( $map ) {
        $tag = $m[0];
        $src = preg_match( '#\s(?:src|data-src)="([^"]*)"#i', $tag, $s ) ? $s[1] : '';
        $has = preg_match( '#\salt="([^"]*)"#i', $tag, $a );
        if ( $has && ! nss_home_alt_is_bad( $a[1] ) ) return $tag;
        $alt = '';
        foreach ( $map as $needle => $label ) {
            if ( '' !== $src && false !== stripos( $src, $needle ) ) { $alt = $label; break; }
        }
        if ( '' === $alt ) return $tag;
        $alt = esc_attr( $alt );
        return $has ? preg_replace( '#\salt="[^"]*"#i', ' alt="' . $alt . '"', $tag, 1 ) : preg_replace( '#^<img\b#i', '<img alt="' . $alt . '"', $tag, 1 );
    }, $html );
}

add_action( 'template_redirect', 'nss_home_seo_prerender', 98 );
function nss_home_seo_prerender() {
    if ( ! is_front_page() || is_admin() ) return;
    if ( function_exists( 'nss_home_is_new' ) && nss_home_is_new() ) return; /* inc/home-page.php has this content */
    try {
        $GLOBALS['nss_home_seo_block'] = nss_home_seo_html();
    } catch ( Throwable $e ) {
        $GLOBALS['nss_home_seo_block'] = '';
    }
}

function nss_home_seo_buffer( $html ) {
    if ( ! is_string( $html ) || '' === $html || ! is_front_page() ) return $html;
    if ( function_exists( 'nss_home_is_new' ) && nss_home_is_new() ) return $html;

    /* H1: the main search, not an unverifiable superlative.
       No /u flag: one invalid UTF-8 byte anywhere would make preg fail. */
    $new = preg_replace(
        '~(<h1\b[^>]*>)\s*India(?:&rsquo;|&#8217;|\xE2\x80\x99|\')s Most Trusted Laptop Parts Store.*?</h1>~is',
        '$1Buy Laptop Parts Online in India &ndash; <br>Screens, Batteries, Keyboards &amp; More</h1>',
        $html, 1
    );
    if ( is_string( $new ) && '' !== $new ) $html = $new;

    /* Demo banner titles left over from the theme */
    $html = strtr( $html, array(
        '>Smart Home in Electronics<' => '>Laptop spare parts<',
        '>Digital Photo Frames<'      => '>Laptop parts<',
        /* We sell original and compatible parts, so no "genuine" claim. Customer reviews keep their own words. */
        'a full range of genuine laptop spare parts online' => 'a full range of original and compatible laptop spare parts online',
        '100% Genuine &amp; Tested Parts' => 'Quality-Checked Parts',
        '100% Genuine & Tested Parts'     => 'Quality-Checked Parts',
    ) );

    $new = nss_home_fix_alts( $html );
    if ( is_string( $new ) && '' !== $new ) $html = $new;

    /* Indexable content block, just above the site footer. Pre-rendered at
       template_redirect: ob_start() is not allowed inside the page buffer. */
    $block = isset( $GLOBALS['nss_home_seo_block'] ) ? (string) $GLOBALS['nss_home_seo_block'] : '';
    if ( '' === $block ) return $html;
    $done  = 0;
    $new   = preg_replace_callback( '/<footer itemtype="https:\/\/schema\.org\/WPFooter"/', function ( $m ) use ( $block ) {
        return $block . $m[0];
    }, $html, 1, $done );
    if ( is_string( $new ) && '' !== $new ) $html = $new; else $done = 0;
    if ( ! $done ) {
        $pos = strripos( $html, '</body>' );
        if ( false !== $pos ) $html = substr( $html, 0, $pos ) . $block . substr( $html, $pos );
    }
    return $html;
}
