<?php
/**
 * Product search results.
 *
 * Used by the part finder on the homepage and the search box in the header.
 * nss_part=<category slug> limits the results to one kind of part. Parts and
 * laptops come first, repair listings below them. A search with no match offers
 * WhatsApp and the category instead of an empty page.
 *
 * Add nss_classic=1 to see the old results page.
 *
 * PHP 7.4 compatible.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'NSS_SEARCH_LIMIT', 60 );

/* slug => how one is called in a sentence, and the matching MacBook category. */
function nss_search_parts() {
    return array(
        'laptop-screens'           => array( 'label' => 'Screens', 'one' => 'a screen', 'mac' => 'macbook-display' ),
        'laptop-batteries'         => array( 'label' => 'Batteries', 'one' => 'a battery', 'mac' => 'macbook-battery' ),
        'laptop-keyboards'         => array( 'label' => 'Keyboards', 'one' => 'a keyboard', 'mac' => 'macbook-keyboard' ),
        'laptop-chargers-adapters' => array( 'label' => 'Chargers', 'one' => 'a charger', 'mac' => 'macbook-adapter' ),
        'laptop-motherboards'      => array( 'label' => 'Motherboards', 'one' => 'a motherboard', 'mac' => 'macbook-logicboard' ),
        'laptop-hinges-body-parts' => array( 'label' => 'Hinges and body', 'one' => 'a hinge or body part', 'mac' => 'macbook-hinge' ),
    );
}

/* The part chosen in the finder, or ''. */
function nss_search_part() {
    $slug = isset( $_GET['nss_part'] ) && is_string( $_GET['nss_part'] ) ? $_GET['nss_part'] : '';
    return array_key_exists( $slug, nss_search_parts() ) ? $slug : '';
}

function nss_search_is_new() {
    if ( is_admin() || ! is_search() || isset( $_GET['nss_classic'] ) ) return false;
    return 'product' === get_query_var( 'post_type' ) && function_exists( 'wc_get_product' );
}

function nss_search_tax_query( $slug ) {
    $parts = nss_search_parts();
    return array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => array( $slug, $parts[ $slug ]['mac'] ) );
}

add_action( 'pre_get_posts', 'nss_search_query', 99 );
function nss_search_query( $q ) {
    if ( is_admin() || ! $q->is_main_query() || ! $q->is_search() || 'product' !== $q->get( 'post_type' ) || isset( $_GET['nss_classic'] ) ) return;
    $q->set( 'posts_per_page', NSS_SEARCH_LIMIT );
    $slug = nss_search_part();
    if ( '' === $slug ) return;
    $tax   = array_filter( (array) $q->get( 'tax_query' ) );
    $tax[] = nss_search_tax_query( $slug );
    $q->set( 'tax_query', $tax );
}

/* A search that matches one product opens it (SR03XL). When a part was chosen
   too, show the results page, so the visitor can check the match. */
add_filter( 'woocommerce_redirect_single_search_result', 'nss_search_redirect' );
function nss_search_redirect( $go ) {
    if ( isset( $_GET['nss_part'] ) && '' !== $_GET['nss_part'] ) return false;
    /* More parts are listed for this model than the one the search found. */
    return $go && count( nss_mc_fits( nss_mc_model_in( nss_mc_clean( get_search_query( false ) ) ) ) ) > 1 ? false : $go;
}

add_filter( 'template_include', 'nss_search_template', 99 );
function nss_search_template( $template ) {
    if ( ! nss_search_is_new() ) return $template;
    $t = get_stylesheet_directory() . '/templates/product-search.php';
    return file_exists( $t ) ? $t : $template;
}

/* Full model codes such as "HP 15s-du3047tx" without the variant after the
   dash ("HP 15s"), or '' when there is nothing to shorten. */
function nss_search_shorter( $q ) {
    $short = preg_replace( '/\b([a-z]*\d+[a-z]*)-[a-z]*\d[a-z0-9]*\b/i', '$1', $q );
    return $short !== $q ? trim( (string) $short ) : '';
}

