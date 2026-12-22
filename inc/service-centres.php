<?php
/**
 * NSS Laptop Parts - Service centres
 *
 * Single source of truth for NSS walk-in service centres, partner cities
 * and doorstep-only cities. Data taken from nsslaptopservicecenter.com
 * /location/ pages on 2026-11-15 and confirmed by NSS.
 *
 * Renders the "NSS Laptop Service Centres" page at /laptop-service-centres/
 * (created automatically once) with one LocalBusiness JSON-LD entity per
 * centre.
 *
 * PHP 7.4 compatible. ASCII quotes only.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =====================================================
   DATA
   ===================================================== */
function nss_sc_slug() {
    return 'laptop-service-centres';
}

function nss_sc_url( $anchor = '' ) {
    return home_url( '/' . nss_sc_slug() . '/' ) . ( $anchor ? '#' . $anchor : '' );
}

/* hours: list of array( days label, schema days, opens, closes ) */
function nss_sc_centres() {
    $std = array(
        array( 'Mon - Sat', array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ), '10:00', '20:00' ),
        array( 'Sunday', array( 'Sunday' ), '11:00', '17:00' ),
    );
    $ncr7 = array(
        array( 'Mon - Sat', array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ), '10:00', '19:00' ),
        array( 'Sunday', array( 'Sunday' ), '11:00', '17:00' ),
    );
    return array(
        'delhi' => array(
            'name' => 'NSS Delhi (Head Office)', 'city' => 'Delhi', 'area' => 'Uttam Nagar', 'region' => 'Delhi NCR', 'state' => 'Delhi',
            'street' => 'A-357, Ground Floor, Gulab Bagh, Uttam Nagar', 'locality' => 'New Delhi', 'pin' => '110059',
            'landmark' => 'Near Nawada Metro Station Gate No. 3', 'phone' => '9711308884', 'hours' => $ncr7, 'head' => true,
        ),
        'gurugram' => array(
            'name' => 'NSS Gurugram', 'city' => 'Gurugram', 'area' => 'Sikanderpur, DLF Phase 1', 'region' => 'Delhi NCR', 'state' => 'Haryana',
            'street' => 'Shop No 2, Ground Floor, Vashisht Complex, Mehrauli-Gurgaon Rd, Sikanderpur Market, DLF Phase 1, Sector 26', 'locality' => 'Gurugram', 'pin' => '122002',
            'landmark' => 'Sikanderpur Market', 'phone' => '7838499542', 'hours' => $ncr7,
        ),
        'noida' => array(
            'name' => 'NSS Noida', 'city' => 'Noida', 'area' => 'Sector 51', 'region' => 'Delhi NCR', 'state' => 'Uttar Pradesh',
            'street' => 'First Floor, Shop No 3, VDS Market, Street No. 7, Sector 51', 'locality' => 'Noida', 'pin' => '201303',
            'landmark' => 'Near Metro Station Road', 'phone' => '9711373851', 'hours' => $std,
        ),
        'dadar' => array(
            'name' => 'NSS Mumbai - Dadar', 'city' => 'Mumbai', 'area' => 'Dadar West', 'region' => 'Mumbai', 'state' => 'Maharashtra',
            'street' => 'Office No 5, Moshin Building, R K Vaidya Road, Dadar West', 'locality' => 'Mumbai', 'pin' => '400028',
            'landmark' => 'Near Plaza Cinema', 'phone' => '9711308600', 'hours' => $std,
        ),
        'thane' => array(
            'name' => 'NSS Thane', 'city' => 'Thane', 'area' => 'Thane West', 'region' => 'Mumbai', 'state' => 'Maharashtra',
            'street' => 'Office No 1, 1st Floor, Imperial Heights, Khartan Road, Thane West', 'locality' => 'Thane', 'pin' => '400601',
            'landmark' => 'Opp. Dadoji Kondev Stadium', 'phone' => '8454869184', 'hours' => $std,
        ),
        'navi-mumbai' => array(
            'name' => 'NSS Navi Mumbai - Vashi', 'city' => 'Navi Mumbai', 'area' => 'Vashi', 'region' => 'Mumbai', 'state' => 'Maharashtra',
            'street' => 'Ground Floor, Real Tech Park, Shop No. 27, Sector 30A, Vashi', 'locality' => 'Navi Mumbai', 'pin' => '400703',
            'landmark' => 'Real Tech Park, Sector 30A', 'phone' => '8454869184', 'hours' => $std,
        ),
        'pune' => array(
            'name' => 'NSS Pune - Wakad', 'city' => 'Pune', 'area' => 'Wakad', 'region' => 'Pune', 'state' => 'Maharashtra',
            'street' => 'Office No. 109, 1st Floor, ANP Landmark, Wakad', 'locality' => 'Pune', 'pin' => '411057',
            'landmark' => 'Near Bhumkar Chowk', 'phone' => '9711308600',
            'hours' => array(
                array( 'Mon - Sat', array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ), '10:00', '21:00' ),
                array( 'Sunday', array( 'Sunday' ), '10:30', '17:00' ),
            ),
        ),
        'vadodara' => array(
            'name' => 'NSS Vadodara', 'city' => 'Vadodara', 'area' => 'Alkapuri', 'region' => 'Gujarat', 'state' => 'Gujarat',
            'street' => 'F1/105B, Kashivishveshwar Complex, Jetalpur Road, Kashivishweshwar Township, Alkapuri', 'locality' => 'Vadodara', 'pin' => '390007',
            'landmark' => 'Jetalpur Road, Alkapuri', 'phone' => '8818844247', 'hours' => $std,
        ),
        'indore' => array(
            'name' => 'NSS Indore', 'city' => 'Indore', 'area' => 'Film Colony', 'region' => 'Madhya Pradesh', 'state' => 'Madhya Pradesh',
            'street' => 'Yashwant Plaza, M113, Railway Station Road, Patel Bridge, Film Colony', 'locality' => 'Indore', 'pin' => '452001',
            'landmark' => 'Near Regal Circle', 'phone' => '9711308500', 'hours' => $std,
        ),
    );
}

