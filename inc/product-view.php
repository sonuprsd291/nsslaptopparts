<?php
/**
 * NSS Laptop Parts - Product page
 *
 * Prints the whole product page from the theme (templates/product.php), in the
 * order a customer needs it: photo, name, price, buttons, facts, fit check,
 * description, then the content blocks from inc/product-page.php.
 *
 * Until 3.25.0 the parent theme's Elementor template printed the page and
 * scripts moved our blocks into it after loading. That template still serves
 * anything other than a simple product, and ?nss_classic=1.
 *
 * PHP 7.4 compatible.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_filter( 'template_include', 'nss_pv_template', 99 );
function nss_pv_template( $template ) {
    if ( ! nss_is_product() || ! function_exists( 'nss_sp_on' ) || ! nss_sp_on() || post_password_required() ) return $template;
    $product = nss_get_current_product();
    if ( ! $product || ! $product->is_type( 'simple' ) ) return $template;
    $own = get_stylesheet_directory() . '/templates/product.php';
    return file_exists( $own ) ? $own : $template;
}

add_action( 'wp_enqueue_scripts', 'nss_pv_assets', 25 );
function nss_pv_assets() {
    if ( ! nss_sp_lean() || ! nss_is_product() ) return;
    wp_enqueue_style( 'nss-product', get_stylesheet_directory_uri() . '/css/product.css', array( 'nss-child-style' ), wp_get_theme()->get( 'Version' ) );
}

/* Photo ids, the main photo first. */
function nss_pv_photos( $product ) {
    return array_values( array_unique( array_filter( array_map( 'intval', array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) ) ) ) );
}

function nss_pv_gallery( $product, $name ) {
    $photos = nss_pv_photos( $product );
    $n      = count( $photos );
    ?>
    <div class="nss-pv-gallery" data-nss-gallery>
        <?php if ( ! $n ) : ?>
        <div class="nss-pv-slides"><div class="nss-pv-slide"><?php echo wc_placeholder_img( 'woocommerce_single' ); ?></div></div>
        <?php else : ?>
        <div class="nss-pv-slides" tabindex="<?php echo $n > 1 ? '0' : '-1'; ?>" role="group" aria-label="Product photos">
            <?php foreach ( $photos as $i => $id ) : ?>
            <button type="button" class="nss-pv-slide" data-nss-zoom aria-label="Enlarge photo <?php echo (int) $i + 1; ?> of <?php echo (int) $n; ?>">
                <?php echo nss_product_photo( $id, 'woocommerce_single', array(
                    'alt'     => $i ? $name . ', photo ' . ( $i + 1 ) : $name,
                    'sizes'   => '(max-width: 767px) 100vw, 560px',
                    'loading' => $i ? 'lazy' : 'eager',
                ) + ( $i ? array() : array( 'fetchpriority' => 'high' ) ) ); ?>
            </button>
            <?php endforeach; ?>
        </div>
        <?php if ( $n > 1 ) : ?>
        <div class="nss-pv-thumbs">
            <?php foreach ( $photos as $i => $id ) : ?>
            <button type="button" data-nss-slide="<?php echo (int) $i; ?>" aria-label="Show photo <?php echo (int) $i + 1; ?>"<?php echo $i ? '' : ' aria-current="true"'; ?>><?php echo nss_product_photo( $id, 'woocommerce_gallery_thumbnail', array( 'alt' => '', 'sizes' => '72px', 'loading' => 'lazy' ) ); ?></button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <dialog class="nss-pv-zoom" aria-label="Enlarged photo"><button type="button" class="nss-pv-zoom__close" aria-label="Close"><?php echo nss_hf_svg( 'close', 24 ); ?></button><img alt=""></dialog>
        <?php endif; ?>
    </div>
    <?php
}

/* Whether a block of HTML has anything to read or see. */
function nss_pv_filled( $html ) {
    return '' !== trim( str_replace( '&nbsp;', '', strip_tags( (string) $html, '<img><iframe><video>' ) ) );
}