/* Best title matches first; splits parts and laptops from repair listings. */
function nss_search_split( $products, $q ) {
    $words = array_filter( preg_split( '/\s+/', strtolower( $q ) ) );
    $out   = array( 'items' => array(), 'repairs' => array() );
    $rank  = array();
    foreach ( array_values( $products ) as $i => $p ) {
        $title = strtolower( $p->get_name() );
        $hits  = 0;
        foreach ( $words as $w ) if ( false !== strpos( $title, $w ) ) $hits++;
        $rank[ $p->get_id() ] = $hits * 1000 - $i;
        $out[ nss_is_cost_page( $p ) ? 'repairs' : 'items' ][] = $p;
    }
    foreach ( $out as $k => $list ) {
        usort( $list, function ( $a, $b ) use ( $rank ) { return $rank[ $b->get_id() ] - $rank[ $a->get_id() ]; } );
        $out[ $k ] = $list;
    }
    return $out;
}

function nss_search_products( $ids ) {
    return array_values( array_filter( array_map( 'wc_get_product', $ids ), function ( $p ) { return $p && $p->is_visible(); } ) );
}

/* The results for the current request. */
function nss_search_results( $q, $slug ) {
    global $wp_query;
    $products = nss_search_products( wp_list_pluck( $wp_query->posts, 'ID' ) );
    $total    = (int) $wp_query->found_posts;
    $close    = '';
    /* Parts listed for this model, also when the shop search misses them. */
    $clean    = nss_mc_clean( $q );
    $model    = nss_mc_model_in( $clean );
    $part     = '' !== $slug ? $slug : nss_mc_part_in( $clean );
    $fit      = '' !== $model ? nss_mc_fits( $model, $part ) : array();
    if ( ! $products && ! $fit && '' !== nss_search_shorter( $q ) ) {
        $args = array( 'post_type' => 'product', 'post_status' => 'publish', 's' => nss_search_shorter( $q ), 'posts_per_page' => NSS_SEARCH_LIMIT, 'fields' => 'ids' );
        if ( '' !== $slug ) $args['tax_query'] = array( nss_search_tax_query( $slug ) );
        $more     = new WP_Query( $args );
        $products = nss_search_products( $more->posts );
        $total    = (int) $more->found_posts;
        if ( $products ) $close = nss_search_shorter( $q );
    }
    $rest = array_filter( $products, function ( $p ) use ( $fit ) { return ! isset( $fit[ $p->get_id() ] ); } );
    $out  = nss_search_split( $rest, '' !== $close ? $close : $q );
    if ( ! $out['items'] && ! $fit ) $out['items'] = nss_search_products( array_keys( nss_mc_general( $model, $part ) ) );
    if ( ! $out['repairs'] ) $out['repairs'] = nss_search_products( array_keys( nss_mc_repair( $model, $part ) ) );
    return $out + array( 'fit' => $fit, 'fits' => nss_search_products( array_keys( $fit ) ), 'model' => $model, 'close' => $close, 'total' => $total );
}

/* Enquiry form for a part we do not list. js/model-check.js fills in what the
   customer searched for. */
function nss_search_request( $model, $slug ) {
    $form = function_exists( 'nss_pp_gf_html' ) ? nss_pp_gf_html() : '';
    if ( '' === $form ) return;
    $one = '' !== $slug ? nss_search_parts()[ $slug ]['one'] : 'a part';
    ?>
        <section class="nss-wrap nss-request nss-form" id="nss-request" data-need="<?php echo esc_attr( 'I need ' . $one . ( '' !== $model ? ' for ' . $model : '' ) ); ?>">
            <h2>Request this part</h2>
            <p>We call you back with the price and availability.</p>
            <?php echo $form; // Gravity Forms output is already escaped ?>
        </section>
    <?php
}