/* Cities served through NSS partner centres (no NSS-owned centre). */
function nss_sc_partner_cities() {
    return array( 'Bangalore', 'Hyderabad', 'Chennai', 'Kolkata', 'Jaipur', 'Kota', 'Lucknow', 'Bhopal', 'Visakhapatnam', 'Dehradun', 'Bhubaneswar', 'Prayagraj', 'Patna' );
}

/* Doorstep service only, handled from the nearest NSS centre. */
function nss_sc_doorstep_cities() {
    return array( 'Ghaziabad' => 'Noida', 'Faridabad' => 'Delhi', 'Greater Noida' => 'Noida', 'Ahmedabad' => 'Vadodara' );
}

function nss_sc_count() {
    return count( nss_sc_centres() );
}

/* "Delhi NCR, Mumbai, Pune, Gujarat and Madhya Pradesh" style region list */
function nss_sc_regions_text() {
    $r = array();
    foreach ( nss_sc_centres() as $c ) {
        $label = 'Gujarat' === $c['region'] ? 'Vadodara' : ( 'Madhya Pradesh' === $c['region'] ? 'Indore' : $c['region'] );
        $r[ $label ] = true;
    }
    $r = array_keys( $r );
    $last = array_pop( $r );
    return implode( ', ', $r ) . ' and ' . $last;
}

/* "Delhi, Gurugram, Noida, Mumbai (Dadar), Thane, Navi Mumbai, Pune, Vadodara and Indore" */
function nss_sc_cities_text() {
    $out = array();
    foreach ( nss_sc_centres() as $c ) {
        $out[] = 'Mumbai' === $c['city'] ? 'Mumbai (' . $c['area'] . ')' : $c['city'];
    }
    $last = array_pop( $out );
    return implode( ', ', $out ) . ' and ' . $last;
}

function nss_sc_partner_text() {
    $p = nss_sc_partner_cities();
    $last = array_pop( $p );
    return implode( ', ', $p ) . ' and ' . $last;
}

/* Linked phrase: "9 NSS service centres" */
function nss_sc_link( $text = '' ) {
    if ( '' === $text ) $text = nss_sc_count() . ' NSS service centres';
    return '<a href="' . esc_url( nss_sc_url() ) . '">' . esc_html( $text ) . '</a>';
}

/* FAQ answer used on product, repair-cost and service-centre pages. */
function nss_sc_pickup_answer() {
    return 'Yes. You can book doorstep pickup and drop, or walk in at our service centres in ' . nss_sc_cities_text() . '. In '
        . nss_sc_partner_text() . ', service is provided through NSS partner centres.';
}

function nss_sc_maps_url( $c ) {
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( 'NSS Laptop Service Center, ' . $c['street'] . ', ' . $c['locality'] . ' ' . $c['pin'] );
}

function nss_sc_phone_display( $p ) {
    return '+91 ' . substr( $p, 0, 5 ) . ' ' . substr( $p, 5 );
}

function nss_sc_time( $t ) {
    list( $h, $m ) = array_map( 'intval', explode( ':', $t ) );
    $ap = $h >= 12 ? 'PM' : 'AM';
    $h12 = $h % 12 ? $h % 12 : 12;
    return $h12 . ( $m ? ':' . str_pad( (string) $m, 2, '0', STR_PAD_LEFT ) : '' ) . ' ' . $ap;
}