function nss_pv_render() {
    $c = nss_pp_ctx();
    if ( ! $c ) return;
    global $post;
    $product = $c['product'];
    $title   = get_the_title();
    $name    = wp_strip_all_tags( html_entity_decode( $title, ENT_QUOTES, 'UTF-8' ) );

    /* Our own blocks are printed below, so the summary filter and wp_footer must not repeat them. */
    nss_pp_claim( 'summary' );
    nss_pp_claim( 'content' );
    $short = (string) apply_filters( 'woocommerce_short_description', $post->post_excerpt );
    ob_start();
    the_content();
    $description = ob_get_clean();
    ?>
    <div class="nss-pv nss-pv--<?php echo esc_attr( $c['type'] ); ?>" id="product-<?php echo (int) $product->get_id(); ?>">
        <div class="nss-wrap">
            <nav class="nss-crumbs" aria-label="Breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span>
                <?php foreach ( nss_product_trail() as $step ) : ?>
                <a href="<?php echo esc_url( $step[1] ); ?>"><?php echo esc_html( html_entity_decode( $step[0], ENT_QUOTES, 'UTF-8' ) ); ?></a><span aria-hidden="true">/</span>
                <?php endforeach; ?>
                <span aria-current="page"><?php echo esc_html( $name ); ?></span>
            </nav>
            <?php if ( function_exists( 'woocommerce_output_all_notices' ) ) woocommerce_output_all_notices(); ?>

            <div class="nss-pv-top">
                <?php nss_pv_gallery( $product, $name ); ?>
                <div class="nss-pv-info">
                    <h1 class="nss-pv-title"><?php echo $title; // already filtered by WordPress ?></h1>
                    <p class="nss-pv-price">
                        <?php if ( $c['price'] > 0 ) : ?>
                        <?php if ( 'service' === $c['type'] ) : ?><small>From</small><?php endif; ?>
                        <strong><?php echo nss_pp_money( $c['price'] ); ?></strong>
                        <?php if ( $c['on_sale'] ) : ?><s><span class="screen-reader-text">Old price </span><?php echo nss_pp_money( $c['regular'] ); ?></s>
                        <span class="nss-saving__tag">You save <?php echo nss_pp_money( $c['regular'] - $c['price'] ); ?> (<?php echo (int) round( ( $c['regular'] - $c['price'] ) / $c['regular'] * 100 ); ?>%)</span><?php endif; ?>
                        <?php else : ?>
                        <strong>Price on request</strong>
                        <?php endif; ?>
                    </p>
                    <?php nss_pp_buybox( 'top' ); ?>
                    <?php if ( ! $product->is_in_stock() ) : ?><p class="nss-pv-out">Out of stock. Ask us and we will check when it is back.</p><?php endif; ?>
                    <?php nss_pp_actions( true ); ?>
                    <?php nss_pp_buybox( 'rest' ); ?>
                    <?php if ( nss_pv_filled( $short ) ) : ?>
                    <div class="nss-pv-short"><?php echo $short; // filtered like the parent theme does ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if ( nss_pv_filled( $description ) ) : ?>
        <section class="nss-section nss-pv-desc">
            <div class="nss-wrap nova-woocommerce-tabs">
                <h2 class="nss-h2">Description</h2>
                <div id="panel_description"><?php echo $description; ?></div>
            </div>
        </section>
        <?php endif; ?>

        <?php nss_pv_tabs( $product ); ?>
        <?php echo nss_pp_content_html(); ?>
    </div>
    <?php
    nss_pv_script();
}

/* Reviews, and any tab a plugin adds. The description has its own section. */
function nss_pv_tabs( $product ) {
    $tabs = apply_filters( 'woocommerce_product_tabs', array() );
    if ( ! is_array( $tabs ) ) return;
    unset( $tabs['description'] );
    foreach ( $tabs as $key => $tab ) {
        if ( empty( $tab['callback'] ) || ! is_callable( $tab['callback'] ) ) continue;
        ob_start();
        call_user_func( $tab['callback'], $key, $tab );
        $html = ob_get_clean();
        if ( ! nss_pv_filled( $html ) ) continue;
        /* Without reviews this is only the form to write one. */
        $open = 'reviews' !== $key || $product->get_review_count() > 0 || false !== strpos( $html, 'nss-gbp' );
        $head = 'reviews' === $key && ! $open ? 'Write a review' : wp_strip_all_tags( (string) ( isset( $tab['title'] ) ? $tab['title'] : '' ) );
        echo '<section class="nss-section nss-pv-tab nss-pv-tab--' . esc_attr( $key ) . '"><div class="nss-wrap nss-wrap--narrow">';
        if ( $open ) echo '<h2 class="nss-h2">' . esc_html( $head ) . '</h2>' . $html;
        else echo '<details class="nss-pv-write"><summary>' . esc_html( $head ) . nss_hf_svg( 'down', 18 ) . '</summary>' . $html . '</details>';
        echo '</div></section>';
    }
}

function nss_pv_script() {
    ?>
    <script>
    (function(){
        var box = document.querySelector('[data-nss-gallery]');
        if (!box) return;
        var slides = box.querySelector('.nss-pv-slides'), thumbs = [].slice.call(box.querySelectorAll('[data-nss-slide]'));
        var zoom = box.querySelector('dialog');
        thumbs.forEach(function(t, i){ t.addEventListener('click', function(){ slides.scrollTo({ left: i * slides.clientWidth, behavior: 'smooth' }); }); });
        if (thumbs.length) {
            var wait;
            slides.addEventListener('scroll', function(){
                clearTimeout(wait);
                wait = setTimeout(function(){
                    var at = Math.round(slides.scrollLeft / slides.clientWidth);
                    thumbs.forEach(function(t, i){ if (i === at) t.setAttribute('aria-current', 'true'); else t.removeAttribute('aria-current'); });
                }, 60);
            }, { passive: true });
        }
        if (!zoom || !zoom.showModal) return;
        box.addEventListener('click', function(e){
            var b = e.target.closest('[data-nss-zoom]');
            if (!b) return;
            var from = b.querySelector('img'), to = zoom.querySelector('img');
            to.src = from.src; to.alt = from.alt;
            zoom.showModal();
        });
        zoom.addEventListener('click', function(){ zoom.close(); });
    })();
    </script>
    <?php
}
