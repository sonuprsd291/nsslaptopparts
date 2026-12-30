<?php
/**
 * NSS Laptop Parts - Laptop Parts category pages + on-page SEO panel
 *
 * Front end: every product category in the "Laptop Parts" tree is rendered
 * with templates/product-category.php (compact header, sub-category chips,
 * brand filter + sort, product cards, buying guide, FAQs).
 *
 * Admin: Products > Categories > Edit shows an "NSS on-page SEO" panel
 * with H1, intro, buying-guide content and FAQs, plus a live SEO checklist
 * that reads the Rank Math title / description / focus keyword of the
 * same category. Empty fields fall back to sensible defaults below.
 *
 * PHP 7.4 compatible.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function nss_cat_root_slug() {
    return 'laptop-parts';
}

/* Category trees that use this template. */
function nss_cat_root_slugs() {
    return array( 'laptop-parts', 'refurbished-laptops', 'macbook-spare-parts', 'monitors', 'electronic' );
}

/* The root term (one of nss_cat_root_slugs) a term belongs to, or null. */
function nss_cat_root_for( $term ) {
    if ( ! $term || empty( $term->term_id ) ) return null;
    foreach ( nss_cat_root_slugs() as $slug ) {
        $root = get_term_by( 'slug', $slug, 'product_cat' );
        if ( ! $root || is_wp_error( $root ) ) continue;
        if ( (int) $root->term_id === (int) $term->term_id || term_is_ancestor_of( $root, $term, 'product_cat' ) ) return $root;
    }
    return null;
}

function nss_cat_is_refurb( $term ) {
    $r = nss_cat_root_for( $term );
    return $r && 'refurbished-laptops' === $r->slug;
}

/* =====================================================
   WHICH CATEGORIES USE THE NEW TEMPLATE
   ===================================================== */
function nss_cat_in_tree( $term ) {
    if ( ! $term || empty( $term->term_id ) || 'product_cat' !== $term->taxonomy ) return false;
    return null !== nss_cat_root_for( $term );
}

function nss_cat_current_term() {
    if ( ! function_exists( 'is_product_category' ) || ! is_product_category() ) return null;
    $t = get_queried_object();
    return nss_cat_in_tree( $t ) ? $t : null;
}

add_filter( 'template_include', 'nss_cat_template', 99 );
function nss_cat_template( $template ) {
    if ( isset( $_GET['elementor-preview'] ) || isset( $_GET['nss_classic'] ) ) return $template;
    if ( ! nss_cat_current_term() ) return $template;
    $t = get_stylesheet_directory() . '/templates/product-category.php';
    return file_exists( $t ) ? $t : $template;
}

/* =====================================================
   DEFAULT CONTENT (used when the admin fields are empty)
   ===================================================== */
