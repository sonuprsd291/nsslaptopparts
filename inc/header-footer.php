<?php
/**
 * NSS Laptop Parts - Site header and footer
 *
 * Server-side replacement for the Kitify header (Elementor template 541)
 * and the Elementor Header & Footer Builder footer (template 10555).
 * Our markup is injected into the page HTML before it is sent, so there
 * is no flash or layout shift. The old header/footer are hidden only when
 * ours is present (the hide rules ship inside our header markup).
 *
 * Menu: assign a menu to "NSS Header Menu" in Appearance > Menus to edit
 * it without code. Until then the built-in list below is used.
 *
 * Escape hatch: add ?nss_classic=1 to any URL to see the old header/footer.
 *
 * PHP 7.4 compatible.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =====================================================
   SETUP
   ===================================================== */
add_action( 'after_setup_theme', 'nss_hf_register_menus' );
function nss_hf_register_menus() {
    register_nav_menus( array( 'nss_primary' => 'NSS Header Menu' ) );
}

/* Cart count refreshes after AJAX add to cart. */
add_filter( 'woocommerce_add_to_cart_fragments', 'nss_hf_cart_fragment' );
function nss_hf_cart_fragment( $fragments ) {
    $fragments['span.nss-cart-count'] = nss_hf_cart_count_html();
    return $fragments;
}
add_action( 'wp_enqueue_scripts', 'nss_hf_scripts', 30 );
function nss_hf_scripts() {
    if ( function_exists( 'WC' ) ) wp_enqueue_script( 'wc-cart-fragments' );
    /* Wishlist removed from the storefront. */
    wp_dequeue_script( 'yith-wcwl-add-to-wishlist' );
    wp_dequeue_style( 'yith-wcwl-main' );
    wp_dequeue_style( 'yith-wcwl-font-awesome' );
}

function nss_hf_cart_count_html() {
    $n = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
    return '<span class="nss-cart-count' . ( $n ? '' : ' is-empty' ) . '" aria-label="' . esc_attr( $n . ' items in cart' ) . '">' . $n . '</span>';
}

function nss_hf_facts() {
    $f = function_exists( 'nss_pp_facts' ) ? nss_pp_facts() : array(
        'phone_display' => '+91 97113 08884', 'phone_tel' => '+919711308884', 'wa' => '919711308884',
        'since' => 2012, 'customers' => '50,000+', 'rating' => '4.8', 'reviews' => '4,000+', 'cities' => array(),
    );
    $f['email']   = 'support@nsslaptopparts.in';
    $f['address'] = 'A 357, Gulab Bagh, Uttam Nagar, Near Nawada Metro Station Gate No 3, New Delhi 110059';
    return $f;
}

/* =====================================================
   MENU DATA
   ===================================================== */
function nss_hf_menu() {
    if ( has_nav_menu( 'nss_primary' ) ) {
        $locations = get_nav_menu_locations();
        $items = wp_get_nav_menu_items( $locations['nss_primary'] );
        if ( $items ) {
            $tree = array();
            $byid = array();
            foreach ( $items as $it ) {
                $byid[ $it->ID ] = array( 't' => $it->title, 'u' => $it->url, 'c' => array() );
            }
            foreach ( $items as $it ) {
                if ( $it->menu_item_parent && isset( $byid[ $it->menu_item_parent ] ) ) {
                    $byid[ $it->menu_item_parent ]['c'][] = &$byid[ $it->ID ];
                }
            }
            foreach ( $items as $it ) {
                if ( ! $it->menu_item_parent ) $tree[] = $byid[ $it->ID ];
            }
            return $tree;
        }
    }
    $h = 'home_url';
    return array(
        array( 't' => 'Laptop Parts', 'u' => $h( '/laptop-parts/' ), 'c' => array(
            array( 't' => 'Laptop Screens', 'u' => $h( '/laptop-screens/' ) ),
            array( 't' => 'Laptop Keyboards', 'u' => $h( '/laptop-keyboards/' ) ),
            array( 't' => 'Laptop Batteries', 'u' => $h( '/laptop-batteries/' ) ),
            array( 't' => 'Chargers & Adapters', 'u' => $h( '/laptop-chargers-adapters/' ) ),
            array( 't' => 'Motherboards', 'u' => $h( '/laptop-motherboards/' ) ),
            array( 't' => 'Hinges & Body Parts', 'u' => $h( '/laptop-hinges-body-parts/' ) ),
            array( 't' => 'All laptop parts', 'u' => $h( '/laptop-parts/' ) ),
        ) ),
        array( 't' => 'Refurbished Laptops', 'u' => $h( '/refurbished-laptops/' ), 'c' => array(
            array( 't' => 'By brand', 'u' => $h( '/by-brand/' ) ),
            array( 't' => 'By price range', 'u' => $h( '/by-price-range/' ) ),
            array( 't' => 'By configuration', 'u' => $h( '/by-configuration/' ) ),
            array( 't' => 'All refurbished laptops', 'u' => $h( '/refurbished-laptops/' ) ),
        ) ),
        array( 't' => 'Repair Cost', 'u' => $h( '/laptop-repair-cost/' ), 'wide' => true, 'c' => nss_hf_repair_menu() ),
        array( 't' => 'Locations', 'u' => $h( '/laptop-service-centres/' ), 'wide' => true, 'c' => nss_hf_locations_menu() ),
        array( 't' => 'Shop', 'u' => $h( '/shop/' ) ),
        array( 't' => 'About', 'u' => $h( '/about-us/' ) ),
        array( 't' => 'Contact', 'u' => $h( '/contact-us/' ) ),
    );
}

