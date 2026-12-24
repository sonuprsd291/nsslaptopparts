<?php
/**
 * NSS homepage.
 *
 * Replaces the Elementor homepage at render time; the Elementor page itself is
 * not changed. Add ?nss_classic=1 to see the old layout.
 *
 * Prices, products, photos, repair rates and MacBook models are read from
 * WooCommerce. Contact facts come from nss_pp_facts(), addresses from
 * inc/service-centres.php and the FAQs from inc/home-seo.php.
 *
 * PHP 7.4 compatible.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =====================================================
   ROUTING + ASSETS
   ===================================================== */
function nss_home_is_new() {
    if ( ! is_front_page() || is_admin() ) return false;
    if ( isset( $_GET['elementor-preview'] ) || isset( $_GET['nss_classic'] ) ) return false;
    return function_exists( 'wc_get_products' );
}

add_filter( 'template_include', 'nss_home_template', 99 );
function nss_home_template( $template ) {
    if ( ! nss_home_is_new() ) return $template;
    $t = get_stylesheet_directory() . '/templates/home.php';
    return file_exists( $t ) ? $t : $template;
}

add_action( 'wp_enqueue_scripts', 'nss_home_assets', 25 );
function nss_home_assets() {
    if ( ! nss_home_is_new() && ! nss_search_is_new() ) return;
    wp_enqueue_style( 'nss-home', get_stylesheet_directory_uri() . '/css/home.css', array( 'nss-child-style' ), wp_get_theme()->get( 'Version' ) );
}

/* =====================================================
   DATA
   ===================================================== */
/* Part tiles. photo = product whose photo is shown. If it is gone, another
   photo from the category is used. */
function nss_home_parts() {
    return array(
        'laptop-screens'           => array( 'label' => 'Screens', 'photo' => 9743 ),
        'laptop-batteries'         => array( 'label' => 'Batteries', 'photo' => 9932 ),
        'laptop-keyboards'         => array( 'label' => 'Keyboards', 'photo' => 9908 ),
        'laptop-chargers-adapters' => array( 'label' => 'Chargers', 'photo' => 9941 ),
        'laptop-motherboards'      => array( 'label' => 'Motherboards', 'photo' => 10185 ),
        'laptop-hinges-body-parts' => array( 'label' => 'Hinges and body', 'photo' => 9960 ),
    );
}

function nss_home_term( $slug ) {
    $t = get_term_by( 'slug', $slug, 'product_cat' );
    return $t && ! is_wp_error( $t ) ? $t : null;
}

/* Can be bought now, has a photo and a price, and its listing is not on hold. */
function nss_home_sellable( $p ) {
    $held = function_exists( 'nss_mf_excluded_ids' ) ? nss_mf_excluded_ids() : array();
    return $p && ! in_array( (int) $p->get_id(), $held, true ) && $p->get_image_id()
        && $p->is_in_stock() && $p->is_purchasable() && (float) $p->get_price() > 0;
}

/* Sellable products of a category that name a laptop brand, best sellers first. */
function nss_home_pick( $slug ) {
    $t = nss_home_term( $slug );
    if ( ! $t ) return array();
    $list = array_values( array_filter( nss_cat_products( $t ), function ( $p ) {
        return nss_home_sellable( $p ) && 'Other' !== nss_cat_brand_of( $p->get_name() );
    } ) );
    $pos = array();
    foreach ( $list as $i => $p ) $pos[ $p->get_id() ] = $i;
    usort( $list, function ( $a, $b ) use ( $pos ) {
        $d = (int) $b->get_total_sales() - (int) $a->get_total_sales();
        return $d ? $d : $pos[ $a->get_id() ] - $pos[ $b->get_id() ];
    } );
    return $list;
}

/* One product from each part category in turn until there are $n. */
function nss_home_part_ids( $n = 8 ) {
    $lists = array();
    foreach ( array_keys( nss_home_parts() ) as $slug ) $lists[] = nss_home_pick( $slug );
    $ids = array();
    for ( $round = 0; $round < $n && count( $ids ) < $n; $round++ ) {
        foreach ( $lists as $list ) {
            if ( isset( $list[ $round ] ) && count( $ids ) < $n ) $ids[ $list[ $round ]->get_id() ] = true;
        }
    }
    return array_keys( $ids );
}