function nss_cat_defaults() {
    $common_faq = array(
        array( 'q' => 'Is delivery free?', 'a' => 'Yes. Delivery is free across India.' ),
        array( 'q' => 'Can I pay Cash on Delivery?', 'a' => 'No. We take prepaid orders only: pay online by UPI, card or netbanking. Not sure the part fits? Talk to our support team on WhatsApp or by phone first, then place your order.' ),
        array( 'q' => 'Can I return a part?', 'a' => 'Yes. Contact us within 7 days of delivery on WhatsApp or by phone and we will help you arrange the return.' ),
    );
    return array(
        'laptop-parts' => array(
            'intro' => 'Spare parts for HP, Dell, Lenovo, Asus, Acer, Apple, Microsoft Surface and MSI laptops: screens, keyboards, batteries, chargers, motherboards and body parts. Not sure which part fits? Send your laptop model number and we will check before you order.',
            'guide' => '<h2>Buying laptop parts online: what to check</h2>'
                . '<p>Laptop parts are matched by <strong>model number and part number</strong>, not just brand or series. Two laptops from the same series can need different screens, batteries or keyboards.</p>'
                . '<h3>Find your laptop model number</h3><ul><li>Check the sticker under the laptop for "Model", "P/N" or "Product No.". On older laptops it can be under the battery.</li><li>In Windows, press Windows + R, type <code>msinfo32</code> and press Enter. Note the System Model and System SKU.</li><li>The part you are replacing usually has its own part number printed on a label.</li></ul>'
                . '<h3>Original or compatible?</h3><p>Original (OEM) parts are made for your laptop brand. Compatible parts are made to the same specification by other manufacturers and usually cost less. Ask us which options are available for your model.</p>',
            'faqs' => array_merge( array(
                array( 'q' => 'How do I know a part will fit my laptop?', 'a' => 'Send your laptop model number (from the sticker under the laptop) on WhatsApp and we will confirm the right part before you order.' ),
            ), $common_faq, array(
                array( 'q' => 'Can you fit the part for me?', 'a' => ( function_exists( 'nss_sc_count' ) ? 'Yes. NSS has ' . nss_sc_count() . ' service centres in ' . nss_sc_regions_text() . ', plus partner centres in ' . count( nss_sc_partner_cities() ) . ' more cities.' : 'Yes.' ) . ' Ask us about installation when you order.' ),
            ) ),
        ),
        'refurbished-laptops' => array(
            'intro' => 'Refurbished business laptops from HP, Dell, Lenovo, Apple and Microsoft at a fraction of the new price. Tell us your budget and what you need it for, and we will suggest the right laptop.',
            'guide' => '<h2>Buying a refurbished laptop: what to check</h2>'
                . '<p>A refurbished laptop is a used machine that has been checked, cleaned and prepared for resale. Business models like the Dell Latitude, HP EliteBook and Lenovo ThinkPad are built to last, which makes them good value second time round.</p>'
                . '<h3>Choose by what you will use it for</h3><ul><li><strong>Office work, browsing and classes:</strong> Intel Core i3 or i5, 8 GB RAM and an SSD are enough.</li><li><strong>Heavier multitasking or design work:</strong> Core i5 or i7, 16 GB RAM and a 512 GB SSD or more.</li><li><strong>Battery life and weight:</strong> check the screen size and the generation of the processor; newer generations use less power.</li></ul>'
                . '<h3>What to ask before you buy</h3><p>Ask about the battery health, the warranty period and what is included in the box. Send us your questions on WhatsApp before you order.</p>',
            'faqs' => array_merge( array(
                array( 'q' => 'Which refurbished laptop should I buy?', 'a' => 'Tell us your budget and what you will use the laptop for on WhatsApp, and we will suggest models that fit.' ),
                array( 'q' => 'Is there a warranty on refurbished laptops?', 'a' => 'Yes. The warranty depends on the laptop and is shown on each product page. Ask us if you need it confirmed before you order.' ),
            ), $common_faq ),
        ),
        'macbook-spare-parts' => array(
            'intro' => 'Replacement parts for MacBook Air and MacBook Pro: screens, batteries, keyboards, chargers and logic boards. MacBook parts are matched by the A-number on the bottom case, so check it before you order.',
            'guide' => '<h2>Buying MacBook parts: what to check</h2>'
                . '<p>MacBook parts are matched by the <strong>model number (A-number)</strong> printed on the bottom case, for example A1466 or A2337, and by the year. The same MacBook name can cover several A-numbers with different parts.</p>'
                . '<h3>Find your MacBook model</h3><ul><li>Read the small print on the bottom case: the A-number starts with "Model A".</li><li>On the Mac, open Apple menu > About This Mac to see the model name and year.</li></ul>'
                . '<h3>Original or compatible?</h3><p>Original parts are made for Apple. Compatible parts are made to the same specification by other manufacturers and usually cost less. Ask us which options are available for your model.</p>',
            'faqs' => array_merge( array(
                array( 'q' => 'How do I know a part fits my MacBook?', 'a' => 'Send the A-number from the bottom case on WhatsApp and we will confirm the right part before you order.' ),
            ), $common_faq ),
        ),
        'laptop-screens' => array(
            'intro' => 'Replacement LCD and LED laptop screens and display assemblies. Screens differ by size, resolution, connector, refresh rate and touch support, so check your screen\'s part number before ordering.',
            'guide' => '<h2>How to choose the right laptop screen</h2>'
                . '<ul><li><strong>Size:</strong> measured diagonally, for example 14" or 15.6".</li><li><strong>Resolution:</strong> HD (1366 x 768) or Full HD (1920 x 1080) and higher. Fit the same resolution your laptop supports.</li><li><strong>Connector:</strong> usually 30-pin or 40-pin eDP. The connector position and pin count must match.</li><li><strong>Refresh rate:</strong> standard 60 Hz, or 120/144 Hz on many gaming laptops.</li><li><strong>Touch:</strong> touch and non-touch panels are not interchangeable.</li><li><strong>Finish:</strong> matte (anti-glare) or glossy.</li></ul>'
                . '<h3>Find your screen part number</h3><p>The exact part number is printed on a label on the back of the panel. If you cannot open the laptop, send us your laptop model number and we will check which screens fit.</p>',
            'faqs' => array_merge( array(
                array( 'q' => 'Will this screen fit my laptop?', 'a' => 'It depends on size, resolution, connector and mounting. Send your laptop model number or the screen part number on WhatsApp and we will confirm before you order.' ),
                array( 'q' => 'Can I fit a Full HD screen in place of an HD screen?', 'a' => 'Sometimes, but not always. The connector and the laptop\'s display cable must support it. Ask us with your model number.' ),
            ), $common_faq ),
        ),
        'laptop-keyboards' => array(
            'intro' => 'Replacement keyboards for popular laptop models, backlit and non-backlit. Layout, backlight and frame type can differ between models in the same series, so match your exact model.',
            'guide' => '<h2>How to choose the right laptop keyboard</h2>'
                . '<ul><li><strong>Layout:</strong> US layout (wide Enter key) or UK layout (tall Enter key).</li><li><strong>Backlight:</strong> a backlit keyboard needs a laptop with a backlight connector.</li><li><strong>With or without palmrest:</strong> on many newer laptops the keyboard is fixed to the palmrest, so the whole top case is replaced.</li><li><strong>Part number:</strong> printed on a sticker on the back of the keyboard.</li></ul>',
            'faqs' => array_merge( array(
                array( 'q' => 'Will this keyboard fit my laptop?', 'a' => 'Send your laptop model number on WhatsApp and we will confirm the right keyboard, including layout and backlight, before you order.' ),
                array( 'q' => 'Can a single key be replaced?', 'a' => 'Often the whole keyboard is replaced, but ask us with your model number and the key that is damaged.' ),
            ), $common_faq ),
        ),
        'laptop-batteries' => array(
            'intro' => 'Replacement laptop batteries matched by battery model number, voltage and capacity. The battery model code is printed on the battery label.',
            'guide' => '<h2>How to choose the right laptop battery</h2>'
                . '<ul><li><strong>Battery model code:</strong> printed on the battery label. This is the most reliable way to match.</li><li><strong>Voltage:</strong> must match your original battery.</li><li><strong>Capacity (Wh or mAh):</strong> equal or higher capacity gives equal or longer run time.</li><li><strong>Internal or removable:</strong> many newer laptops have an internal battery that is fitted inside the case.</li></ul>'
                . '<h3>Safety</h3><p>If your battery is swollen or the case is lifting, stop using the laptop and unplug it. Contact us for a replacement.</p>',
            'faqs' => array_merge( array(
                array( 'q' => 'Which battery fits my laptop?', 'a' => 'Match the model code on your battery label, or send us your laptop model number on WhatsApp and we will confirm.' ),
                array( 'q' => 'My battery is swollen. What should I do?', 'a' => 'Stop using the laptop, unplug it and keep it away from heat. Contact us for a replacement.' ),
            ), $common_faq ),
        ),
        'laptop-chargers-adapters' => array(
            'intro' => 'Laptop chargers and power adapters by wattage and connector, including USB Type-C. Match the voltage and connector of your original charger.',
            'guide' => '<h2>How to choose the right laptop charger</h2>'
                . '<ul><li><strong>Voltage:</strong> must match, commonly 19 V, 19.5 V or 20 V. It is printed on your old charger and under the laptop.</li><li><strong>Wattage:</strong> use the same or higher wattage (for example 45 W, 65 W or 90 W). A lower wattage charger may charge slowly or not at all.</li><li><strong>Connector:</strong> barrel size (for example 4.5 mm or 7.4 mm) or USB Type-C.</li><li><strong>Type-C:</strong> the laptop must support USB-C Power Delivery charging.</li></ul>',
            'faqs' => array_merge( array(
                array( 'q' => 'Can I use a higher wattage charger?', 'a' => 'Yes, if the voltage and connector match. The laptop only draws the power it needs.' ),
                array( 'q' => 'Which charger fits my laptop?', 'a' => 'Check the voltage, wattage and tip on your old charger, or send us your laptop model number on WhatsApp.' ),
            ), $common_faq ),
        ),
        'laptop-motherboards' => array(
            'intro' => 'Replacement laptop motherboards matched by board part number, processor and graphics configuration. Often a board can be repaired instead of replaced; ask us first.',
            'guide' => '<h2>Before you buy a laptop motherboard</h2>'
                . '<ul><li><strong>Board part number:</strong> printed on the board. The same laptop model can use boards with different processors or graphics.</li><li><strong>Processor and graphics:</strong> must match the configuration you need.</li><li><strong>Repair first:</strong> many faults (no power, no display, charging) can be fixed with a chip-level repair, which usually costs less than a new board.</li></ul>',
            'faqs' => array_merge( array(
                array( 'q' => 'Should I replace or repair my motherboard?', 'a' => 'Many motherboard faults can be repaired for less than a replacement. Send us your model and the problem and we will advise.' ),
                array( 'q' => 'Will this motherboard fit my laptop?', 'a' => 'Send your laptop model number and the board part number on WhatsApp and we will confirm before you order.' ),
            ), $common_faq ),
        ),
        'laptop-hinges-body-parts' => array(
            'intro' => 'Laptop hinges, bezels, top covers, palmrests and bottom cases. Body parts differ by model, colour and touch or non-touch version.',
            'guide' => '<h2>Laptop body parts explained</h2>'
                . '<ul><li><strong>A panel:</strong> the back of the screen (top cover).</li><li><strong>B panel:</strong> the bezel around the screen.</li><li><strong>C panel:</strong> the palmrest around the keyboard.</li><li><strong>D panel:</strong> the bottom case.</li><li><strong>Hinges:</strong> usually sold as a left and right pair.</li></ul>'
                . '<p>Touch and non-touch versions of the same model often use different covers and hinges, so check your exact model.</p>',
            'faqs' => array_merge( array(
                array( 'q' => 'Will these hinges fit my laptop?', 'a' => 'Send your laptop model number on WhatsApp and we will confirm. Touch and non-touch versions can differ.' ),
            ), $common_faq ),
        ),
    );
}

