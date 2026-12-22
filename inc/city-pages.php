<?php
/**
 * City repair pages (/laptop-repair-in-mumbai/ ...) and the all-India
 * /laptop-repair-service/ page.
 *
 * The WordPress pages stay (URL, menu entries); the body, title and
 * description come from here instead of Elementor. Addresses, timings and
 * phone numbers come from inc/service-centres.php, prices from the live
 * repair listings. Add ?nss_classic=1 to see the old Elementor layout.
 *
 * PHP 7.4 compatible.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* key = page slug. centres = keys of nss_sc_centres(). */
function nss_cp_pages() {
    return array(
        'laptop-repair-in-delhi-ncr' => array(
            'place' => 'Delhi NCR', 'crumb' => 'Delhi NCR', 'centres' => array( 'delhi', 'gurugram', 'noida' ), 'areas' => array( 'Delhi', 'Gurugram', 'Noida' ),
            'title' => 'Laptop Repair in Delhi NCR: 3 NSS Service Centres | NSS',
            'desc'  => 'Laptop repair in Delhi NCR at NSS Uttam Nagar, Gurugram and Noida. Addresses, timings, prices and doorstep pickup. Price confirmed before any work.',
            'h1'    => 'Laptop Repair in Delhi NCR',
            'lead'  => 'Walk in at our head office in Uttam Nagar, or at our centres in Gurugram and Noida Sector 51. You can also book doorstep pickup and drop.',
            'reach_h' => 'Which centre is closest to you?',
            'reach' => array(
                'delhi'    => 'Best for West Delhi, Dwarka and Janakpuri. Nawada station is on the Blue Line; use Gate No. 3.',
                'gurugram' => 'In Sikanderpur Market, DLF Phase 1. Sikanderpur station connects the Yellow Line and the Rapid Metro.',
                'noida'    => 'In VDS Market, Sector 51. Close to Sector 51 metro station on the Aqua Line, which also connects Greater Noida.',
            ),
            'note' => 'In Ghaziabad, Faridabad and Greater Noida we offer doorstep pickup and drop only. Ghaziabad and Greater Noida are served from Noida, Faridabad from Delhi.',
        ),
        'laptop-repair-in-mumbai' => array(
            'place' => 'Mumbai', 'crumb' => 'Mumbai', 'centres' => array( 'dadar', 'thane', 'navi-mumbai' ), 'areas' => array( 'Mumbai', 'Thane', 'Navi Mumbai' ),
            'title' => 'Laptop Repair in Mumbai: Dadar, Thane & Vashi | NSS',
            'desc'  => 'Laptop repair in Mumbai at NSS Dadar West, Thane West and Vashi. Addresses, timings, prices and doorstep pickup. Price confirmed before any work starts.',
            'h1'    => 'Laptop Repair in Mumbai, Thane and Navi Mumbai',
            'lead'  => 'Walk in at our service centres in Dadar West, Thane West and Vashi, or book doorstep pickup and drop. We repair screens, batteries, keyboards, hinges, charging ports and motherboards.',
            'reach_h' => 'Which centre is closest to you?',
            'reach' => array(
                'dadar'       => 'Near Plaza Cinema in Dadar West. Dadar station is on both the Western and Central lines, so it is easy to reach from most of the city.',
                'thane'       => 'Opposite Dadoji Kondev Stadium in Thane West. Best for Thane, Mulund and Kalwa.',
                'navi-mumbai' => 'In Real Tech Park, Sector 30A, close to Vashi station on the Harbour line. Best for Vashi, Nerul and Belapur.',
            ),
            'note' => '',
        ),
        'laptop-repair-in-pune' => array(
            'place' => 'Pune', 'crumb' => 'Pune', 'centres' => array( 'pune' ), 'areas' => array( 'Pune', 'Pimpri-Chinchwad' ),
            'title' => 'Laptop Repair in Pune: NSS Wakad Service Centre | NSS',
            'desc'  => 'Laptop repair in Pune at NSS Wakad, near Bhumkar Chowk. Address, timings, prices and doorstep pickup. The price is confirmed before any work starts.',
            'h1'    => 'Laptop Repair in Pune',
            'lead'  => 'Walk in at NSS Wakad, near Bhumkar Chowk, open until 9 PM from Monday to Saturday. You can also book doorstep pickup and drop.',
            'reach_h' => 'How to reach NSS Wakad',
            'reach' => array(
                'pune' => 'We are on the first floor of ANP Landmark, near Bhumkar Chowk. It is close to the Mumbai-Bangalore highway and convenient for Hinjawadi, Baner, Balewadi and Pimpri-Chinchwad.',
            ),
            'note' => 'The centre is open late on weekdays, so you can drop your laptop after work. If you live on the other side of the city, ask for a pickup.',
        ),
        'laptop-repair-in-bangalore' => array(
            'place' => 'Bangalore', 'crumb' => 'Bangalore', 'centres' => array(), 'areas' => array( 'Bangalore' ),
            'title' => 'Laptop Repair in Bangalore: Prices & Booking | NSS',
            'desc'  => 'Laptop repair in Bangalore through an NSS partner centre. See starting prices for screens, batteries, keyboards and hinges, and book on WhatsApp.',
            'h1'    => 'Laptop Repair in Bangalore',
            'lead'  => 'In Bangalore, repairs are handled by an NSS partner service centre. Send us your laptop model and the problem, and we will share the price and the centre\'s address.',
            'reach_h' => 'How it works in Bangalore',
            'reach' => array(),
            'note' => 'NSS does not have its own centre in Bangalore. Message or call us first: we take the details, confirm the starting price and connect you to our partner centre. Please do not travel before we have shared the address.',
        ),
        'laptop-repair-service' => array(
            'place' => 'India', 'crumb' => 'Laptop repair service', 'centres' => array(), 'areas' => array( 'India' ), 'national' => true,
            'title' => 'Laptop Repair Service in India: Prices & Centres | NSS',
            'desc'  => 'Laptop repair service for HP, Dell, Lenovo, Asus, Acer, MacBook, Surface and MSI. See prices, find an NSS centre near you or book doorstep pickup.',
            'h1'    => 'Laptop Repair Service in India',
            'lead'  => 'NSS repairs laptops of all major brands. Check the starting price, then walk in at a service centre or book doorstep pickup and drop.',
            'reach_h' => 'Find laptop repair near you',
            'reach' => array(),
            'note' => '',
        ),
    );
}