/* Refurbished laptops, a different brand each time where possible. */
function nss_home_refurb_ids( $n = 4 ) {
    $first = array();
    $rest  = array();
    foreach ( nss_home_pick( 'refurbished-laptops' ) as $p ) {
        if ( ! preg_match( '/refurb|renewed/i', $p->get_name() ) ) continue;
        $b = nss_cat_brand_of( $p->get_name() );
        if ( isset( $first[ $b ] ) ) $rest[] = $p->get_id(); else $first[ $b ] = $p->get_id();
    }
    return array_slice( array_merge( array_values( $first ), $rest ), 0, $n );
}

/* MacBook model numbers (A1466 ...) that appear in the MacBook parts we sell. */
function nss_home_macbook_models() {
    $t = nss_home_term( 'macbook-spare-parts' );
    if ( ! $t ) return array();
    $out = array();
    foreach ( nss_cat_products( $t ) as $p ) {
        if ( ! nss_home_sellable( $p ) || ! preg_match_all( '/\bA[12]\d{3}\b/', $p->get_name(), $m ) ) continue;
        foreach ( $m[0] as $code ) {
            /* Battery codes, not MacBook models. */
            if ( ! in_array( $code, array( 'A1417', 'A1494' ), true ) ) $out[ $code ] = true;
        }
    }
    $out = array_keys( $out );
    sort( $out );
    return $out;
}

function nss_home_build_data() {
    $parts = array();
    foreach ( nss_home_parts() as $slug => $x ) {
        $t = nss_home_term( $slug );
        if ( ! $t ) continue;
        $products = nss_cat_products( $t );
        $range    = nss_cat_price_range( $products );
        /* The listing can sit only in a brand sub-category. */
        $p     = wc_get_product( $x['photo'] );
        $photo = $p && $p->is_visible() ? (int) $p->get_image_id() : 0;
        foreach ( $products as $p ) {
            if ( $photo ) break;
            $photo = (int) $p->get_image_id();
        }
        $parts[] = array( 'slug' => $slug, 'label' => $x['label'], 'from' => $range[0], 'image' => $photo );
    }
    $rates = array();
    foreach ( nss_rt_overview() as $r ) $rates[] = array( 'name' => $r['name'], 'from' => $r['from'], 'url' => $r['url'] );
    /* Photos on white (inc/white-photos.php). Making one takes a moment, so a
       page view makes them for 4 seconds at most and the next one goes on. */
    $white = array();
    $ready = true;
    $start = microtime( true );
    $make  = function ( $image ) use ( &$white, &$ready, $start ) {
        if ( ! $image || array_key_exists( $image, $white ) ) return;
        if ( microtime( true ) - $start > 4 ) { $ready = false; return; }
        $white[ $image ] = nss_white_photo( $image );
    };
    /* A product whose photo cannot be put on white gives its place to the next. */
    $keep = function ( $ids, $n ) use ( &$white, $make ) {
        $good = array();
        foreach ( $ids as $id ) {
            if ( count( $good ) === $n ) break;
            $image = (int) wc_get_product( $id )->get_image_id();
            $make( $image );
            if ( ! array_key_exists( $image, $white ) || $white[ $image ] ) $good[] = $id;
        }
        return array_slice( array_merge( $good, array_diff( $ids, $good ) ), 0, $n );
    };
    foreach ( $parts as $x ) $make( $x['image'] );
    $popular = $keep( nss_home_part_ids( 16 ), 8 );
    $refurb  = $keep( nss_home_refurb_ids( 8 ), 4 );
    return array(
        'parts'   => $parts,
        'popular' => $popular,
        'refurb'  => $refurb,
        'white'   => $white,
        'ready'   => $ready,
        'macbook' => nss_home_macbook_models(),
        'rates'   => $rates,
    );
}

/* Reading every listing is slow, so the result is kept for an hour and dropped
   whenever a product changes. */
function nss_home_data_key() {
    return 'nss_home_' . wp_get_theme()->get( 'Version' );
}
function nss_home_data() {
    $d = get_transient( nss_home_data_key() );
    if ( is_array( $d ) && isset( $d['rates'] ) ) return $d;
    $d = nss_home_build_data();
    set_transient( nss_home_data_key(), $d, $d['ready'] ? HOUR_IN_SECONDS : 10 );
    return $d;
}
function nss_home_flush() {
    delete_transient( nss_home_data_key() );
}
foreach ( array( 'woocommerce_new_product', 'woocommerce_update_product', 'woocommerce_product_set_stock', 'woocommerce_product_set_stock_status', 'trashed_post', 'untrashed_post', 'edited_product_cat' ) as $nss_home_hook ) {
    add_action( $nss_home_hook, 'nss_home_flush' );
}