/* Written copy for a sub-category (inc/category-copy.php), or null. */
function nss_cat_copy( $term ) {
    return function_exists( 'nss_cc_get' ) && $term && ! empty( $term->slug ) ? nss_cc_get( $term->slug ) : null;
}

/* Defaults for a term: its own copy, else its closest ancestor's. */
function nss_cat_default_for( $term ) {
    $copy = nss_cat_copy( $term );
    if ( $copy ) return $copy;
    $d = nss_cat_defaults();
    if ( isset( $d[ $term->slug ] ) ) return $d[ $term->slug ];
    foreach ( array_reverse( get_ancestors( $term->term_id, 'product_cat', 'taxonomy' ) ) as $aid ) {
        $a = get_term( $aid, 'product_cat' );
        if ( $a && ! is_wp_error( $a ) && isset( $d[ $a->slug ] ) ) $last = $d[ $a->slug ];
    }
    return isset( $last ) ? $last : $d['laptop-parts'];
}

/* =====================================================
   CONTENT GETTERS (admin field, else default)
   ===================================================== */
function nss_cat_name( $term ) {
    return html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' );
}

function nss_cat_h1( $term ) {
    $v = trim( (string) get_term_meta( $term->term_id, 'nss_cat_h1', true ) );
    if ( '' !== $v ) return $v;
    $copy = nss_cat_copy( $term );
    return $copy ? $copy['h1'] : nss_cat_name( $term );
}

function nss_cat_intro( $term ) {
    $v = trim( (string) get_term_meta( $term->term_id, 'nss_cat_intro', true ) );
    if ( '' !== $v ) return $v;
    $copy = nss_cat_copy( $term );
    if ( $copy ) return $copy['intro'];
    $desc = trim( wp_strip_all_tags( (string) $term->description ) );
    if ( '' !== $desc ) return $desc;
    $d = nss_cat_default_for( $term );
    return $d['intro'];
}

function nss_cat_guide( $term ) {
    $v = trim( (string) get_term_meta( $term->term_id, 'nss_cat_content', true ) );
    if ( '' !== $v ) return $v;
    $d = nss_cat_default_for( $term );
    return $d['guide'];
}

/* FAQ text format: question line, answer line(s), blank line between FAQs. */
function nss_cat_parse_faqs( $text ) {
    $out = array();
    foreach ( preg_split( '/\R\s*\R/', trim( (string) $text ) ) as $block ) {
        $lines = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', $block ) ), 'strlen' ) );
        if ( count( $lines ) < 2 ) continue;
        $q = preg_replace( '/^(Q:|Q\.)\s*/i', '', array_shift( $lines ) );
        $a = preg_replace( '/^(A:|A\.)\s*/i', '', implode( ' ', $lines ) );
        $out[] = array( 'q' => $q, 'a' => $a );
    }
    return $out;
}