/* Locations dropdown: the 9 NSS service centres, then the city repair pages. */
function nss_hf_locations_menu() {
    $h = 'home_url';
    $items = array();
    if ( function_exists( 'nss_sc_centres' ) ) {
        $items[] = array( 'h' => 'NSS service centres' );
        foreach ( nss_sc_centres() as $key => $c ) {
            $label = preg_replace( '/^NSS\s+/', '', $c['name'] );
            $label = str_replace( array( ' West', ' - Dadar', ' - Vashi', ' - Wakad' ), array( '', ' (Dadar)', ' (Vashi)', ' (Wakad)' ), $label );
            $items[] = array( 't' => $label, 'u' => nss_sc_url( $key ) );
        }
        $items[] = array( 't' => 'All centres with addresses', 'u' => nss_sc_url(), 'all' => true );
        $items[] = array( 'h' => 'Laptop repair by city' );
    }
    $items[] = array( 't' => 'Delhi NCR', 'u' => $h( '/laptop-repair-in-delhi-ncr/' ) );
    $items[] = array( 't' => 'Mumbai', 'u' => $h( '/laptop-repair-in-mumbai/' ) );
    $items[] = array( 't' => 'Pune', 'u' => $h( '/laptop-repair-in-pune/' ) );
    $items[] = array( 't' => 'Bangalore', 'u' => $h( '/laptop-repair-in-bangalore/' ) );
    return $items;
}

/* The 14 repair-by-problem price pages (inc/repair-types.php). slug => link text */
function nss_hf_repair_types() {
    return array(
        'laptop-screen'                      => 'Screen replacement cost',
        'laptop-battery'                     => 'Battery replacement cost',
        'laptop-keyboard'                    => 'Keyboard replacement cost',
        'laptop-motherboard'                 => 'Motherboard repair cost',
        'laptop-hinge'                       => 'Hinge repair cost',
        'laptop-body'                        => 'Body repair cost',
        'laptop-power-button-jack-ic'        => 'Charging port repair cost',
        'laptop-fan'                         => 'Fan repair cost',
        'laptop-touchpad'                    => 'Touchpad repair cost',
        'laptop-speaker'                     => 'Speaker repair cost',
        'laptop-headphone-jack'              => 'Headphone jack repair cost',
        'laptop-hard-drive'                  => 'Hard drive and SSD cost',
        'laptop-upgrade'                     => 'RAM and SSD upgrade cost',
        'laptop-hardware-repair-diagnostics' => 'Diagnostics cost',
    );
}

/* Repair Cost dropdown: prices by problem, then by brand. */
function nss_hf_repair_menu() {
    $items = array( array( 'h' => 'By problem' ) );
    foreach ( nss_hf_repair_types() as $slug => $label ) {
        $items[] = array( 't' => $label, 'u' => home_url( '/' . $slug . '/' ) );
    }
    $items[] = array( 'h' => 'By brand' );
    if ( function_exists( 'nss_rc_brands' ) ) {
        foreach ( nss_rc_brands() as $key => $b ) {
            $items[] = array( 't' => nss_rc_title( $key ), 'u' => nss_rc_url( $key ) );
        }
    }
    $items[] = array( 't' => 'All repair prices', 'u' => home_url( '/laptop-repair-cost/' ), 'all' => true );
    return $items;
}

