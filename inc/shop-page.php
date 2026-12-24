<?php
/**
 * NSS shop page (/shop/).
 *
 * Replaces the Kitify archive on the main shop page with the same card grid
 * used on the Laptop Parts category pages. WooCommerce's main query still
 * drives the products, sorting (?orderby=) and pagination.
 * Product search results keep the theme template.
 * Add ?nss_classic=1 to see the old theme layout.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function nss_shop_is_page() {
    return function_exists( 'is_shop' ) && is_shop() && ! is_search();
}

add_filter( 'template_include', 'nss_shop_template', 99 );
function nss_shop_template( $template ) {
    if ( isset( $_GET['elementor-preview'] ) || isset( $_GET['nss_classic'] ) || ! nss_shop_is_page() ) return $template;
    $t = get_stylesheet_directory() . '/templates/shop.php';
    return file_exists( $t ) ? $t : $template;
}

add_filter( 'loop_shop_per_page', 'nss_shop_per_page', 30 );
function nss_shop_per_page( $n ) {
    return nss_shop_is_page() ? 24 : $n;
}

/* Title + description, only when Rank Math has none saved for the shop page. */
function nss_shop_meta_saved( $key ) {
    $id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0;
    return $id > 0 && '' !== trim( (string) get_post_meta( $id, $key, true ) );
}
add_filter( 'rank_math/frontend/title', 'nss_shop_seo_title', 26 );
function nss_shop_seo_title( $title ) {
    if ( ! nss_shop_is_page() || nss_shop_meta_saved( 'rank_math_title' ) ) return $title;
    $paged = max( 1, (int) get_query_var( 'paged' ) );
    return 'Shop Laptop Parts, Refurbished Laptops & Repairs' . ( $paged > 1 ? ' - Page ' . $paged : '' ) . ' | NSS Laptop Parts';
}
add_filter( 'rank_math/frontend/description', 'nss_shop_seo_description', 26 );
function nss_shop_seo_description( $desc ) {
    if ( ! nss_shop_is_page() || nss_shop_meta_saved( 'rank_math_description' ) ) return $desc;
    return 'Shop laptop spare parts, MacBook parts and refurbished laptops online. Free delivery across India, online payment and 7-day replacement. Ask us on WhatsApp if you are not sure which part fits.';
}

/* Section chips shown under the shop heading. Only terms that exist are shown. */
function nss_shop_chips() {
    $out = array();
    foreach ( array(
        'laptop-parts'        => 'Laptop parts',
        'macbook-spare-parts' => 'MacBook parts',
        'refurbished-laptops' => 'Refurbished laptops',
    ) as $slug => $label ) {
        $t = get_term_by( 'slug', $slug, 'product_cat' );
        if ( $t && ! is_wp_error( $t ) && $t->count > 0 ) $out[] = array( 'label' => $label, 'url' => get_term_link( $t ), 'n' => (int) $t->count );
    }
    $hub = function_exists( 'nss_rc_hub_slug' ) ? nss_rc_hub_slug() : 'laptop-repair-cost';
    $out[] = array( 'label' => 'Repair cost by brand', 'url' => home_url( '/' . $hub . '/' ), 'n' => 0 );
    return $out;
}