function nss_cp_current_key() {
    if ( ! is_page() ) return '';
    $o = get_queried_object();
    if ( ! $o || empty( $o->post_name ) ) return '';
    $p = nss_cp_pages();
    return isset( $p[ $o->post_name ] ) ? $o->post_name : '';
}

add_filter( 'template_include', 'nss_cp_template', 99 );
function nss_cp_template( $template ) {
    if ( isset( $_GET['elementor-preview'] ) || isset( $_GET['nss_classic'] ) || '' === nss_cp_current_key() ) return $template;
    $t = get_stylesheet_directory() . '/templates/city-page.php';
    return file_exists( $t ) ? $t : $template;
}

/* The saved Rank Math values described the old pages, so these always apply. */
add_filter( 'rank_math/frontend/title', 'nss_cp_seo_title', 27 );
function nss_cp_seo_title( $title ) {
    $k = nss_cp_current_key();
    return '' === $k ? $title : nss_cp_pages()[ $k ]['title'];
}
add_filter( 'rank_math/frontend/description', 'nss_cp_seo_description', 27 );
add_filter( 'rank_math/opengraph/facebook/og_description', 'nss_cp_seo_description', 27 );
add_filter( 'rank_math/opengraph/twitter/twitter_description', 'nss_cp_seo_description', 27 );
function nss_cp_seo_description( $desc ) {
    $k = nss_cp_current_key();
    return '' === $k ? $desc : nss_cp_pages()[ $k ]['desc'];
}

/* =====================================================
   FAQS AND SCHEMA (one list for both)
   ===================================================== */
function nss_cp_centre_list( $keys ) {
    $all = nss_sc_centres();
    $out = array();
    foreach ( $keys as $k ) if ( isset( $all[ $k ] ) ) $out[ $k ] = $all[ $k ];
    return $out;
}

function nss_cp_hours_text( $c ) {
    $h = array();
    foreach ( $c['hours'] as $x ) $h[] = str_replace( 'Mon - Sat', 'Monday to Saturday', $x[0] ) . ' ' . nss_sc_time( $x[2] ) . ' to ' . nss_sc_time( $x[3] );
    return implode( ', ', $h );
}