/* Customer comments from the previous homepage, word for word. */
function nss_home_reviews() {
    return array(
        array( 'name' => 'Rohit Sharma', 'text' => 'Ordered a battery for my HP laptop — received it in 2 days, perfectly packed, and really its working great.' ),
        array( 'name' => 'Priya Mahor', 'text' => 'Customer support was super helpful in finding the exact screen model and product came with warranty.' ),
        array( 'name' => 'Sneha Tej', 'text' => 'Was unsure about online laptop parts, but NSS delivered exactly what I needed. Great quality and trusted service.' ),
    );
}

/* =====================================================
   RENDER
   ===================================================== */
/* The white copy of a photo, or the original. New copies are made for 3 seconds
   per page view at most. */
function nss_home_photo( $image, $attr ) {
    static $spent = 0;
    $d = nss_home_data();
    if ( array_key_exists( $image, $d['white'] ) ) {
        $white = $d['white'][ $image ];
    } else {
        $start = microtime( true );
        $white = $image && $spent < 3 ? nss_white_photo( $image ) : null;
        $spent += microtime( true ) - $start;
    }
    if ( ! $white ) return (string) wp_get_attachment_image( $image, 'woocommerce_thumbnail', false, $attr );
    list( $url, $side ) = $white;
    unset( $attr['sizes'] );
    $html = '<img src="' . esc_url( $url ) . '" width="' . (int) $side . '" height="' . (int) $side . '"';
    foreach ( $attr as $k => $v ) $html .= ' ' . $k . '="' . esc_attr( $v ) . '"';
    return $html . '>';
}

function nss_home_card( $p, $base_url, $note = '' ) {
    $id      = $p->get_id();
    $name    = function_exists( 'nss_pd_feed_title' ) ? nss_pd_feed_title( $id, $p->get_name() ) : $p->get_name();
    $price   = (float) $p->get_price();
    $regular = (float) $p->get_regular_price();
    ?>
                <li class="nss-hcard">
                    <div class="nss-hcard__media"><?php echo nss_home_photo( (int) $p->get_image_id(), array( 'loading' => 'lazy', 'alt' => $name, 'sizes' => '(max-width: 767px) 46vw, 300px' ) ); ?></div>
                    <h3 class="nss-hcard__title"><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( $name ); ?></a></h3>
                    <p class="nss-hcard__price"><strong><?php echo $price > 0 ? nss_pp_money( $price ) : 'Ask for the price'; ?></strong><?php if ( $regular > $price ) : ?> <s><?php echo nss_pp_money( $regular ); ?></s><?php endif; ?></p>
                    <?php echo $note; // escaped in nss_mc_badge() ?>
                    <?php if ( $p->is_type( 'simple' ) && nss_home_sellable( $p ) ) : ?>
                    <a href="<?php echo esc_url( add_query_arg( 'add-to-cart', $id, $base_url ) ); ?>" data-quantity="1" data-product_id="<?php echo (int) $id; ?>" class="nss-hcard__btn add_to_cart_button ajax_add_to_cart" rel="nofollow" aria-label="Add <?php echo esc_attr( $name ); ?> to cart">Add to cart</a>
                    <?php else : ?>
                    <a href="<?php echo esc_url( get_permalink( $id ) ); ?>" class="nss-hcard__btn">View details</a>
                    <?php endif; ?>
                </li>
    <?php
}

function nss_home_cards( $ids ) {
    $products = array_filter( array_map( 'wc_get_product', $ids ), 'nss_home_sellable' );
    if ( ! $products ) return;
    echo '<ul class="nss-hgrid">';
    foreach ( $products as $p ) nss_home_card( $p, home_url( '/' ) );
    echo '</ul>';
}