function nss_shop_render() {
    global $wp_query;
    $f     = function_exists( 'nss_pp_facts' ) ? nss_pp_facts() : array( 'wa' => '919711308884' );
    $wa    = 'https://wa.me/' . $f['wa'] . '?text=' . rawurlencode( 'Hi NSS, I am looking for a laptop part. My laptop model is: ' );
    $total = (int) $wp_query->found_posts;
    $paged = max( 1, (int) get_query_var( 'paged' ) );
    $per   = (int) $wp_query->get( 'posts_per_page' );
    $from  = $total ? ( $paged - 1 ) * $per + 1 : 0;
    $to    = min( $total, $paged * $per );
    $order = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : '';
    $base  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
    $sorts = array(
        ''           => 'Recommended',
        'popularity' => 'Most popular',
        'date'       => 'Newest',
        'price'      => 'Price: low to high',
        'price-desc' => 'Price: high to low',
    );
    ?>
    <div class="nss-page-content nss-cat nss-shop">
        <section class="nss-cat-hero">
            <div class="nss-wrap">
                <nav class="nss-crumbs" aria-label="Breadcrumb">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span>
                    <span aria-current="page">Shop</span>
                </nav>
                <div class="nss-cat-hero__grid">
                    <div>
                        <h1 class="nss-rc-h1">Laptop Parts &amp; Accessories</h1>
                        <p class="nss-lead">Spare parts, MacBook parts and refurbished laptops from NSS Laptop Service Center, repairing laptops since <?php echo (int) ( isset( $f['since'] ) ? $f['since'] : 2012 ); ?>. Every part is checked before dispatch.</p>
                        <ul class="nss-cat-usp">
                            <li><?php echo nss_pp_icon( 'truck' ); ?> Free delivery across India</li>
                            <li><?php echo nss_pp_icon( 'card' ); ?> Prepaid orders only</li>
                            <li><?php echo nss_pp_icon( 'return' ); ?> 7-day replacement</li>
                        </ul>
                    </div>
                    <a class="nss-cat-help" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener">
                        <span class="nss-cat-help__ic"><?php echo nss_pp_wa_svg( 22 ); ?></span>
                        <span><strong>Not sure which part fits?</strong>Send your laptop model number. We'll confirm the right part before you order.</span>
                        <span class="nss-cat-help__go" aria-hidden="true">&rarr;</span>
                    </a>
                </div>
                <nav class="nss-cat-chips" aria-label="Shop sections">
                    <a href="<?php echo esc_url( $base ); ?>" class="is-active" aria-current="page">All products</a>
                    <?php foreach ( nss_shop_chips() as $c ) : ?>
                    <a href="<?php echo esc_url( $c['url'] ); ?>"><?php echo esc_html( $c['label'] ); ?><?php if ( $c['n'] ) : ?> <span><?php echo (int) $c['n']; ?></span><?php endif; ?></a>
                    <?php endforeach; ?>
                </nav>
            </div>
        </section>

        <section class="nss-section nss-cat-shop" id="nss-cat-products">
            <div class="nss-wrap">
                <form class="nss-cat-toolbar" method="get" action="<?php echo esc_url( $base ); ?>">
                    <p class="nss-cat-count"><?php if ( $total ) : ?>Showing <strong><?php echo (int) $from; ?>&ndash;<?php echo (int) $to; ?></strong> of <?php echo (int) $total; ?> products<?php endif; ?></p>
                    <label class="nss-cat-sort">
                        <span class="screen-reader-text">Sort by</span>
                        <select name="orderby" onchange="this.form.submit()">
                            <?php foreach ( $sorts as $k => $label ) : ?>
                            <option value="<?php echo esc_attr( $k ); ?>"<?php selected( $order, $k ); ?>><?php echo esc_html( $label ); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <noscript><button type="submit" class="nss-btn nss-btn--line">Sort</button></noscript>
                </form>

                <?php if ( have_posts() ) : ?>
                <ul class="nss-cat-grid">
                    <?php
                    $i = 0;
                    while ( have_posts() ) {
                        the_post();
                        $p = wc_get_product( get_the_ID() );
                        if ( $p ) nss_cat_card( $p, $i++, $base );
                    }
                    wp_reset_postdata();
                    ?>
                </ul>
                <?php
                $links = paginate_links( array(
                    'base'      => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
                    'format'    => '',
                    'current'   => $paged,
                    'total'     => (int) $wp_query->max_num_pages,
                    'prev_text' => '&larr; Previous',
                    'next_text' => 'Next &rarr;',
                    'mid_size'  => 1,
                    'type'      => 'list',
                ) );
                if ( $links ) echo '<nav class="nss-pager" aria-label="Pages">' . $links . '</nav>';
                ?>
                <?php else : ?>
                <div class="nss-rc-empty">
                    <p>No products found. Send your laptop model number and we'll check availability and price.</p>
                    <a class="nss-btn nss-btn--wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Ask on WhatsApp</a>
                </div>
                <?php endif; ?>

                <div class="nss-cat-cant">
                    <div><strong>Can't find your part?</strong><span>We source parts for most laptop models. Send your model number and we'll check.</span></div>
                    <a class="nss-btn nss-btn--wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Ask on WhatsApp</a>
                </div>
            </div>
        </section>

        <?php if ( function_exists( 'nss_render_why_nss' ) ) nss_render_why_nss(); ?>
    </div>
    <?php
}