function nss_hf_svg( $name, $size = 20 ) {
    $p = array(
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
        'cart'   => '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/>',
        'phone'  => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8.1 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
        'menu'   => '<path d="M3 6h18M3 12h18M3 18h18"/>',
        'close'  => '<path d="M18 6 6 18M6 6l12 12"/>',
        'down'   => '<path d="m6 9 6 6 6-6"/>',
        'mail'   => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/>',
        'pin'    => '<path d="M12 22s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/>',
        'truck'  => '<path d="M1 3h15v13H1z"/><path d="M16 8h4l3 3v5h-7z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
        'card'   => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/>',
        'cash'   => '<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/>',
        'return' => '<path d="M3 7v6h6"/><path d="M3 13a9 9 0 1 0 3-7.7L3 8"/>',
        'star'   => '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>',
        'tool'   => '<path d="M14.7 6.3a4 4 0 0 0 5 5L22 13.6 13.6 22l-2.3-2.3a4 4 0 0 0-5-5L4 12.4 12.4 4z"/>',
    );
    if ( 'wa' === $name ) {
        return function_exists( 'nss_pp_wa_svg' ) ? nss_pp_wa_svg( $size ) : '';
    }
    $fill = 'star' === $name ? 'currentColor' : 'none';
    return '<svg width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="' . $fill . '" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ( isset( $p[ $name ] ) ? $p[ $name ] : '' ) . '</svg>';
}

function nss_hf_wa_link( $msg = 'Hi NSS, I need help with my laptop.' ) {
    $f = nss_hf_facts();
    return 'https://wa.me/' . $f['wa'] . '?text=' . rawurlencode( $msg );
}

function nss_hf_logo_url() {
    return function_exists( 'nss_logo_url' ) ? nss_logo_url() : content_url( '/uploads/2023/10/nss-logo-new.png' );
}

function nss_hf_current( $url ) {
    if ( ! $url ) return false;
    $req  = trailingslashit( strtok( (string) $_SERVER['REQUEST_URI'], '?' ) );
    $path = trailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) );
    return '/' !== $path && $req === $path;
}

/* =====================================================
   HEADER
   ===================================================== */