/* Part finder, also shown on the search results page (inc/part-search.php). */
function nss_home_finder( $slug = '', $q = '' ) {
    $parts = nss_search_parts();
    $need  = '' !== $slug ? $parts[ $slug ]['one'] : 'a laptop part';
    $msg   = 'Hi NSS, I need ' . $need . ( '' !== $q ? ' for ' . $q . '. Which one fits, and what is the price?' : '. My laptop model is: ' );
    ?>
                    <form class="nss-finder" id="nss-finder" role="search" aria-label="Find a laptop part" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <input type="hidden" name="post_type" value="product">
                        <div class="nss-finder__fields">
                            <p>
                                <label for="nss-finder-part">Part</label>
                                <select id="nss-finder-part" name="nss_part">
                                    <option value="">Any part</option>
                                    <?php foreach ( $parts as $k => $x ) : $url = nss_rt_term_url( $k ); if ( '' === $url ) continue; ?>
                                    <option value="<?php echo esc_attr( $k ); ?>" data-one="<?php echo esc_attr( $x['one'] ); ?>" data-url="<?php echo esc_url( $url ); ?>"<?php if ( $k === $slug ) echo ' selected'; ?>><?php echo esc_html( $x['label'] ); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </p>
                            <p>
                                <label for="nss-finder-model">Laptop model or part number</label>
                                <input type="text" id="nss-finder-model" name="s" value="<?php echo esc_attr( $q ); ?>" autocomplete="off" placeholder="HP 15s, A1466, SR03XL">
                            </p>
                        </div>
                        <div class="nss-finder__go">
                            <a class="nss-btn nss-btn--wa" id="nss-finder-wa" href="<?php echo esc_url( nss_pp_wa( $msg ) ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Check fit on WhatsApp</a>
                            <button type="submit" class="nss-btn nss-btn--ink"><?php echo nss_pp_icon( 'search' ); ?> Search parts</button>
                        </div>
                        <p class="nss-finder__help"><a href="<?php echo esc_url( home_url( '/#model-number' ) ); ?>">Where is my model number?</a></p>
                    </form>
    <script>
    (function () {
        var form = document.getElementById('nss-finder');
        var part = document.getElementById('nss-finder-part'), model = document.getElementById('nss-finder-model'), wa = document.getElementById('nss-finder-wa');
        var base = wa.href.split('?')[0];
        function chosen(k) { return part.options[part.selectedIndex].getAttribute(k); }
        function sync() {
            var m = model.value.trim();
            wa.href = base + '?text=' + encodeURIComponent('Hi NSS, I need ' + (chosen('data-one') || 'a laptop part') + (m ? ' for ' + m + '. Which one fits, and what is the price?' : '. My laptop model is: '));
        }
        part.addEventListener('change', sync);
        model.addEventListener('input', sync);
        window.addEventListener('pageshow', sync);
        form.addEventListener('submit', function (e) {
            if (model.value.trim()) return;
            e.preventDefault();
            var url = chosen('data-url');
            if (url) location.href = url; else model.focus();
        });
    })();
    </script>
    <?php
}

function nss_home_hero( $parts, $f ) {
    ?>
        <section class="nss-hero">
            <div class="nss-wrap nss-hero__grid">
                <div class="nss-hero__copy">
                    <h1>Buy laptop parts online in India</h1>
                    <p class="nss-hero__lead">Screens, batteries, keyboards, chargers and motherboards for HP, Dell, Lenovo, Asus, Acer, MacBook and Surface. Send us your model and a technician confirms the right part before you pay.</p>
                    <?php nss_home_finder(); ?>
                    <p class="nss-hero__proof"><?php echo nss_pp_icon( 'star' ); ?> <strong><?php echo esc_html( $f['rating'] ); ?></strong> on Google from <?php echo esc_html( $f['reviews'] ); ?> reviews. <?php echo esc_html( $f['customers'] ); ?> customers since <?php echo (int) $f['since']; ?>.</p>
                </div>
                <nav class="nss-tiles" aria-label="Laptop parts by type">
                    <?php foreach ( $parts as $i => $x ) : $url = nss_rt_term_url( $x['slug'] ); if ( '' === $url ) continue; ?>
                    <a class="nss-tile" href="<?php echo esc_url( $url ); ?>">
                        <?php if ( $x['image'] ) echo nss_home_photo( $x['image'], array( 'loading' => 'eager', 'alt' => 'Laptop ' . strtolower( $x['label'] ), 'fetchpriority' => 0 === $i ? 'high' : 'auto', 'sizes' => '(max-width: 767px) 46vw, 240px' ) ); ?>
                        <span class="nss-tile__name"><?php echo esc_html( $x['label'] ); ?></span>
                        <?php if ( $x['from'] > 0 ) : ?><span class="nss-tile__price">from <?php echo nss_pp_money( $x['from'] ); ?></span><?php endif; ?>
                    </a>
                    <?php endforeach; ?>
                </nav>
            </div>
        </section>
    <?php
}