function nss_cp_faqs( $key ) {
    $pg      = nss_cp_pages()[ $key ];
    $centres = nss_cp_centre_list( $pg['centres'] );
    $phone   = nss_pp_facts()['phone_display'];
    $faqs    = array();

    if ( $centres ) {
        $where = array();
        $when  = array();
        foreach ( $centres as $c ) {
            $where[] = $c['name'] . ': ' . $c['street'] . ', ' . $c['locality'] . ' ' . $c['pin'] . ' (' . $c['landmark'] . ')';
            $when[]  = $c['name'] . ': ' . nss_cp_hours_text( $c );
        }
        $faqs[] = array( 'q' => 'Where is the NSS laptop service center in ' . $pg['place'] . '?', 'a' => implode( '. ', $where ) . '.' );
        $faqs[] = array( 'q' => 'What are the opening hours?', 'a' => implode( '. ', $when ) . '.' );
        $faqs[] = array( 'q' => 'Do you pick up laptops from home or office in ' . $pg['place'] . '?', 'a' => 'Yes, you can book doorstep pickup and drop. Send your address and laptop model on WhatsApp or call ' . $phone . ', and we will confirm the time and any charge for your area.' );
    } elseif ( empty( $pg['national'] ) ) {
        $faqs[] = array( 'q' => 'Does NSS have its own service centre in ' . $pg['place'] . '?', 'a' => 'No. In ' . $pg['place'] . ' repairs are handled by an NSS partner service centre. Call or WhatsApp ' . $phone . ' and we will share the address.' );
    } else {
        $faqs[] = array( 'q' => 'Where are the NSS laptop service centres?', 'a' => 'NSS has ' . nss_sc_count() . ' service centres: ' . nss_sc_cities_text() . '. In ' . nss_sc_partner_text() . ', service is provided through NSS partner centres.' );
        $faqs[] = array( 'q' => 'Do you offer doorstep pickup?', 'a' => nss_sc_pickup_answer() );
    }

    $low = nss_cp_lowest();
    $faqs[] = array( 'q' => 'How much does laptop repair cost' . ( empty( $pg['national'] ) ? ' in ' . $pg['place'] : '' ) . '?',
        'a' => ( $low ? 'Starting prices at NSS: ' . $low . '. ' : '' ) . 'The final price depends on your model and is confirmed before any work starts.' );
    $faqs[] = array( 'q' => 'Which laptop brands do you repair?', 'a' => 'HP, Dell, Lenovo, Asus, Acer, MSI, Apple MacBook and Microsoft Surface.' );
    $faqs[] = array( 'q' => 'Is NSS an authorised service centre for these brands?', 'a' => 'No. NSS is an independent laptop service centre and is not affiliated with any laptop brand. If your laptop is still under the maker\'s warranty, contact the maker first.' );
    $faqs[] = array( 'q' => 'How long does a repair take?', 'a' => 'It depends on the fault and whether the part is in stock. We tell you the expected time when we confirm your price.' );
    return $faqs;
}

/* "screen from Rs 2,250, battery from Rs 1,450, ..." from the live listings. */
function nss_cp_lowest() {
    $want = array( 'laptop-screen' => 'screen', 'laptop-battery' => 'battery', 'laptop-keyboard' => 'keyboard', 'laptop-hinge' => 'hinge', 'laptop-motherboard' => 'motherboard' );
    $out  = array();
    foreach ( nss_rt_overview() as $it ) {
        if ( isset( $want[ $it['slug'] ] ) && $it['from'] > 0 ) $out[] = $want[ $it['slug'] ] . ' from ' . html_entity_decode( nss_rc_money( $it['from'] ), ENT_QUOTES, 'UTF-8' );
    }
    return implode( ', ', $out );
}

add_action( 'wp_head', 'nss_cp_schema', 20 );
function nss_cp_schema() {
    $key = nss_cp_current_key();
    if ( '' === $key || isset( $_GET['nss_classic'] ) ) return;
    $pg    = nss_cp_pages()[ $key ];
    $graph = array();
    foreach ( nss_cp_centre_list( $pg['centres'] ) as $k => $c ) $graph[] = nss_sc_entity( $k, $c );
    $area = array();
    foreach ( $pg['areas'] as $a ) $area[] = array( '@type' => empty( $pg['national'] ) ? 'City' : 'Country', 'name' => $a );
    $graph[] = array(
        '@type'       => 'Service',
        '@id'         => home_url( '/' . $key . '/' ) . '#service',
        'name'        => $pg['h1'],
        'serviceType' => 'Laptop repair',
        'url'         => home_url( '/' . $key . '/' ),
        'provider'    => array( '@type' => 'Organization', '@id' => home_url( '/#organization' ), 'name' => 'NSS Laptop Parts', 'url' => home_url( '/' ) ),
        'areaServed'  => $area,
    );
    $graph[] = nss_rt_faq_schema( nss_cp_faqs( $key ) );
    nss_rt_print_schema( $graph );
}