function nss_cat_faqs( $term ) {
    $v = (string) get_term_meta( $term->term_id, 'nss_cat_faq', true );
    $parsed = nss_cat_parse_faqs( $v );
    if ( $parsed ) return $parsed;
    $d = nss_cat_default_for( $term );
    return $d['faqs'];
}

/* =====================================================
   PRODUCTS
   ===================================================== */
function nss_cat_brand_of( $name ) {
    $map = array(
        'macbook' => 'Apple', 'apple' => 'Apple', 'surface' => 'Microsoft', 'microsoft' => 'Microsoft',
        'hp' => 'HP', 'dell' => 'Dell', 'alienware' => 'Dell', 'lenovo' => 'Lenovo', 'thinkpad' => 'Lenovo', 'ideapad' => 'Lenovo',
        'asus' => 'Asus', 'acer' => 'Acer', 'msi' => 'MSI', 'sony' => 'Sony', 'samsung' => 'Samsung', 'toshiba' => 'Toshiba',
    );
    $n = ' ' . strtolower( $name ) . ' ';
    foreach ( $map as $k => $brand ) {
        if ( preg_match( '/\b' . preg_quote( $k, '/' ) . '\b/', $n ) ) return $brand;
    }
    return 'Other';
}

function nss_cat_products( $term ) {
    static $cache = array();
    if ( isset( $cache[ $term->term_id ] ) ) return $cache[ $term->term_id ];
    if ( ! function_exists( 'wc_get_products' ) ) return array();
    /* Refurbished brand / price / configuration groups: list every laptop that
       fits the group, not only the one filed under it. */
    if ( 'refurbished-laptops' !== $term->slug && function_exists( 'nss_cc_in_group' ) && null !== nss_cc_in_group( $term->slug, '', 0 ) ) {
        $root = get_term_by( 'slug', 'refurbished-laptops', 'product_cat' );
        if ( $root && ! is_wp_error( $root ) ) {
            $group = array_values( array_filter( nss_cat_products( $root ), function ( $p ) use ( $term ) {
                return nss_cc_in_group( $term->slug, $p->get_name(), $p->get_price() );
            } ) );
            return $cache[ $term->term_id ] = nss_cc_sort( $term->slug, $group );
        }
    }
    $products = wc_get_products( array(
        'status'     => 'publish',
        'limit'      => 200,
        'category'   => array( $term->slug ),
        'visibility' => 'catalog',
        'orderby'    => 'menu_order',
        'order'      => 'ASC',
    ) );
    return $cache[ $term->term_id ] = $products;
}

function nss_cat_price_range( $products ) {
    $p = array();
    foreach ( $products as $pr ) {
        $v = (float) $pr->get_price();
        if ( $v > 0 ) $p[] = $v;
    }
    return $p ? array( min( $p ), max( $p ) ) : array( 0, 0 );
}

/* =====================================================
   SEO OUTPUT: title + description fallbacks
   Only used when the category has no Rank Math title / description.
   ===================================================== */
add_filter( 'rank_math/frontend/title', 'nss_cat_seo_title', 25 );
function nss_cat_seo_title( $title ) {
    $term = nss_cat_current_term();
    if ( ! $term ) return $title;
    if ( '' !== trim( (string) get_term_meta( $term->term_id, 'rank_math_title', true ) ) ) return $title;
    return nss_cat_auto_title( $term );
}

function nss_cat_auto_title( $term ) {
    $copy = nss_cat_copy( $term );
    if ( $copy ) return $copy['title'];
    /* The homepage already uses "Buy Laptop Parts Online in India". */
    if ( 'laptop-parts' === $term->slug ) return 'Laptop Spare Parts: Prices for All Brands | NSS Laptop Parts';
    $t = 'Buy ' . nss_cat_name( $term ) . ' Online in India | NSS Laptop Parts';
    if ( strlen( $t ) > 62 ) $t = nss_cat_name( $term ) . ' | NSS Laptop Parts';
    return $t;
}

/* {n} and {from} in written descriptions. With no priced product the phrase is dropped. */
function nss_cat_fill( $text, $count, $from ) {
    if ( $from > 0 ) return strtr( $text, array( '{n}' => (string) (int) $count, '{from}' => "\u{20B9}" . number_format( (float) $from ) ) );
    $text = preg_replace( '/,? from \{from\}/', '', $text );
    return trim( preg_replace( '/\s+/', ' ', str_replace( array( '{n} laptops', '{n} ', '{n}' ), '', $text ) ) );
}

/* Rank Math falls back to the category's short description; use ours unless a
   description was written for this category. */
add_filter( 'rank_math/frontend/description', 'nss_cat_seo_description', 25 );
function nss_cat_seo_description( $desc ) {
    $term = nss_cat_current_term();
    if ( ! $term || ! nss_cat_copy( $term ) ) return $desc;
    if ( '' !== trim( (string) get_term_meta( $term->term_id, 'rank_math_description', true ) ) ) return $desc;
    return nss_cat_auto_description( $term );
}

function nss_cat_auto_description( $term ) {
    $products = nss_cat_products( $term );
    $range = nss_cat_price_range( $products );
    $copy = nss_cat_copy( $term );
    if ( $copy ) return nss_cat_fill( $copy['desc'], count( $products ), $range[0] );
    $name = strtolower( nss_cat_name( $term ) );
    $d = 'Buy ' . $name . ' online';
    if ( $products ) $d .= ': ' . count( $products ) . ' ' . ( 1 === count( $products ) ? 'product' : 'products' ) . ( $range[0] ? ' from ₹' . number_format( $range[0] ) : '' );
    $d .= nss_cat_is_refurb( $term )
        ? '. Free delivery across India, online payment, 7-day replacement. Ask us which model suits you.'
        : '. Free delivery across India, online payment, 7-day replacement. Not sure it fits? Ask us on WhatsApp.';
    return function_exists( 'nss_meta_fit' ) ? nss_meta_fit( $d ) : $d;
}