function nss_home_repairs( $rates, $f ) {
    $wa = nss_pp_wa( 'Hi NSS, I want to book a laptop repair. My laptop model and problem: ' );
    ?>
        <section class="nss-board" id="repairs">
            <div class="nss-wrap nss-board__grid">
                <div class="nss-board__side">
                    <h2>Laptop repair prices</h2>
                    <p>Starting prices, all brands. We check your laptop, confirm the final price and start only when you say yes. Book doorstep pickup or walk in at one of <?php echo (int) nss_sc_count(); ?> NSS centres.</p>
                    <div class="nss-board__cta">
                        <a class="nss-btn nss-btn--wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Book a repair</a>
                        <a class="nss-btn nss-btn--ghost" href="tel:<?php echo esc_attr( $f['phone_tel'] ); ?>"><?php echo nss_pp_icon( 'phone' ); ?> <?php echo esc_html( $f['phone_display'] ); ?></a>
                    </div>
                    <img class="nss-board__photo" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/home/repair-bench.jpg' ); ?>" alt="Laptop motherboard being repaired with a precision screwdriver" width="560" height="360" loading="lazy">
                </div>
                <ul class="nss-rates">
                    <?php foreach ( $rates as $r ) : ?>
                    <li><a href="<?php echo esc_url( $r['url'] ); ?>"><span><?php echo esc_html( $r['name'] ); ?></span><i aria-hidden="true"></i><b><?php echo $r['from'] > 0 ? nss_pp_money( $r['from'] ) : 'Ask us'; ?></b></a></li>
                    <?php endforeach; ?>
                </ul>
                <div class="nss-board__brands">
                    <h3>Repair prices by brand</h3>
                    <ul>
                        <?php foreach ( nss_rc_brands() as $b ) : ?>
                        <li><a href="<?php echo esc_url( home_url( '/' . $b['page'] . '/' ) ); ?>"><?php echo esc_html( $b['label'] ); ?></a></li>
                        <?php endforeach; ?>
                        <li><a href="<?php echo esc_url( nss_rc_url( 'hub' ) ); ?>">All brands</a></li>
                    </ul>
                </div>
            </div>
        </section>
    <?php
}