/* =====================================================
   PAGE: create once, route to template
   ===================================================== */
add_action( 'init', 'nss_sc_create_page', 32 );
function nss_sc_create_page() {
    if ( (int) get_option( 'nss_sc_page_v', 0 ) >= 1 ) return;
    update_option( 'nss_sc_page_v', 1 );
    if ( get_page_by_path( nss_sc_slug(), OBJECT, 'page' ) ) return;
    $id = wp_insert_post( array(
        'post_type'    => 'page',
        'post_status'  => 'publish',
        'post_title'   => 'NSS Laptop Service Centres',
        'post_name'    => nss_sc_slug(),
        'post_content' => '[nss_service_centres]',
    ), true );
    if ( is_wp_error( $id ) ) return;
    update_post_meta( $id, 'rank_math_title', 'NSS Laptop Service Centres: Addresses, Timings & Phone %sep% %sitename%' );
    update_post_meta( $id, 'rank_math_description', 'Walk in at ' . nss_sc_count() . ' NSS laptop service centres in Delhi, Gurugram, Noida, Mumbai, Thane, Navi Mumbai, Pune, Vadodara and Indore. Addresses, timings, phone and directions.' );
}

function nss_sc_is_page() {
    if ( ! is_page() ) return false;
    $o = get_queried_object();
    return $o && ! empty( $o->post_name ) && nss_sc_slug() === $o->post_name;
}

add_filter( 'template_include', 'nss_sc_template', 99 );
function nss_sc_template( $template ) {
    if ( isset( $_GET['elementor-preview'] ) || ! nss_sc_is_page() ) return $template;
    $t = get_stylesheet_directory() . '/templates/service-centres.php';
    return file_exists( $t ) ? $t : $template;
}

add_shortcode( 'nss_service_centres', 'nss_sc_shortcode' );
function nss_sc_shortcode() {
    ob_start();
    nss_sc_render();
    return ob_get_clean();
}

/* Schema for one centre. The @id is the same on every page that lists it. */
function nss_sc_entity( $key, $c ) {
    $hours = array();
    foreach ( $c['hours'] as $h ) {
        $hours[] = array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $h[1], 'opens' => $h[2], 'closes' => $h[3] );
    }
    return array(
        '@type'      => 'ComputerStore',
        '@id'        => nss_sc_url( $key ),
        'name'       => 'NSS Laptop Service Center ' . $c['city'] . ( 'Mumbai' === $c['city'] ? ' (' . $c['area'] . ')' : '' ),
        'url'        => nss_sc_url( $key ),
        'telephone'  => '+91' . $c['phone'],
        'address'    => array(
            '@type'           => 'PostalAddress',
            'streetAddress'   => $c['street'],
            'addressLocality' => $c['locality'],
            'addressRegion'   => $c['state'],
            'postalCode'      => $c['pin'],
            'addressCountry'  => 'IN',
        ),
        'openingHoursSpecification' => $hours,
        'parentOrganization' => array( '@id' => home_url( '/#organization' ) ),
    );
}

/* One LocalBusiness entity per centre, on the service-centres page only. */
add_action( 'wp_head', 'nss_sc_schema', 20 );
function nss_sc_schema() {
    if ( ! nss_sc_is_page() ) return;
    $graph = array();
    foreach ( nss_sc_centres() as $key => $c ) $graph[] = nss_sc_entity( $key, $c );
    echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}

/* =====================================================
   RENDER
   ===================================================== */
/* Address card. Shared with the city pages. */
function nss_sc_card( $key, $c ) {
    ?>
                        <article class="nss-sc-card" id="<?php echo esc_attr( $key ); ?>">
                            <header>
                                <h3><?php echo esc_html( $c['name'] ); ?></h3>
                                <?php if ( ! empty( $c['head'] ) ) : ?><span class="nss-sc-tag">Head office</span><?php endif; ?>
                            </header>
                            <p class="nss-sc-addr"><?php echo nss_pp_icon( 'pin' ); ?><span><?php echo esc_html( $c['street'] . ', ' . $c['locality'] . ' - ' . $c['pin'] ); ?><small><?php echo esc_html( $c['landmark'] ); ?></small></span></p>
                            <div class="nss-sc-hours">
                                <?php foreach ( $c['hours'] as $h ) : ?>
                                <span><strong><?php echo esc_html( $h[0] ); ?></strong> <?php echo esc_html( nss_sc_time( $h[2] ) . ' - ' . nss_sc_time( $h[3] ) ); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div class="nss-sc-actions">
                                <a class="nss-btn nss-btn--line" href="tel:+91<?php echo esc_attr( $c['phone'] ); ?>"><?php echo nss_pp_icon( 'phone' ); ?> <?php echo esc_html( nss_sc_phone_display( $c['phone'] ) ); ?></a>
                                <a class="nss-btn nss-btn--line" href="<?php echo esc_url( nss_sc_maps_url( $c ) ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_icon( 'pin' ); ?> Directions</a>
                            </div>
                        </article>
    <?php
}