function nss_hf_header_html() {
    $f    = nss_hf_facts();
    $menu = nss_hf_menu();
    $tel  = 'tel:' . $f['phone_tel'];
    $cart = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
    $q    = get_search_query();
    ob_start();
    ?>
<style id="nss-hf-switch">.kitify-site-wrapper>.elementor-location-header,.kitify-site-wrapper>[data-elementor-type="header"],#colophon,.nova-footer,.elementor-location-footer{display:none!important}</style>
<a class="nss-skip" href="#nss-main-start">Skip to content</a>
<div class="nss-topbar" role="note">
    <div class="nss-container nss-topbar__in">
        <ul class="nss-topbar__usp">
            <li><?php echo nss_hf_svg( 'truck', 15 ); ?> Free delivery across India</li>
            <li><?php echo nss_hf_svg( 'card', 15 ); ?> Prepaid orders only</li>
            <li><?php echo nss_hf_svg( 'return', 15 ); ?> 7-day replacement</li>
            <li class="nss-topbar__rating"><?php echo nss_hf_svg( 'star', 14 ); ?> <?php echo esc_html( $f['rating'] ); ?> on Google &middot; <?php echo esc_html( $f['reviews'] ); ?> reviews</li>
        </ul>
        <div class="nss-topbar__links">
            <a href="<?php echo esc_url( nss_hf_wa_link() ); ?>" target="_blank" rel="noopener"><?php echo nss_hf_svg( 'wa', 14 ); ?> WhatsApp</a>
            <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Help &amp; contact</a>
        </div>
    </div>
</div>
<header class="nss-header" id="nss-header">
    <div class="nss-container nss-header__main">
        <button type="button" class="nss-iconbtn nss-burger" aria-controls="nss-drawer" aria-expanded="false" aria-label="Open menu"><?php echo nss_hf_svg( 'menu', 24 ); ?></button>
        <a class="nss-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="NSS Laptop Parts home">
            <img src="<?php echo esc_url( nss_hf_logo_url() ); ?>" alt="NSS Laptop Parts" width="222" height="30" fetchpriority="high">
        </a>
        <form class="nss-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" id="nss-search">
            <label class="screen-reader-text" for="nss-search-input">Search products</label>
            <input type="search" id="nss-search-input" name="s" value="<?php echo esc_attr( $q ); ?>" placeholder="Search parts, e.g. HP 15s battery" autocomplete="off">
            <input type="hidden" name="post_type" value="product">
            <button type="submit" aria-label="Search"><?php echo nss_hf_svg( 'search', 20 ); ?></button>
        </form>
        <div class="nss-header__actions">
            <a class="nss-hcall" href="<?php echo esc_attr( $tel ); ?>">
                <span class="nss-hcall__ic"><?php echo nss_hf_svg( 'phone', 18 ); ?></span>
                <span class="nss-hcall__txt"><small>Talk to an expert</small><strong><?php echo esc_html( $f['phone_display'] ); ?></strong></span>
            </a>
            <button type="button" class="nss-iconbtn nss-search-toggle" aria-controls="nss-search" aria-expanded="false" aria-label="Search"><?php echo nss_hf_svg( 'search', 22 ); ?></button>
            <a class="nss-iconbtn nss-cart" href="<?php echo esc_url( $cart ); ?>" aria-label="Cart"><?php echo nss_hf_svg( 'cart', 22 ); ?><?php echo nss_hf_cart_count_html(); ?></a>
        </div>
    </div>
    <nav class="nss-nav" aria-label="Main">
        <div class="nss-container nss-nav__in">
            <ul class="nss-menu">
            <?php foreach ( $menu as $i => $item ) :
                $has = ! empty( $item['c'] ); ?>
                <li class="nss-menu__item<?php echo $has ? ' has-sub' : ''; ?><?php echo nss_hf_current( $item['u'] ) ? ' is-current' : ''; ?>">
                    <?php if ( $item['u'] ) : ?>
                    <a href="<?php echo esc_url( $item['u'] ); ?>"<?php echo $has ? ' aria-haspopup="true"' : ''; ?>><?php echo esc_html( $item['t'] ); ?><?php echo $has ? nss_hf_svg( 'down', 14 ) : ''; ?></a>
                    <?php else : ?>
                    <button type="button" aria-haspopup="true"><?php echo esc_html( $item['t'] ); ?><?php echo nss_hf_svg( 'down', 14 ); ?></button>
                    <?php endif; ?>
                    <?php if ( $has ) : ?>
                    <ul class="nss-sub<?php echo ! empty( $item['wide'] ) ? ' nss-sub--wide' : ''; ?>">
                        <?php foreach ( $item['c'] as $sub ) : ?>
                        <?php if ( isset( $sub['h'] ) ) : ?>
                        <li class="nss-sub__h" role="presentation"><?php echo esc_html( $sub['h'] ); ?></li>
                        <?php else : ?>
                        <li<?php echo ! empty( $sub['all'] ) ? ' class="nss-sub__all"' : ''; ?>><a href="<?php echo esc_url( $sub['u'] ); ?>"><?php echo esc_html( $sub['t'] ); ?></a></li>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
            </ul>
            <a class="nss-nav__cta" href="<?php echo esc_url( nss_hf_wa_link( 'Hi NSS, I want to book a laptop repair. My laptop model is: ' ) ); ?>" target="_blank" rel="noopener"><?php echo nss_hf_svg( 'tool', 16 ); ?> Book a repair</a>
        </div>
    </nav>
</header>
<?php if ( function_exists( 'nss_mc_bar' ) ) echo nss_mc_bar(); ?>

<div class="nss-drawer" id="nss-drawer" hidden>
    <div class="nss-drawer__overlay" data-nss-drawer-close></div>
    <div class="nss-drawer__panel" role="dialog" aria-modal="true" aria-label="Menu">
        <div class="nss-drawer__head">
            <img src="<?php echo esc_url( nss_hf_logo_url() ); ?>" alt="NSS Laptop Parts" width="170" height="23" loading="lazy">
            <button type="button" class="nss-iconbtn" data-nss-drawer-close aria-label="Close menu"><?php echo nss_hf_svg( 'close', 24 ); ?></button>
        </div>
        <nav class="nss-drawer__nav" aria-label="Mobile">
            <?php foreach ( $menu as $item ) : ?>
                <?php if ( ! empty( $item['c'] ) ) : ?>
                <details class="nss-drawer__group">
                    <summary><?php echo esc_html( $item['t'] ); ?><?php echo nss_hf_svg( 'down', 18 ); ?></summary>
                    <ul>
                        <?php foreach ( $item['c'] as $sub ) : ?>
                        <?php if ( isset( $sub['h'] ) ) : ?>
                        <li class="nss-drawer__h"><?php echo esc_html( $sub['h'] ); ?></li>
                        <?php else : ?>
                        <li><a href="<?php echo esc_url( $sub['u'] ); ?>"><?php echo esc_html( $sub['t'] ); ?></a></li>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </details>
                <?php else : ?>
                <a class="nss-drawer__link" href="<?php echo esc_url( $item['u'] ); ?>"><?php echo esc_html( $item['t'] ); ?></a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
        <div class="nss-drawer__foot">
            <a class="nss-dbtn nss-dbtn--wa" href="<?php echo esc_url( nss_hf_wa_link() ); ?>" target="_blank" rel="noopener"><?php echo nss_hf_svg( 'wa', 18 ); ?> WhatsApp us</a>
            <a class="nss-dbtn" href="<?php echo esc_attr( $tel ); ?>"><?php echo nss_hf_svg( 'phone', 18 ); ?> Call <?php echo esc_html( $f['phone_display'] ); ?></a>
            <p><?php echo nss_hf_svg( 'star', 14 ); ?> <?php echo esc_html( $f['rating'] ); ?> on Google from <?php echo esc_html( $f['reviews'] ); ?> reviews</p>
        </div>
    </div>
</div>
<span id="nss-main-start" tabindex="-1"></span>
<script>
(function(){
    var d=document, b=d.documentElement;
    var drawer=d.getElementById('nss-drawer'), burger=d.querySelector('.nss-burger');
    var header=d.getElementById('nss-header');
    function openD(){ drawer.hidden=false; requestAnimationFrame(function(){ drawer.classList.add('is-open'); }); burger.setAttribute('aria-expanded','true'); b.classList.add('nss-lock'); var c=drawer.querySelector('[data-nss-drawer-close].nss-iconbtn'); if(c) c.focus(); }
    function closeD(){ drawer.classList.remove('is-open'); burger.setAttribute('aria-expanded','false'); b.classList.remove('nss-lock'); setTimeout(function(){ drawer.hidden=true; },250); burger.focus(); }
    burger.addEventListener('click', openD);
    drawer.addEventListener('click', function(e){ if(e.target.closest('[data-nss-drawer-close]')) closeD(); });
    d.addEventListener('keydown', function(e){ if(e.key==='Escape'){ if(!drawer.hidden) closeD(); d.querySelectorAll('.nss-menu__item.is-open').forEach(function(li){ li.classList.remove('is-open'); }); } });
    var st=d.querySelector('.nss-search-toggle'), sf=d.getElementById('nss-search');
    st.addEventListener('click', function(){ var o=header.classList.toggle('search-open'); st.setAttribute('aria-expanded', o?'true':'false'); if(o) sf.querySelector('input').focus(); });
    d.querySelectorAll('.nss-menu__item.has-sub > button, .nss-menu__item.has-sub > a').forEach(function(t){
        t.addEventListener('click', function(e){ if(t.tagName==='BUTTON' || window.matchMedia('(hover: none)').matches){ var li=t.parentNode; if(t.tagName==='A' && li.classList.contains('is-open')) return; e.preventDefault(); var was=li.classList.contains('is-open'); d.querySelectorAll('.nss-menu__item.is-open').forEach(function(x){ x.classList.remove('is-open'); }); if(!was) li.classList.add('is-open'); } });
    });
    d.addEventListener('click', function(e){ if(!e.target.closest('.nss-menu__item')) d.querySelectorAll('.nss-menu__item.is-open').forEach(function(x){ x.classList.remove('is-open'); }); });
    var last=0; window.addEventListener('scroll', function(){ var y=window.pageYOffset; header.classList.toggle('is-scrolled', y>8); last=y; }, {passive:true});
})();
</script>
    <?php
    return ob_get_clean();
}