/* =====================================================
   ADMIN: on-page SEO panel on Products > Categories > Edit
   ===================================================== */
add_action( 'product_cat_edit_form_fields', 'nss_cat_admin_fields', 5 );
function nss_cat_admin_fields( $term ) {
    if ( ! nss_cat_in_tree( $term ) ) {
        echo '<tr class="form-field"><th scope="row">NSS on-page SEO</th><td><p class="description">This panel is available for categories under "Laptop Parts".</p></td></tr>';
        return;
    }
    $h1      = (string) get_term_meta( $term->term_id, 'nss_cat_h1', true );
    $intro   = (string) get_term_meta( $term->term_id, 'nss_cat_intro', true );
    $content = (string) get_term_meta( $term->term_id, 'nss_cat_content', true );
    $faq     = (string) get_term_meta( $term->term_id, 'nss_cat_faq', true );
    $def     = nss_cat_default_for( $term );
    wp_nonce_field( 'nss_cat_seo_save', 'nss_cat_seo_nonce' );
    ?>
    <tr class="form-field"><th colspan="2" style="padding-bottom:0"><h2 style="margin:24px 0 4px">NSS on-page SEO</h2><p class="description" style="font-weight:400">Controls what this category page shows. Leave a field empty to use the default text (shown in grey). Meta title, meta description and focus keyword are set in the Rank Math box further down this page.</p></th></tr>
    <tr class="form-field"><th scope="row">SEO checklist</th><td><?php nss_cat_checklist_html( $term ); ?></td></tr>
    <tr class="form-field">
        <th scope="row"><label for="nss_cat_h1">Page heading (H1)</label></th>
        <td><input type="text" name="nss_cat_h1" id="nss_cat_h1" value="<?php echo esc_attr( $h1 ); ?>" placeholder="<?php echo esc_attr( nss_cat_name( $term ) ); ?>">
        <p class="description">Put the main keyword here, e.g. "Laptop Screen Replacement Panels".</p></td>
    </tr>
    <tr class="form-field">
        <th scope="row"><label for="nss_cat_intro">Intro (above products)</label></th>
        <td><textarea name="nss_cat_intro" id="nss_cat_intro" rows="3" placeholder="<?php echo esc_attr( $def['intro'] ); ?>"><?php echo esc_textarea( $intro ); ?></textarea>
        <p class="description">1 to 3 sentences. Use the focus keyword once.</p></td>
    </tr>
    <tr class="form-field">
        <th scope="row"><label for="nss_cat_content">Buying guide (below products)</label></th>
        <td><?php
        wp_editor( $content, 'nss_cat_content', array( 'textarea_name' => 'nss_cat_content', 'textarea_rows' => 12, 'media_buttons' => false ) );
        ?><p class="description">Main SEO content. Use H2/H3 headings and lists. Aim for 250+ words. Empty = default guide for this category.</p></td>
    </tr>
    <tr class="form-field">
        <th scope="row"><label for="nss_cat_faq">FAQs</label></th>
        <td><textarea name="nss_cat_faq" id="nss_cat_faq" rows="10" placeholder="<?php echo esc_attr( "Will this screen fit my laptop?\nSend your laptop model number on WhatsApp and we will confirm.\n\nIs delivery free?\nYes. Delivery is free across India." ); ?>"><?php echo esc_textarea( $faq ); ?></textarea>
        <p class="description">One FAQ = question on the first line, answer on the next line. Leave a blank line between FAQs. Empty = default FAQs.</p></td>
    </tr>
    <?php
}

add_action( 'edited_product_cat', 'nss_cat_admin_save' );
function nss_cat_admin_save( $term_id ) {
    if ( ! isset( $_POST['nss_cat_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nss_cat_seo_nonce'] ) ), 'nss_cat_seo_save' ) ) return;
    if ( ! current_user_can( 'manage_product_terms' ) ) return;
    $fields = array(
        'nss_cat_h1'      => 'sanitize_text_field',
        'nss_cat_intro'   => 'sanitize_textarea_field',
        'nss_cat_content' => 'wp_kses_post',
        'nss_cat_faq'     => 'sanitize_textarea_field',
    );
    foreach ( $fields as $key => $clean ) {
        if ( ! isset( $_POST[ $key ] ) ) continue;
        $val = call_user_func( $clean, wp_unslash( $_POST[ $key ] ) );
        if ( '' === trim( $val ) ) delete_term_meta( $term_id, $key );
        else update_term_meta( $term_id, $key, $val );
    }
}