function nss_sc_render() {
    $f  = function_exists( 'nss_pp_facts' ) ? nss_pp_facts() : array( 'wa' => '919711308884' );
    $wa = 'https://wa.me/' . $f['wa'] . '?text=' . rawurlencode( 'Hi NSS, I want to book a laptop repair. My city is: ' );
    $regions = array();
    foreach ( nss_sc_centres() as $key => $c ) $regions[ $c['region'] ][ $key ] = $c;
    ?>
    <div class="nss-page-content nss-rc nss-sc">
        <section class="nss-rc-hero">
            <div class="nss-wrap">
                <nav class="nss-crumbs" aria-label="Breadcrumb">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span>
                    <span aria-current="page">Service centres</span>
                </nav>
                <h1 class="nss-rc-h1">NSS Laptop Service Centres</h1>
                <p class="nss-lead">Walk in at any of our <?php echo (int) nss_sc_count(); ?> service centres in <?php echo esc_html( nss_sc_cities_text() ); ?>, or book doorstep pickup and drop. We also serve <?php echo count( nss_sc_partner_cities() ); ?> more cities through NSS partner centres.</p>
                <nav class="nss-cat-chips" aria-label="Jump to region">
                    <?php foreach ( $regions as $region => $list ) : ?>
                    <a href="#<?php echo esc_attr( sanitize_title( $region ) ); ?>"><?php echo esc_html( $region ); ?> <span>(<?php echo count( $list ); ?>)</span></a>
                    <?php endforeach; ?>
                    <a href="#partners">Partner cities</a>
                </nav>
            </div>
        </section>

        <section class="nss-section">
            <div class="nss-wrap">
                <?php foreach ( $regions as $region => $list ) : ?>
                <div class="nss-sc-region" id="<?php echo esc_attr( sanitize_title( $region ) ); ?>">
                    <h2 class="nss-h2"><?php echo esc_html( $region ); ?></h2>
                    <div class="nss-sc-grid">
                        <?php foreach ( $list as $key => $c ) : ?>
                        <?php nss_sc_card( $key, $c ); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="nss-section nss-section--tint" id="partners">
            <div class="nss-wrap nss-sc-more">
                <div>
                    <h2 class="nss-h2">Partner service cities</h2>
                    <p>In these cities, laptop repairs are handled through NSS partner centres. Message us with your city and laptop model and we'll arrange the repair.</p>
                    <ul class="nss-sc-cities">
                        <?php foreach ( nss_sc_partner_cities() as $city ) : ?><li><?php echo esc_html( $city ); ?></li><?php endforeach; ?>
                    </ul>
                </div>
                <div>
                    <h2 class="nss-h2">Doorstep service only</h2>
                    <p>No walk-in centre yet. We offer doorstep pickup and drop from our nearest centre.</p>
                    <ul class="nss-sc-cities">
                        <?php foreach ( nss_sc_doorstep_cities() as $city => $from ) : ?><li><?php echo esc_html( $city ); ?> <small>from <?php echo esc_html( $from ); ?></small></li><?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </section>

        <section class="nss-section" id="nss-faq">
            <div class="nss-wrap nss-wrap--narrow">
                <h2 class="nss-h2">Questions</h2>
                <div class="nss-faq-list">
                    <details class="nss-faq-item" open><summary>Do I need an appointment to walk in?</summary><p>No. You can walk in during opening hours. Calling the centre first helps us check parts availability for your model.</p></details>
                    <details class="nss-faq-item"><summary>Do you offer doorstep pickup?</summary><p><?php echo esc_html( nss_sc_pickup_answer() ); ?></p></details>
                    <details class="nss-faq-item"><summary>Which centre is the head office?</summary><p>Our head office is in Uttam Nagar, New Delhi, near Nawada Metro Station Gate No. 3.</p></details>
                    <details class="nss-faq-item"><summary>My city is not listed. Can you still help?</summary><p>Message us on WhatsApp with your city and laptop model, and we will tell you the nearest option.</p></details>
                </div>
            </div>
        </section>

        <?php if ( function_exists( 'nss_render_final_cta' ) ) nss_render_final_cta( array( 'type' => 'service', 'wa' => $wa, 'tel' => 'tel:' . ( isset( $f['phone_tel'] ) ? $f['phone_tel'] : '+919711308884' ) ) ); ?>
    </div>
    <?php
}