/* =====================================================
   FOOTER
   ===================================================== */
function nss_hf_footer_repair_links() {
    $links = array();
    if ( function_exists( 'nss_rc_brands' ) ) {
        foreach ( nss_rc_brands() as $key => $b ) $links[ $b['label'] . ' repair cost' ] = nss_rc_url( $key );
    }
    $links['All brands'] = home_url( '/laptop-repair-cost/' );
    return $links;
}

function nss_hf_footer_html() {
    $f   = nss_hf_facts();
    $tel = 'tel:' . $f['phone_tel'];
    $h   = 'home_url';
    $cols = array(
        'Shop' => array(
            'Laptop screens'      => $h( '/laptop-screens/' ),
            'Laptop keyboards'    => $h( '/laptop-keyboards/' ),
            'Laptop batteries'    => $h( '/laptop-batteries/' ),
            'Chargers & adapters' => $h( '/laptop-chargers-adapters/' ),
            'Motherboards'        => $h( '/laptop-motherboards/' ),
            'Refurbished laptops' => $h( '/refurbished-laptops/' ),
        ),
        'Repair cost' => nss_hf_footer_repair_links(),
        'Help' => array(
            'Contact us'             => $h( '/contact-us/' ),
            'About NSS'              => $h( '/about-us/' ),
            'Shipping policy'        => $h( '/shipping-policy/' ),
            'Return & refund policy' => $h( '/return-refund-policy/' ),
            'Privacy policy'         => $h( '/privacy-policy/' ),
            'Terms & conditions'     => $h( '/terms-conditions/' ),
            'Disclaimer'             => $h( '/disclaimer/' ),
        ),
    );
    ob_start();
    ?>
<footer class="nss-footer" id="nss-footer">
    <div class="nss-footer__trust">
        <div class="nss-container nss-trust">
            <div class="nss-trust__item"><?php echo nss_hf_svg( 'truck', 26 ); ?><div><strong>Free delivery</strong><span>Across India</span></div></div>
            <div class="nss-trust__item"><?php echo nss_hf_svg( 'card', 26 ); ?><div><strong>Prepaid orders</strong><span>UPI, cards, netbanking</span></div></div>
            <div class="nss-trust__item"><?php echo nss_hf_svg( 'return', 26 ); ?><div><strong>7-day replacement</strong><span>Faulty or wrong parts</span></div></div>
            <div class="nss-trust__item"><?php echo nss_hf_svg( 'star', 26 ); ?><div><strong><?php echo esc_html( $f['rating'] ); ?> on Google</strong><span><?php echo esc_html( $f['reviews'] ); ?> reviews</span></div></div>
        </div>
    </div>

    <div class="nss-footer__main">
        <div class="nss-container nss-footer__grid">
            <div class="nss-footer__brand">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nss-footer__logo"><img src="<?php echo esc_url( nss_hf_logo_url() ); ?>" alt="NSS Laptop Parts" width="200" height="27" loading="lazy"></a>
                <p>Laptop spare parts, refurbished laptops and repairs for HP, Dell, Lenovo, Acer, Asus, Apple and more. Serving <?php echo esc_html( $f['customers'] ); ?> customers since <?php echo (int) $f['since']; ?>.</p>
                <div class="nss-footer__cta">
                    <a class="nss-fbtn nss-fbtn--wa" href="<?php echo esc_url( nss_hf_wa_link() ); ?>" target="_blank" rel="noopener"><?php echo nss_hf_svg( 'wa', 18 ); ?> WhatsApp us</a>
                    <a class="nss-fbtn" href="<?php echo esc_attr( $tel ); ?>"><?php echo nss_hf_svg( 'phone', 18 ); ?> Call</a>
                </div>
            </div>

            <?php foreach ( $cols as $title => $links ) : ?>
            <details class="nss-footer__col" open>
                <summary><?php echo esc_html( $title ); ?><?php echo nss_hf_svg( 'down', 18 ); ?></summary>
                <ul>
                    <?php foreach ( $links as $label => $url ) : ?>
                    <li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
            <?php endforeach; ?>

            <details class="nss-footer__col nss-footer__col--wide" open>
                <summary>Repair cost by problem<?php echo nss_hf_svg( 'down', 18 ); ?></summary>
                <ul>
                    <?php foreach ( nss_hf_repair_types() as $slug => $label ) : ?>
                    <li><a href="<?php echo esc_url( home_url( '/' . $slug . '/' ) ); ?>"><?php echo esc_html( $label ); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>

            <div class="nss-footer__contact">
                <p class="nss-footer__h">Get in touch</p>
                <ul>
                    <li><?php echo nss_hf_svg( 'phone', 18 ); ?><a href="<?php echo esc_attr( $tel ); ?>"><?php echo esc_html( $f['phone_display'] ); ?></a></li>
                    <li><?php echo nss_hf_svg( 'mail', 18 ); ?><a href="mailto:<?php echo esc_attr( $f['email'] ); ?>"><?php echo esc_html( $f['email'] ); ?></a></li>
                    <li><?php echo nss_hf_svg( 'pin', 18 ); ?><a href="<?php echo esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( 'NSS Laptop Parts, ' . $f['address'] ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $f['address'] ); ?></a></li>
                </ul>
                <?php if ( function_exists( 'nss_sc_centres' ) ) : ?>
                <p class="nss-footer__h nss-footer__h--sub"><a href="<?php echo esc_url( nss_sc_url() ); ?>">NSS service centres (<?php echo (int) nss_sc_count(); ?>)</a></p>
                <p class="nss-footer__cities"><?php
                    $nss_sc_links = array();
                    foreach ( nss_sc_centres() as $nss_k => $nss_c ) {
                        $nss_sc_links[] = '<a href="' . esc_url( nss_sc_url( $nss_k ) ) . '">' . esc_html( 'Mumbai' === $nss_c['city'] ? 'Mumbai (' . $nss_c['area'] . ')' : $nss_c['city'] ) . '</a>';
                    }
                    echo implode( ' &middot; ', $nss_sc_links );
                ?></p>
                <p class="nss-footer__h nss-footer__h--sub">Partner service</p>
                <p class="nss-footer__cities"><?php echo esc_html( implode( ' · ', nss_sc_partner_cities() ) ); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="nss-footer__bottom">
        <div class="nss-container nss-footer__bottom-in">
            <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> NSS Laptop Parts. All rights reserved.</p>
            <ul class="nss-footer__pay" aria-label="Ways to pay"><li>UPI</li><li>Visa</li><li>Mastercard</li><li>RuPay</li><li>Netbanking</li></ul>
        </div>
    </div>
</footer>
<script>
(function(){ if (window.matchMedia('(max-width: 767px)').matches) document.querySelectorAll('.nss-footer__col[open]').forEach(function(el){ el.removeAttribute('open'); }); })();
</script>
    <?php
    return ob_get_clean();
}