function nss_home_render() {
    $d       = nss_home_data();
    $f       = nss_pp_facts();
    $parts   = nss_rt_term_url( 'laptop-parts' );
    $refurb  = nss_rt_term_url( 'refurbished-laptops' );
    $macbook = nss_rt_term_url( 'macbook-spare-parts' );
    ?>
    <div class="nss-home">
        <?php nss_home_hero( $d['parts'], $f ); ?>

        <?php if ( $d['popular'] ) : ?>
        <section class="nss-hsec" id="parts">
            <div class="nss-wrap">
                <div class="nss-hhead">
                    <h2>Laptop parts in stock</h2>
                    <p>Free delivery across India, secure online payment and <span class="nss-nb">7-day</span> replacement for a faulty or wrong part.</p>
                    <?php if ( $parts ) : ?><a href="<?php echo esc_url( $parts ); ?>">See all laptop parts</a><?php endif; ?>
                </div>
                <?php nss_home_cards( $d['popular'] ); ?>
            </div>
        </section>
        <?php endif; ?>

        <?php if ( $d['macbook'] && $macbook ) : ?>
        <section class="nss-hsec nss-mac" id="macbook">
            <div class="nss-wrap nss-mac__grid">
                <div>
                    <h2>MacBook parts by model number</h2>
                    <p>Screens, batteries, keyboards, chargers and logic boards. The model number, such as A1466, is printed on the bottom case.</p>
                    <a class="nss-hlink" href="<?php echo esc_url( $macbook ); ?>">See all MacBook parts</a>
                </div>
                <ul class="nss-models">
                    <?php foreach ( $d['macbook'] as $code ) : ?>
                    <li><a href="<?php echo esc_url( home_url( '/?s=' . $code . '&post_type=product' ) ); ?>"><?php echo esc_html( $code ); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>
        <?php endif; ?>

        <?php if ( $d['rates'] ) nss_home_repairs( $d['rates'], $f ); ?>

        <?php if ( $d['refurb'] ) : ?>
        <section class="nss-hsec" id="refurbished">
            <div class="nss-wrap">
                <div class="nss-hhead">
                    <h2>Refurbished laptops</h2>
                    <p>Used laptops, checked and cleaned before sale. Tell us your budget and we will suggest one.</p>
                    <?php if ( $refurb ) : ?><a href="<?php echo esc_url( $refurb ); ?>">See all refurbished laptops</a><?php endif; ?>
                </div>
                <?php nss_home_cards( $d['refurb'] ); ?>
            </div>
        </section>
        <?php endif; ?>

        <section class="nss-hsec nss-find" id="model-number">
            <div class="nss-wrap">
                <div class="nss-hhead">
                    <h2>Where to find your model number</h2>
                    <p>Two laptops from one series can take different parts, so match the full model number.</p>
                </div>
                <ul class="nss-ways">
                    <li><h3>Under the laptop</h3><p>Read the sticker marked Model, P/N or Product No. On older laptops it can be under the battery.</p></li>
                    <li><h3>In Windows</h3><p>Press Windows and R, type <code>msinfo32</code> and press Enter. Note the System Model and System SKU.</p></li>
                    <li><h3>On the old part</h3><p>Batteries, screens, keyboards and chargers carry their own part number on a printed label.</p></li>
                </ul>
                <div class="nss-find__cta">
                    <p><strong>Still not sure?</strong> Send a photo of the sticker or the old part.</p>
                    <a class="nss-btn nss-btn--wa" href="<?php echo esc_url( nss_pp_wa( 'Hi NSS, please help me find the right part. I am sending a photo of my laptop sticker.' ) ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Send a photo</a>
                    <p><strong>Repair shop or reseller?</strong> Send your parts list for a bulk price.</p>
                    <a class="nss-btn nss-btn--line" href="<?php echo esc_url( nss_pp_wa( 'Hi NSS, I run a repair shop and need a bulk price for these parts: ' ) ); ?>" target="_blank" rel="noopener">Get a bulk quote</a>
                </div>
            </div>
        </section>

        <section class="nss-hsec nss-centres" id="centres">
            <div class="nss-wrap">
                <div class="nss-hhead">
                    <h2><?php echo (int) nss_sc_count(); ?> laptop service centres</h2>
                    <p>Walk in without an appointment. Open every day, Sundays with shorter hours.</p>
                    <a href="<?php echo esc_url( nss_sc_url() ); ?>">See addresses and directions</a>
                </div>
                <ul class="nss-clist">
                    <?php foreach ( nss_sc_centres() as $key => $c ) : $h = $c['hours'][0]; ?>
                    <li>
                        <h3><a href="<?php echo esc_url( nss_sc_url( $key ) ); ?>"><?php echo esc_html( $c['city'] ); ?></a></h3>
                        <p><?php echo esc_html( $c['area'] ); ?></p>
                        <p><?php echo esc_html( 'Mon to Sat, ' . nss_sc_time( $h[2] ) . ' to ' . nss_sc_time( $h[3] ) ); ?></p>
                        <a class="nss-clist__tel" href="tel:+91<?php echo esc_attr( $c['phone'] ); ?>"><?php echo esc_html( nss_sc_phone_display( $c['phone'] ) ); ?></a>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <p class="nss-centres__more">NSS partner centres serve <?php echo esc_html( nss_sc_partner_text() ); ?>.</p>
            </div>
        </section>

        <section class="nss-hsec nss-voices" id="reviews">
            <div class="nss-wrap nss-voices__grid">
                <div>
                    <h2>Customer reviews</h2>
                    <p class="nss-voices__score"><strong><?php echo esc_html( $f['rating'] ); ?></strong> <?php echo nss_pp_icon( 'star' ); ?></p>
                    <p>Google rating from <?php echo esc_html( $f['reviews'] ); ?> reviews.</p>
                </div>
                <?php foreach ( nss_home_reviews() as $r ) : ?>
                <figure><blockquote><?php echo esc_html( $r['text'] ); ?></blockquote><figcaption><?php echo esc_html( $r['name'] ); ?></figcaption></figure>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="nss-hsec nss-hfaq" id="faq">
            <div class="nss-wrap nss-hfaq__grid">
                <div>
                    <h2>Questions about parts and orders</h2>
                    <p>NSS Laptop Parts is the parts division of NSS Laptop Service Center, repairing laptops since <?php echo (int) $f['since']; ?>.</p>
                    <a class="nss-hlink" href="tel:<?php echo esc_attr( $f['phone_tel'] ); ?>">Call <?php echo esc_html( $f['phone_display'] ); ?></a>
                </div>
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
    </div>
    <?php
}