/* Checklist: what Google will see, and what is missing. */
function nss_cat_checklist( $term ) {
    $rm_title = trim( (string) get_term_meta( $term->term_id, 'rank_math_title', true ) );
    $rm_desc  = trim( (string) get_term_meta( $term->term_id, 'rank_math_description', true ) );
    $kw       = trim( (string) get_term_meta( $term->term_id, 'rank_math_focus_keyword', true ) );
    $kw       = trim( strtok( $kw, ',' ) );
    $title    = '' !== $rm_title ? $rm_title : nss_cat_auto_title( $term );
    $desc     = '' !== $rm_desc ? $rm_desc : nss_cat_auto_description( $term );
    $h1       = nss_cat_h1( $term );
    $intro    = nss_cat_intro( $term );
    $guide    = wp_strip_all_tags( nss_cat_guide( $term ) );
    $words    = str_word_count( $intro . ' ' . $guide );
    $faqs     = nss_cat_faqs( $term );
    $count    = count( nss_cat_products( $term ) );
    $has      = function ( $hay ) use ( $kw ) { return '' !== $kw && false !== stripos( $hay, $kw ); };
    $tl       = strlen( $title );
    $dl       = strlen( $desc );
    return array(
        array( '' !== $kw, 'Focus keyword set in Rank Math', '' !== $kw ? '"' . $kw . '"' : 'Add one in the Rank Math box below' ),
        array( '' !== $rm_title, 'Custom meta title', '' !== $rm_title ? $tl . ' characters' : 'Using automatic title: "' . $title . '"' ),
        array( $tl >= 30 && $tl <= 62, 'Meta title length 30-60', $tl . ' characters' ),
        array( '' !== $rm_desc, 'Custom meta description', '' !== $rm_desc ? $dl . ' characters' : 'Using automatic description' ),
        array( $dl >= 110 && $dl <= 160, 'Meta description length 110-160', $dl . ' characters' ),
        array( $has( $title ), 'Keyword in meta title', '' ),
        array( $has( $desc ), 'Keyword in meta description', '' ),
        array( $has( $h1 ), 'Keyword in H1', 'H1: "' . $h1 . '"' ),
        array( $has( $intro ), 'Keyword in intro', '' ),
        array( $words >= 250, 'Content length 250+ words', $words . ' words (intro + guide)' ),
        array( count( $faqs ) >= 3, 'At least 3 FAQs', count( $faqs ) . ' FAQs' ),
        array( $count >= 3, 'At least 3 products (thin pages rank poorly)', $count . ' products' ),
    );
}

function nss_cat_checklist_html( $term ) {
    $rows = nss_cat_checklist( $term );
    $ok = 0;
    foreach ( $rows as $r ) if ( $r[0] ) $ok++;
    echo '<div style="max-width:720px;border:1px solid #dcdcde;border-radius:6px;background:#fff">';
    echo '<p style="margin:0;padding:10px 14px;border-bottom:1px solid #dcdcde;font-weight:600">Score: ' . (int) $ok . ' / ' . count( $rows ) . ' &nbsp; <a href="' . esc_url( get_term_link( $term ) ) . '" target="_blank" style="font-weight:400">View page &rarr;</a></p><ul style="margin:0;padding:8px 14px">';
    foreach ( $rows as $r ) {
        echo '<li style="margin:6px 0"><span style="display:inline-block;width:20px;color:' . ( $r[0] ? '#1a7f37' : '#b32d2e' ) . ';font-weight:700">' . ( $r[0] ? '&#10003;' : '&#10007;' ) . '</span>' . esc_html( $r[1] ) . ( $r[2] ? ' <span style="color:#646970">&mdash; ' . esc_html( $r[2] ) . '</span>' : '' ) . '</li>';
    }
    echo '</ul></div>';
}

/* SEO score column in the Products > Categories list */
add_filter( 'manage_edit-product_cat_columns', 'nss_cat_admin_column' );
function nss_cat_admin_column( $cols ) {
    $cols['nss_seo'] = 'SEO';
    return $cols;
}
add_filter( 'manage_product_cat_custom_column', 'nss_cat_admin_column_value', 10, 3 );
function nss_cat_admin_column_value( $out, $column, $term_id ) {
    if ( 'nss_seo' !== $column ) return $out;
    $term = get_term( $term_id, 'product_cat' );
    if ( ! nss_cat_in_tree( $term ) ) return '&mdash;';
    $rows = nss_cat_checklist( $term );
    $ok = 0;
    foreach ( $rows as $r ) if ( $r[0] ) $ok++;
    $color = $ok >= 10 ? '#1a7f37' : ( $ok >= 7 ? '#996800' : '#b32d2e' );
    return '<strong style="color:' . $color . '">' . $ok . '/' . count( $rows ) . '</strong>';
}


/* Products shown before "Show more". The others are in the page too. */
function nss_cat_first() {
    return 24;
}

/* One product card. Shared by category pages and the shop page. */
function nss_cat_card( $p, $i, $base_url, $later = false ) {
        $id      = $p->get_id();
        $price   = (float) $p->get_price();
        $regular = (float) $p->get_regular_price();
        $sale    = $regular > $price && $price > 0;
        $buy     = $p->is_type( 'simple' ) && $p->is_purchasable() && $p->is_in_stock() && $price > 0;
        $img     = $p->get_image_id() ? nss_product_photo( $p->get_image_id(), 'woocommerce_thumbnail', array( 'loading' => $i < 4 ? 'eager' : 'lazy', 'alt' => $p->get_name(), 'sizes' => '(max-width: 767px) 45vw, (max-width: 1024px) 30vw, 290px' ) ) : wc_placeholder_img( 'woocommerce_thumbnail' );
            ?>
                    <li class="nss-pcard<?php echo $later ? ' is-later' : ''; ?>" data-brand="<?php echo esc_attr( nss_cat_brand_of( $p->get_name() ) ); ?>" data-price="<?php echo esc_attr( $price ); ?>" data-name="<?php echo esc_attr( strtolower( $p->get_name() ) ); ?>" data-order="<?php echo (int) $i; ?>">
                        <a class="nss-pcard__media" href="<?php echo esc_url( get_permalink( $id ) ); ?>" tabindex="-1" aria-hidden="true">
                            <?php echo $img; ?>
                            <?php if ( $sale ) : ?><span class="nss-pcard__badge">-<?php echo (int) round( ( $regular - $price ) / $regular * 100 ); ?>%</span><?php endif; ?>
                        </a>
                        <div class="nss-pcard__body">
                            <h2 class="nss-pcard__title"><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( $p->get_name() ); ?></a></h2>
                            <p class="nss-pcard__price">
                                <?php if ( $price > 0 ) : ?>
                                <strong><?php echo nss_pp_money( $price ); ?></strong><?php if ( $sale ) : ?> <s><?php echo nss_pp_money( $regular ); ?></s><?php endif; ?>
                                <?php else : ?>
                                <strong>Price on request</strong>
                                <?php endif; ?>
                            </p>
                            <p class="nss-pcard__stock<?php echo $p->is_in_stock() ? '' : ' is-out'; ?>"><?php echo $p->is_in_stock() ? 'In stock' : 'Out of stock'; ?></p>
                            <?php if ( $buy ) : ?>
                            <a href="<?php echo esc_url( add_query_arg( 'add-to-cart', $id, $base_url ) ); ?>" data-quantity="1" data-product_id="<?php echo (int) $id; ?>" class="nss-pcard__btn add_to_cart_button ajax_add_to_cart" rel="nofollow" aria-label="Add <?php echo esc_attr( $p->get_name() ); ?> to cart">Add to cart</a>
                            <?php else : ?>
                            <a href="<?php echo esc_url( get_permalink( $id ) ); ?>" class="nss-pcard__btn nss-pcard__btn--ghost">View details</a>
                            <?php endif; ?>
                        </div>
                    </li>
    <?php
}