/* =====================================================
   INJECTION
   ===================================================== */
function nss_hf_enabled() {
    if ( is_admin() || wp_doing_ajax() || is_feed() || is_embed() ) return false;
    if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) return false;
    if ( function_exists( 'is_customize_preview' ) && is_customize_preview() ) return false;
    if ( isset( $_GET['elementor-preview'] ) || isset( $_GET['nss_classic'] ) ) return false;
    return true;
}

/*
 * PHP does not allow ob_start() inside an output-buffer callback, and the
 * header/footer templates use ob_start(). So both are rendered here, BEFORE
 * the page buffer starts, and the callback only does string insertion.
 */
add_action( 'template_redirect', 'nss_hf_buffer_start', 99 );
function nss_hf_buffer_start() {
    if ( ! nss_hf_enabled() ) return;
    try {
        $GLOBALS['nss_hf_parts'] = array(
            'header' => nss_hf_header_html(),
            'footer' => nss_hf_footer_html(),
        );
    } catch ( Throwable $e ) {
        return;
    }
    ob_start( 'nss_hf_inject' );
}

function nss_hf_inject( $html ) {
    $original = $html;
    $out = nss_hf_inject_steps( $html );
    /* Never send an empty page: if any step failed (e.g. a regex returned null), send the original. */
    return ( is_string( $out ) && strlen( $out ) > 0.5 * strlen( (string) $original ) ) ? $out : $original;
}