/* The old layout saved its own FAQ / business markup in Rank Math. */
add_filter( 'rank_math/json_ld', 'nss_cp_json_ld', 99 );
function nss_cp_json_ld( $data ) {
    if ( ! is_array( $data ) || isset( $_GET['nss_classic'] ) || '' === nss_cp_current_key() ) return $data;
    foreach ( $data as $k => $e ) {
        $types = is_array( $e ) && isset( $e['@type'] ) ? (array) $e['@type'] : array();
        if ( array_intersect( $types, array( 'FAQPage', 'Service', 'Product', 'LocalBusiness' ) ) && 'publisher' !== $k ) unset( $data[ $k ] );
    }
    return $data;
}

/* =====================================================
   RENDER
   ===================================================== */
function nss_cp_render( $key ) {
    $pages = nss_cp_pages();
    if ( ! isset( $pages[ $key ] ) ) return;
    $pg       = $pages[ $key ];
    $national = ! empty( $pg['national'] );
    $centres  = nss_cp_centre_list( $pg['centres'] );
    $f        = nss_pp_facts();
    $wa       = nss_pp_wa( 'Hi NSS, I need a laptop repair' . ( $national ? '. My city is: ' : ' in ' . $pg['place'] . '. My laptop model and problem: ' ) );
    $phone    = $f['phone_display'];
    $tel      = $f['phone_tel'];
    if ( 1 === count( $centres ) ) {
        $one   = reset( $centres );
        $phone = nss_sc_phone_display( $one['phone'] );
        $tel   = '+91' . $one['phone'];
    }
    ?>
    <div class="nss-page-content nss-rc nss-sc nss-cp">
        <section class="nss-rc-hero">
            <div class="nss-wrap">
                <nav class="nss-crumbs" aria-label="Breadcrumb">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span>
                    <?php if ( ! $national ) : ?><a href="<?php echo esc_url( nss_sc_url() ); ?>">Service centres</a><span aria-hidden="true">/</span><?php endif; ?>
                    <span aria-current="page"><?php echo esc_html( $pg['crumb'] ); ?></span>
                </nav>
                <div class="nss-rc-hero__grid">
                    <div>
                        <h1 class="nss-rc-h1"><?php echo esc_html( $pg['h1'] ); ?></h1>
                        <p class="nss-lead"><?php echo esc_html( $pg['lead'] ); ?></p>
                        <p class="nss-proof">
                            <span class="nss-proof__rating"><?php echo nss_pp_icon( 'star' ); ?> <?php echo esc_html( $f['rating'] ); ?></span>
                            <span>Google rating from <?php echo esc_html( $f['reviews'] ); ?> reviews</span>
                            <span class="nss-dot" aria-hidden="true"></span>
                            <span><?php echo esc_html( $f['customers'] ); ?> customers since <?php echo (int) $f['since']; ?></span>
                        </p>
                        <div class="nss-rc-cta">
                            <a class="nss-btn nss-btn--wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Book a repair</a>
                            <a class="nss-btn nss-btn--line" href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo nss_pp_icon( 'phone' ); ?> <?php echo esc_html( $phone ); ?></a>
                        </div>
                    </div>
                    <ul class="nss-rc-facts">
                        <li><?php echo nss_pp_icon( 'quote' ); ?><span><strong>Price confirmed first.</strong> Nothing is repaired without your approval.</span></li>
                        <li><?php echo nss_pp_icon( 'tool' ); ?><span><strong>All major brands:</strong> HP, Dell, Lenovo, Asus, Acer, MSI, MacBook and Microsoft Surface.</span></li>
                        <?php if ( $centres ) : ?>
                        <li><?php echo nss_pp_icon( 'pin' ); ?><span><strong><?php echo 1 === count( $centres ) ? 'NSS service centre' : count( $centres ) . ' NSS service centres'; ?></strong> in <?php echo esc_html( 1 === count( $centres ) ? $pg['place'] : implode( ', ', array_slice( $pg['areas'], 0, -1 ) ) . ' and ' . $pg['areas'][ count( $pg['areas'] ) - 1 ] ); ?>, no appointment needed.</span></li>
                        <?php elseif ( $national ) : ?>
                        <li><?php echo nss_pp_icon( 'pin' ); ?><span><strong><?php echo nss_sc_link(); ?></strong>, plus partner centres in <?php echo count( nss_sc_partner_cities() ); ?> more cities.</span></li>
                        <?php else : ?>
                        <li><?php echo nss_pp_icon( 'pin' ); ?><span><strong>Partner service centre.</strong> Contact us first for the address.</span></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </section>

        <?php if ( $centres ) : ?>
        <section class="nss-section">
            <div class="nss-wrap">
                <h2 class="nss-h2"><?php echo 1 === count( $centres ) ? 'NSS laptop service center in ' : 'NSS laptop service centers in '; ?><?php echo esc_html( $pg['place'] ); ?></h2>
                <div class="nss-sc-grid"><?php foreach ( $centres as $k => $c ) nss_sc_card( $k, $c ); ?></div>
            </div>
        </section>
        <?php endif; ?>

        <?php if ( ! $national ) : ?>
        <section class="nss-section nss-section--tint">
            <div class="nss-wrap nss-wrap--narrow nss-cat-guide">
                <h2><?php echo esc_html( $pg['reach_h'] ); ?></h2>
                <?php foreach ( $pg['reach'] as $k => $text ) : if ( ! isset( $centres[ $k ] ) ) continue; ?>
                <?php if ( count( $centres ) > 1 ) : ?><h3><?php echo esc_html( $centres[ $k ]['city'] . ' (' . $centres[ $k ]['area'] . ')' ); ?></h3><?php endif; ?>
                <p><?php echo esc_html( $text ); ?></p>
                <?php endforeach; ?>
                <?php if ( '' !== $pg['note'] ) : ?><p><?php echo esc_html( $pg['note'] ); ?></p><?php endif; ?>
            </div>
        </section>
        <?php else : ?>
        <section class="nss-section nss-section--tint">
            <div class="nss-wrap nss-sc-more">
                <div>
                    <h2 class="nss-h2"><?php echo esc_html( $pg['reach_h'] ); ?></h2>
                    <p>Our own service centres:</p>
                    <div class="nss-rc-chips"><?php foreach ( nss_sc_centres() as $k => $c ) : ?><a href="<?php echo esc_url( nss_sc_url( $k ) ); ?>"><?php echo esc_html( preg_replace( '/^NSS\s+/', '', $c['name'] ) ); ?></a><?php endforeach; ?></div>
                </div>
                <div>
                    <h2 class="nss-h2">Laptop repair by city</h2>
                    <p>Addresses, directions and booking for:</p>
                    <div class="nss-rc-chips"><?php foreach ( $pages as $slug => $p ) : if ( ! empty( $p['national'] ) ) continue; ?><a href="<?php echo esc_url( home_url( '/' . $slug . '/' ) ); ?>"><?php echo esc_html( $p['place'] ); ?></a><?php endforeach; ?></div>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <?php nss_rt_render_overview( $national ? 'Laptop repair prices' : 'Laptop repair prices in ' . $pg['place'], 'Lowest starting price across all brands. Tap a repair to see the price for your brand.' ); ?>

        <?php nss_rt_render_steps(); ?>

        <section class="nss-section">
            <div class="nss-wrap">
                <h2 class="nss-h2">Repair prices by brand</h2>
                <div class="nss-rc-chips">
                    <?php foreach ( nss_rc_brands() as $k => $b ) : ?><a href="<?php echo esc_url( nss_rc_url( $k ) ); ?>"><?php echo esc_html( $b['label'] ); ?></a><?php endforeach; ?>
                    <a href="<?php echo esc_url( nss_rc_url( 'hub' ) ); ?>" class="is-all">All brands &rarr;</a>
                </div>
            </div>
        </section>

        <?php nss_rt_render_faqs( $national ? 'Laptop repair service: questions' : 'Laptop repair in ' . $pg['place'] . ': questions', nss_cp_faqs( $key ) ); ?>

        <?php if ( ! $national ) : ?>
        <section class="nss-section nss-section--tint">
            <div class="nss-wrap">
                <h2 class="nss-h2">Laptop repair in other cities</h2>
                <div class="nss-rc-chips">
                    <?php foreach ( $pages as $slug => $p ) : if ( $slug === $key || ! empty( $p['national'] ) ) continue; ?><a href="<?php echo esc_url( home_url( '/' . $slug . '/' ) ); ?>"><?php echo esc_html( $p['place'] ); ?></a><?php endforeach; ?>
                    <a href="<?php echo esc_url( nss_sc_url() ); ?>" class="is-all">All service centres &rarr;</a>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <?php nss_render_final_cta( array( 'type' => 'service', 'wa' => $wa, 'tel' => 'tel:' . $f['phone_tel'] ) ); ?>
    </div>
    <?php
}