/* =====================================================
   RENDER
   ===================================================== */
function nss_cat_render( $term ) {
    $products = nss_cat_products( $term );
    $range    = nss_cat_price_range( $products );
    $f        = function_exists( 'nss_pp_facts' ) ? nss_pp_facts() : array( 'wa' => '919711308884', 'phone_tel' => '+919711308884', 'phone_display' => '+91 97113 08884' );
    $refurb   = nss_cat_is_refurb( $term );
    $wa       = 'https://wa.me/' . $f['wa'] . '?text=' . rawurlencode( $refurb
        ? 'Hi NSS, I am looking for a refurbished laptop. My budget and use: '
        : 'Hi NSS, I have a question about ' . strtolower( nss_cat_h1( $term ) ) . '. My laptop model is: ' );
    /* Chips: root shows its sections; a section shows its own sub-categories
       (or the other sections if it has none); a sub-category shows its siblings. */
    $root = nss_cat_root_for( $term );
    if ( ! $root || $term->term_id === $root->term_id ) {
        $chips_parent = $term;
    } elseif ( (int) $term->parent === (int) $root->term_id ) {
        $own = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $term->term_id, 'hide_empty' => true, 'fields' => 'ids' ) );
        $chips_parent = ( $own && ! is_wp_error( $own ) ) ? $term : $root;
    } else {
        $chips_parent = get_term( $term->parent, 'product_cat' );
    }
    $chips = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $chips_parent->term_id, 'hide_empty' => true ) );
    $brands = array();
    foreach ( $products as $p ) {
        $b = nss_cat_brand_of( $p->get_name() );
        $brands[ $b ] = isset( $brands[ $b ] ) ? $brands[ $b ] + 1 : 1;
    }
    ksort( $brands );
    if ( isset( $brands['Other'] ) ) { $o = $brands['Other']; unset( $brands['Other'] ); $brands['Other'] = $o; }
    $crumbs = array_reverse( get_ancestors( $term->term_id, 'product_cat', 'taxonomy' ) );
    ?>
    <div class="nss-page-content nss-cat">
        <section class="nss-cat-hero">
            <div class="nss-wrap">
                <nav class="nss-crumbs" aria-label="Breadcrumb">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span>
                    <?php foreach ( $crumbs as $cid ) : $c = get_term( $cid, 'product_cat' ); if ( ! $c || is_wp_error( $c ) ) continue; ?>
                    <a href="<?php echo esc_url( get_term_link( $c ) ); ?>"><?php echo esc_html( nss_cat_name( $c ) ); ?></a><span aria-hidden="true">/</span>
                    <?php endforeach; ?>
                    <span aria-current="page"><?php echo esc_html( nss_cat_name( $term ) ); ?></span>
                </nav>
                <div class="nss-cat-hero__grid">
                    <div>
                        <h1 class="nss-rc-h1"><?php echo esc_html( nss_cat_h1( $term ) ); ?></h1>
                        <p class="nss-lead"><?php echo esc_html( nss_cat_intro( $term ) ); ?></p>
                        <ul class="nss-cat-usp">
                            <li><?php echo nss_pp_icon( 'truck' ); ?> Free delivery across India</li>
                            <li><?php echo nss_pp_icon( 'card' ); ?> Prepaid orders only</li>
                            <li><?php echo nss_pp_icon( 'return' ); ?> 7-day replacement</li>
                        </ul>
                    </div>
                    <a class="nss-cat-help" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener">
                        <span class="nss-cat-help__ic"><?php echo nss_pp_wa_svg( 22 ); ?></span>
                        <?php if ( $refurb ) : ?>
                        <span><strong>Not sure which laptop to pick?</strong>Tell us your budget and what you'll use it for. We'll suggest the right model.</span>
                        <?php else : ?>
                        <span><strong>Not sure which part fits?</strong>Send your laptop model number. We'll confirm the right part before you order.</span>
                        <?php endif; ?>
                        <span class="nss-cat-help__go" aria-hidden="true">&rarr;</span>
                    </a>
                </div>
                <?php if ( $chips && ! is_wp_error( $chips ) ) : ?>
                <nav class="nss-cat-chips" aria-label="Categories">
                    <?php if ( $chips_parent->term_id !== $term->term_id ) : ?>
                    <a href="<?php echo esc_url( get_term_link( $chips_parent ) ); ?>">All <?php echo esc_html( strtolower( nss_cat_name( $chips_parent ) ) ); ?></a>
                    <?php endif; ?>
                    <?php foreach ( $chips as $c ) : ?>
                    <a href="<?php echo esc_url( get_term_link( $c ) ); ?>"<?php echo $c->term_id === $term->term_id ? ' class="is-active" aria-current="page"' : ''; ?>><?php echo esc_html( nss_cat_name( $c ) ); ?></a>
                    <?php endforeach; ?>
                </nav>
                <?php endif; ?>
            </div>
        </section>

        <section class="nss-section nss-cat-shop" id="nss-cat-products">
            <div class="nss-wrap">
                <div class="nss-cat-toolbar">
                    <p class="nss-cat-count"><strong data-nss-count><?php echo count( $products ); ?></strong> <?php echo 1 === count( $products ) ? 'product' : 'products'; ?><?php if ( $range[0] ) : ?> &middot; from <?php echo nss_pp_money( $range[0] ); ?><?php endif; ?></p>
                    <?php if ( count( $brands ) > 1 ) : ?>
                    <div class="nss-cat-brands" role="group" aria-label="Filter by brand">
                        <button type="button" class="is-active" data-brand="">All</button>
                        <?php foreach ( $brands as $b => $n ) : ?>
                        <button type="button" data-brand="<?php echo esc_attr( $b ); ?>"><?php echo esc_html( $b ); ?> <span><?php echo (int) $n; ?></span></button>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <label class="nss-cat-sort">
                        <span class="screen-reader-text">Sort by</span>
                        <select data-nss-sort>
                            <option value="">Recommended</option>
                            <option value="price-asc">Price: low to high</option>
                            <option value="price-desc">Price: high to low</option>
                            <option value="name">Name A&ndash;Z</option>
                        </select>
                    </label>
                </div>

                <?php if ( $products ) : ?>
                <?php $first = nss_cat_first(); $rest = count( $products ) - $first; ?>
                <ul class="nss-cat-grid" data-nss-grid data-first="<?php echo (int) $first; ?>">
                    <?php foreach ( $products as $i => $p ) nss_cat_card( $p, $i, get_term_link( $term ), $rest > 0 && $i >= $first ); ?>
                </ul>
                <?php if ( $rest > 0 ) : ?>
                <noscript><style>.nss-pcard.is-later { display: flex; }</style></noscript>
                <p class="nss-cat-more"><button type="button" class="nss-btn nss-btn--line" data-nss-more>Show more <span>(<?php echo (int) $rest; ?>)</span></button></p>
                <?php endif; ?>
                <?php else : ?>
                <div class="nss-rc-empty">
                    <p>We source <?php echo esc_html( strtolower( nss_cat_name( $term ) ) ); ?> for most laptop models. Send your model number and we'll check availability and price.</p>
                    <a class="nss-btn nss-btn--wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Ask on WhatsApp</a>
                </div>
                <?php endif; ?>

                <div class="nss-cat-cant">
                    <div><strong>Can't find your part?</strong><span>We source parts for most laptop models. Send your model number and we'll check.</span></div>
                    <a class="nss-btn nss-btn--wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Ask on WhatsApp</a>
                </div>
            </div>
        </section>

        <section class="nss-section nss-section--tint">
            <div class="nss-wrap nss-wrap--narrow nss-cat-guide">
                <?php echo wp_kses_post( nss_cat_guide( $term ) ); ?>
            </div>
        </section>

        <section class="nss-section" id="nss-faq">
            <div class="nss-wrap nss-wrap--narrow">
                <h2 class="nss-h2"><?php echo esc_html( nss_cat_h1( $term ) ); ?>: questions</h2>
                <div class="nss-faq-list">
                <?php foreach ( nss_cat_faqs( $term ) as $i => $q ) : ?>
                    <details class="nss-faq-item"<?php echo 0 === $i ? ' open' : ''; ?>>
                        <summary><?php echo esc_html( $q['q'] ); ?></summary>
                        <p><?php echo esc_html( $q['a'] ); ?></p>
                    </details>
                <?php endforeach; ?>
                </div>
            </div>
        </section>

        <?php if ( function_exists( 'nss_render_why_nss' ) ) nss_render_why_nss(); ?>
    </div>
    <script>
    (function(){
        var grid = document.querySelector('[data-nss-grid]');
        if (!grid) return;
        var cards = Array.prototype.slice.call(grid.children);
        var count = document.querySelector('[data-nss-count]');
        var more = document.querySelector('[data-nss-more]');
        var first = parseInt(grid.getAttribute('data-first'), 10) || cards.length;
        var brand = '', limit = first;
        function draw(){
            var n = 0;
            cards.forEach(function(c){
                var show = !brand || c.getAttribute('data-brand') === brand;
                if (show) n++;
                c.hidden = !show;
                c.classList.toggle('is-later', show && n > limit);
            });
            if (count) count.textContent = n;
            if (more) { more.parentNode.hidden = n <= limit; more.querySelector('span').textContent = '(' + (n - limit) + ')'; }
        }
        document.querySelectorAll('.nss-cat-brands button').forEach(function(btn){
            btn.addEventListener('click', function(){
                document.querySelectorAll('.nss-cat-brands button').forEach(function(b){ b.classList.remove('is-active'); b.setAttribute('aria-pressed','false'); });
                btn.classList.add('is-active'); btn.setAttribute('aria-pressed','true');
                brand = btn.getAttribute('data-brand');
                limit = first;
                draw();
            });
        });
        if (more) more.addEventListener('click', function(){
            var next = cards.filter(function(c){ return !c.hidden && c.classList.contains('is-later'); })[0];
            limit += first;
            draw();
            if (next) next.querySelector('h2 a').focus({ preventScroll: true });
        });
        var sort = document.querySelector('[data-nss-sort]');
        if (sort) sort.addEventListener('change', function(){
            var v = sort.value;
            cards.sort(function(a, b){
                var pa = parseFloat(a.getAttribute('data-price')) || 1e12, pb = parseFloat(b.getAttribute('data-price')) || 1e12;
                if (v === 'price-asc') return pa - pb;
                if (v === 'price-desc') return (parseFloat(b.getAttribute('data-price')) || 0) - (parseFloat(a.getAttribute('data-price')) || 0);
                if (v === 'name') return a.getAttribute('data-name').localeCompare(b.getAttribute('data-name'));
                return a.getAttribute('data-order') - b.getAttribute('data-order');
            });
            cards.forEach(function(c){ grid.appendChild(c); });
            draw();
        });
    })();
    </script>
    <?php
}