function nss_hf_inject_steps( $html ) {
    try {
        $html = nss_hf_rewrite_whatsapp( $html );
        $html = nss_hf_rewrite_call_number( $html );
        if ( function_exists( 'nss_seo_ensure_h1' ) ) $html = nss_seo_ensure_h1( $html );
        if ( function_exists( 'nss_home_seo_buffer' ) ) $html = nss_home_seo_buffer( $html );
        if ( function_exists( 'nss_seo_fix_alts' ) ) $html = nss_seo_fix_alts( $html );
        if ( function_exists( 'nss_seo_price_buffer' ) ) $html = nss_seo_price_buffer( $html );
        $html = nss_hf_fix_links( $html );
        $html = nss_hf_inject_parts( $html );
        return function_exists( 'nss_sp_buffer' ) ? nss_sp_buffer( $html ) : $html;
    } catch ( Throwable $e ) {
        return $html;
    }
}

/*
 * One WhatsApp number for the whole site. Rewrites WhatsApp links and the
 * Click to Chat plugin's number wherever they appear in the page (Elementor
 * content, plugins, theme). Only WhatsApp contexts are touched here; call
 * links are handled by nss_hf_rewrite_call_number().
 */
function nss_hf_whatsapp_numbers() {
    return array(
        'new' => '919711308884',
        'old' => array( '919560998071' ),
        'short_links' => array( 'https://wa.link/jxvct6' ),
    );
}
function nss_hf_rewrite_whatsapp( $html ) {
    if ( ! is_string( $html ) || '' === $html ) return $html;
    $n   = nss_hf_whatsapp_numbers();
    $new = $n['new'];
    foreach ( $n['old'] as $old ) {
        $local = substr( $old, 2 ); /* without country code */
        $patterns = array(
            /* wa.me/919560998071, wa.me/+919560998071, JSON-escaped wa.me\/ */
            '#(wa\.me(?:\\\\)?/)\+?(?:91)?' . $local . '#i',
            /* api.whatsapp.com/send?phone=..., whatsapp://send?phone=..., web.whatsapp.com */
            '#((?:api|web)\.whatsapp\.com(?:\\\\)?/send(?:(?:\\\\)?/)?\?phone=|whatsapp://send\?phone=)\+?(?:91)?' . $local . '#i',
            /* Click to Chat plugin: "number":"919560998071" (raw and HTML-encoded) */
            '#("number"\s*:\s*")\+?(?:91)?' . $local . '"#',
            '#(&quot;number&quot;\s*:\s*&quot;)\+?(?:91)?' . $local . '&quot;#',
        );
        $replacements = array( '${1}' . $new, '${1}' . $new, '${1}' . $new . '"', '${1}' . $new . '&quot;' );
        $html = preg_replace( $patterns, $replacements, $html );
    }
    foreach ( $n['short_links'] as $link ) {
        $html = str_replace( $link, 'https://wa.me/' . $new, $html );
    }
    return $html;
}