function nss_search_render() {
    $q       = trim( (string) get_search_query( false ) );
    $slug    = nss_search_part();
    $parts   = nss_search_parts();
    $r       = nss_search_results( $q, $slug );
    $label   = '' !== $slug ? $parts[ $slug ]['label'] : '';
    $cat_url = '' !== $slug ? nss_rt_term_url( $slug ) : home_url( '/laptop-parts/' );
    $found   = $r['fits'] || $r['items'];
    ?>
    <div class="nss-home nss-results">
        <section class="nss-wrap nss-results__head">
            <h1><?php echo esc_html( $found ? ( '' !== $label ? $label : 'Results' ) : ( '' !== $label ? 'No ' . strtolower( $label ) . ' listed' : 'Nothing listed' ) ); ?> for “<?php echo esc_html( $q ); ?>”</h1>
            <?php if ( ! $found ) : ?>
            <p>We source parts for most laptops. Send us the model on WhatsApp, or leave your details below. A technician checks which part fits and tells you the price.</p>
            <?php elseif ( $r['fits'] ) : ?>
            <p><?php echo 1 === count( $r['fits'] ) ? 'One part is' : count( $r['fits'] ) . ' parts are'; ?> listed for this model or a close one. Read the note on each part before you order.</p>
            <?php elseif ( '' !== $r['close'] ) : ?>
            <p>We have no exact match, so these are for <?php echo esc_html( $r['close'] ); ?>. Check the fit with us before you order.</p>
            <?php elseif ( $r['total'] > NSS_SEARCH_LIMIT ) : ?>
            <p>Showing <?php echo (int) NSS_SEARCH_LIMIT; ?> of <?php echo (int) $r['total']; ?>. Add the model number to narrow this down.</p>
            <?php else : ?>
            <p>Not sure which one fits? Send us the model and a technician confirms it before you pay.</p>
            <?php endif; ?>
            <?php nss_home_finder( $slug, $q ); ?>
            <?php if ( preg_match( '/\d/', $r['model'] ) ) : ?><p><button type="button" class="nss-remember" data-nss-remember="<?php echo esc_attr( $r['model'] ); ?>" hidden>Remember <?php echo esc_html( $r['model'] ); ?> as my laptop</button></p><?php endif; ?>
            <?php if ( ! $found ) : ?><p><a class="nss-hlink" href="<?php echo esc_url( $cat_url ); ?>">See all <?php echo esc_html( '' !== $label ? strtolower( $label ) : 'laptop parts' ); ?></a></p><?php endif; ?>
        </section>
        <?php if ( $r['fits'] ) : ?>
        <section class="nss-wrap nss-results__items">
            <h2>Parts for <?php echo esc_html( $r['model'] ); ?></h2>
            <ul class="nss-hgrid">
                <?php foreach ( $r['fits'] as $p ) nss_home_card( $p, home_url( '/' ), nss_mc_badge( $r['fit'][ $p->get_id() ] ) ); ?>
            </ul>
        </section>
        <?php endif; ?>
        <?php if ( ! $found ) nss_search_request( $r['model'], '' !== $slug ? $slug : nss_mc_part_in( $q ) ); ?>
        <?php if ( $r['items'] ) : ?>
        <section class="nss-wrap nss-results__items" aria-label="Products">
            <?php if ( $r['fits'] ) : ?><h2>Other results</h2><?php endif; ?>
            <ul class="nss-hgrid">
                <?php foreach ( $r['items'] as $p ) nss_home_card( $p, home_url( '/' ) ); ?>
            </ul>
        </section>
        <?php endif; ?>
        <?php if ( $r['repairs'] ) : ?>
        <section class="nss-wrap nss-results__repairs">
            <h2>Repair prices</h2>
            <ul>
                <?php foreach ( $r['repairs'] as $p ) : ?>
                <li><a href="<?php echo esc_url( get_permalink( $p->get_id() ) ); ?>"><span><?php echo esc_html( nss_pd_feed_title( $p->get_id(), $p->get_name() ) ); ?></span><b><?php echo (float) $p->get_price() > 0 ? 'from ' . nss_pp_money( $p->get_price() ) : 'Ask us'; ?></b></a></li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php endif; ?>
    </div>
    <?php
}