/*
 * One call number for every website CTA: 97113 08884.
 * The brand number (95609 98071) stays only in structured data (JSON-LD),
 * so <script> blocks are left untouched. Covers tel: links and the number
 * as displayed in Elementor content, plugins and the theme.
 */
function nss_hf_rewrite_call_number( $html ) {
    if ( ! is_string( $html ) || '' === $html || false === strpos( preg_replace( '/\D+/', '', $html ), '9560998071' ) ) return $html;
    $parts = preg_split( '#(<script\b[^>]*>.*?</script>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
    foreach ( $parts as $i => $chunk ) {
        if ( 1 === $i % 2 ) continue; /* a <script> block */
        /* tel: links in any common format */
        $chunk = preg_replace( '#tel:(?:\+|%2B)?(?:91)?(?:[\s\-]|%20)*0?9560(?:[\s\-]|%20)?998(?:[\s\-]|%20)?071#i', 'tel:+919711308884', $chunk );
        /* displayed number, with or without the country code */
        $chunk = preg_replace( '#\+91[\s\-]?0?95609[\s\-]?98071#', '+91 97113 08884', $chunk );
        $chunk = preg_replace( '#(?<![\d+])0?95609[\s\-]?98071(?!\d)#', '97113 08884', $chunk );
        $parts[ $i ] = $chunk;
    }
    return implode( '', $parts );
}

/* Links in Elementor content that point at an old or redirecting address. */
function nss_hf_fix_links( $html ) {
    if ( ! is_string( $html ) || '' === $html ) return $html;
    return preg_replace(
        array( '#(href="(?:https?://(?:www\.)?nsslaptopparts\.in)?)/laptop-batterie/"#i', '#(href="(?:https?://(?:www\.)?nsslaptopparts\.in)?)/shop"#i' ),
        array( '$1/laptop-batteries/"', '$1/shop/"' ),
        $html
    );
}

/* The old theme footer is hidden by CSS once ours is in place; drop it from
   the page so its demo links and headings are not in the HTML at all. */
function nss_hf_remove_old_footer( $html ) {
    $marker = '<footer itemtype="https://schema.org/WPFooter"';
    $start  = strpos( $html, $marker );
    if ( false === $start ) return $html;
    $pos = $start + strlen( $marker );
    $depth = 1;
    while ( $depth > 0 ) {
        $open  = stripos( $html, '<footer', $pos );
        $close = stripos( $html, '</footer>', $pos );
        if ( false === $close ) return $html; /* unbalanced: leave the page alone */
        if ( false !== $open && $open < $close ) {
            $depth++;
            $pos = $open + 7;
        } else {
            $depth--;
            $pos = $close + 9;
        }
    }
    return substr( $html, 0, $start ) . substr( $html, $pos );
}

function nss_hf_inject_parts( $html ) {
    $parts = isset( $GLOBALS['nss_hf_parts'] ) ? $GLOBALS['nss_hf_parts'] : null;
    if ( ! $parts || '' === $parts['header'] ) return $html;
    if ( ! is_string( $html ) || false === stripos( $html, '<body' ) ) return $html;
    /* Skip Elementor Canvas landing pages that have no header by design. */
    if ( preg_match( '/<body[^>]*class="[^"]*elementor-template-canvas/i', $html ) ) return $html;

    $header = $parts['header'];
    $done = 0;
    $html = preg_replace_callback( '/<div class="site-wrapper">/', function ( $m ) use ( $header ) {
        return $m[0] . $header;
    }, $html, 1, $done );
    if ( ! $done ) {
        $html = preg_replace_callback( '/<body[^>]*>/i', function ( $m ) use ( $header ) {
            return $m[0] . $header;
        }, $html, 1, $done );
    }
    if ( ! $done ) return $html;

    $footer = $parts['footer'];
    $fdone = 0;
    $html = preg_replace_callback( '/<footer itemtype="https:\/\/schema\.org\/WPFooter"/', function ( $m ) use ( $footer ) {
        return $footer . $m[0];
    }, $html, 1, $fdone );
    if ( ! $fdone ) {
        $pos = strripos( $html, '</body>' );
        if ( false !== $pos ) $html = substr( $html, 0, $pos ) . $footer . substr( $html, $pos );
        return $html;
    }
    return nss_hf_remove_old_footer( $html );
}
