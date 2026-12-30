<?php
/**
 * NSS Laptop Parts - Page weight
 *
 * The theme's own page templates (/templates/) use about 15 KB of the parent
 * theme's 970 KB stylesheet and none of its sliders, icon fonts or animation
 * scripts. On those pages this file
 *   - prints a plain page frame instead of the parent header and footer,
 *   - swaps the parent stylesheet for css/base.css,
 *   - removes styles and scripts that the page does not use,
 *   - lets the page show before the remaining scripts run.
 * Cart, checkout, account and text pages keep every file. They only get
 * css/first.css first and the full parent stylesheet after the page is shown.
 *
 * What is removed depends on the finished page: form files stay where a form
 * is on the page, and a script stays when another kept script needs it.
 *
 * ?nss_classic=1 and ?nss_full=1 turn all of this off for one view.
 *
 * PHP 7.4 compatible.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* false = only pages opened with ?nss_new=1 use the new frame and product page. */
if ( ! defined( 'NSS_SPEED_LIVE' ) ) define( 'NSS_SPEED_LIVE', true );

function nss_sp_on() {
    if ( isset( $_GET['nss_classic'] ) || isset( $_GET['nss_full'] ) || isset( $_GET['elementor-preview'] ) ) return false;
    if ( ! function_exists( 'nss_hf_enabled' ) || ! nss_hf_enabled() ) return false;
    return NSS_SPEED_LIVE || isset( $_GET['nss_new'] );
}

/* =====================================================
   WHICH KIND OF PAGE
   ===================================================== */
add_filter( 'template_include', 'nss_sp_template', 1000 );
function nss_sp_template( $template ) {
    $own  = wp_normalize_path( get_stylesheet_directory() . '/templates/' );
    $file = wp_normalize_path( (string) $template );
    $GLOBALS['nss_sp_lean'] = nss_sp_on() && 0 === strpos( $file, $own ) && 'stock-app.php' !== basename( $file );
    return $template;
}

/* True on pages made by the theme's own templates. */
function nss_sp_lean() {
    return ! empty( $GLOBALS['nss_sp_lean'] );
}

/* =====================================================
   PAGE FRAME
   The header and footer themselves are put in by inc/header-footer.php.
   ===================================================== */
function nss_sp_open() {
    if ( ! nss_sp_lean() ) { get_header(); return; }
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'nss-lean' ); ?>>
<?php wp_body_open(); ?>
<div class="site-wrapper"><div id="site-content" class="site-content-wrapper">
    <?php
}

function nss_sp_close() {
    if ( ! nss_sp_lean() ) { get_footer(); return; }
    ?>
</div><footer itemtype="https://schema.org/WPFooter"></footer></div>
<?php wp_footer(); ?>
</body>
</html>
    <?php
}

/* =====================================================
   STYLES AND FONT
   ===================================================== */
function nss_sp_asset( $file ) {
    return get_stylesheet_directory_uri() . $file . '?ver=' . rawurlencode( (string) wp_get_theme()->get( 'Version' ) );
}

add_action( 'wp_head', 'nss_sp_preload', 1 );
function nss_sp_preload() {
    if ( ! nss_sp_on() ) return;
    /* Same address as in css/base.css, or the font would load twice. */
    echo '<link rel="preload" href="' . esc_url( get_stylesheet_directory_uri() . '/assets/fonts/outfit.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
}

add_filter( 'style_loader_tag', 'nss_sp_style_tag', 20, 2 );
function nss_sp_style_tag( $tag, $handle ) {
    if ( ! nss_sp_on() || is_admin() ) return $tag;
    if ( 'nova-google-fonts' === $handle ) return '';
    if ( 'nova-miniture-styles' !== $handle ) return $tag;
    if ( nss_sp_lean() ) return '<link rel="stylesheet" id="nova-miniture-styles-css" href="' . esc_url( nss_sp_asset( '/css/base.css' ) ) . '" media="all">' . "\n";
    $late = preg_replace( '/\smedia=([\'"])all\1/', ' media="print" onload="this.media=\'all\'"', $tag, 1, $n );
    if ( ! $n ) return $tag;
    return '<link rel="stylesheet" id="nss-first-css" href="' . esc_url( nss_sp_asset( '/css/first.css' ) ) . '" media="all">' . "\n" . $late . '<noscript>' . $tag . '</noscript>' . "\n";
}

/* Emoji pictures: phones and computers draw these themselves. */
add_action( 'init', 'nss_sp_no_emoji' );
function nss_sp_no_emoji() {
    if ( is_admin() ) return;
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
}

/* =====================================================
   WHAT A PAGE DOES NOT NEED
   Patterns match style and script names (the tag id without -css or -js).
   ===================================================== */
function nss_sp_unused_styles( $html ) {
    $drop = array(
        'normalize', 'animate', 'fontawesome-pro', 'novaworks[\w-]*', 'novaworks_plugin_fontend', 'nova-miniture-layout',
        'photoswipe[\w-]*', 'kitify-[\w-]+', 'elementor-(?:icons|post)[\w-]*', 'widget-[\w-]+', 'e-(?!con)[\w-]+', 'swiper',
        'wp-emoji-styles(?:-inline)?', 'classic-theme-styles(?:-inline)?', 'fluentform-elementor-widget', 'woocommerce-inline(?:-inline)?',
    );
    if ( false === strpos( $html, 'data-element_type=' ) ) $drop[] = 'elementor-frontend(?:-inline)?';
    if ( ! preg_match( '/class="[^"]*\b(?:wp-block-|has-[\w-]+-(?:color|font-size))/', $html ) ) $drop[] = '(?:wp-block-library|global-styles)(?:-inline)?';
    if ( false === strpos( $html, 'class="select2' ) && ! nss_sp_has( $html, 'country_select' ) ) $drop[] = 'select2';
    if ( ! nss_sp_has( $html, 'gform_wrapper' ) ) $drop[] = '(?:gravity_forms|gform|gforms)[\w-]*';
    if ( ! nss_sp_has( $html, 'frm-fluent-form' ) ) $drop[] = 'fluent-?form[\w-]*';
    return $drop;
}

function nss_sp_unused_scripts( $html ) {
    $drop = array(
        'jquery-migrate', 'wp-emoji-settings',
        'foundation', 'cookies', 'jquery-visible', 'scrollTo', 'hoverIntent', 'perfect-scrollbar', 'mojs', 'anime', 'swiper', 'headroom',
        'slick', 'jquery-loading-overlay', 'readmore', 'isotope', 'video-popup', 'animatedModal', 'nova-app', 'imagesloaded', 'share-link',
        'wc-(?:flexslider|zoom|photoswipe[\w-]*|single-product|add-to-cart-variation|select2)', 'underscore', 'wp-util',
        'tmpl-(?:un)?(?:available-)?variation-template', 'kitify-[\w-]+', 'elementor-[\w-]+', 'jquery-ui-core', 'fluentform-elementor',
    );
    if ( ! nss_sp_has( $html, 'gform_wrapper' ) ) array_push( $drop, '(?:gform|gravityforms)[\w-]*', 'wp-(?:a11y|i18n|hooks|dom-ready)' );
    if ( ! nss_sp_has( $html, 'frm-fluent-form' ) ) $drop[] = 'fluent-?form[\w-]*';
    if ( false === strpos( $html, 'id="respond"' ) ) $drop[] = 'comment-reply';
    return $drop;
}

/* A class name in the page's markup, not in a stylesheet or script. */
function nss_sp_has( $html, $class ) {
    return (bool) preg_match( '/<(?:div|form|select)\b[^>]*class=[\'"][^\'"]*\b' . preg_quote( $class, '/' ) . '/', $html );
}

function nss_sp_matcher( $patterns ) {
    return '/^(?:' . implode( '|', $patterns ) . ')$/';
}

/* Handles that a kept script needs, whatever the lists above say. */
function nss_sp_needed_scripts( $printed, $drop ) {
    $all  = function_exists( 'wp_scripts' ) ? wp_scripts()->registered : array();
    $need = array();
    $walk = array_filter( $printed, function ( $h ) use ( $drop ) { return ! preg_match( $drop, $h ); } );
    while ( $walk ) {
        $h = array_pop( $walk );
        foreach ( isset( $all[ $h ] ) ? $all[ $h ]->deps : array() as $d ) {
            if ( isset( $need[ $d ] ) || 'jquery-migrate' === $d ) continue;
            $need[ $d ] = true;
            $walk[]     = $d;
        }
    }
    return $need;
}

/* "nova-app-js-extra" -> "nova-app", "photoswipe-css" -> "photoswipe". */
function nss_sp_handle( $attrs ) {
    if ( ! preg_match( '/\bid=([\'"])([^\'"]+)\1/', $attrs, $m ) ) return '';
    return preg_replace( '/-(?:css|js|js-(?:extra|before|after|translations))$/', '', $m[2] );
}

/* =====================================================
   THE FINISHED PAGE
   Called last by nss_hf_inject_steps() (inc/header-footer.php).
   ===================================================== */
function nss_sp_buffer( $html ) {
    if ( ! nss_sp_lean() || ! is_string( $html ) || false === strpos( $html, '</head>' ) ) return $html;

    $css  = nss_sp_matcher( nss_sp_unused_styles( $html ) );
    $out  = preg_replace_callback( '#<link\b([^>]*\brel=[\'"]stylesheet[\'"][^>]*)>\s*|<style\b([^>]*)>.*?</style>\s*#is', function ( $m ) use ( $css ) {
        $attrs = isset( $m[2] ) && '' !== $m[2] ? $m[2] : $m[1];
        return preg_match( $css, nss_sp_handle( $attrs ) ) ? '' : $m[0];
    }, $html );
    if ( ! is_string( $out ) ) return $html;

    $js      = nss_sp_matcher( nss_sp_unused_scripts( $html ) );
    $printed = array();
    if ( preg_match_all( '#<script\b([^>]*\bsrc=[^>]*)>#i', $out, $all ) ) {
        foreach ( $all[1] as $a ) if ( '' !== nss_sp_handle( $a ) ) $printed[] = nss_sp_handle( $a );
    }
    $need = nss_sp_needed_scripts( $printed, $js );

    /* jQuery may wait only when nothing on the page calls it straight away.
       Gravity Forms wraps its calls in gform.initializeOnLoaded(). */
    $wait = true;
    $next = preg_replace_callback( '#<script\b([^>]*)>(.*?)</script>\s*#is', function ( $m ) use ( $js, $need, &$wait ) {
        $handle = nss_sp_handle( $m[1] );
        if ( '' !== $handle && empty( $need[ $handle ] ) && preg_match( $js, $handle ) ) return '';
        if ( '' === $handle && false !== strpos( $m[2], 'wp-emoji-settings' ) ) return '';
        if ( '' === $handle && false !== strpos( $m[2], 'lazyloadRunObserver' ) ) return '';
        if ( false === stripos( $m[1], 'src=' ) && ! preg_match( '/type=[\'"](?!text\/javascript|module)/i', $m[1] )
            && 0 !== strpos( ltrim( $m[2] ), 'gform.' ) && preg_match( '/\bjQuery\b|(?<![\w.])\$\(/', $m[2] ) ) $wait = false;
        return $m[0];
    }, $out );
    if ( ! is_string( $next ) ) return $out;

    $late = preg_replace_callback( '#<script\b([^>]*\bsrc=[^>]*)>#i', function ( $m ) use ( $wait ) {
        if ( preg_match( '/\s(?:defer|async)\b|type=[\'"]module/i', $m[1] ) ) return $m[0];
        $handle = nss_sp_handle( $m[1] );
        /* wp-i18n and its family have code printed right after them. */
        if ( '' === $handle || 0 === strpos( $handle, 'wp-' ) || ( ! $wait && 0 === strpos( $handle, 'jquery' ) ) ) return $m[0];
        return '<script defer' . $m[1] . '>';
    }, $next );
    return is_string( $late ) ? $late : $next;
}

/* =====================================================
   NEXT PAGE
   WordPress already asks browsers to fetch a page when its link is pressed.
   Start a little earlier, when the pointer rests on it. Never for the cart,
   checkout, account or stock pages.
   ===================================================== */
add_filter( 'wp_speculation_rules_configuration', 'nss_sp_prefetch' );
function nss_sp_prefetch( $config ) {
    if ( ! is_array( $config ) || ! nss_sp_on() ) return $config;
    return array( 'mode' => 'prefetch', 'eagerness' => 'moderate' );
}
add_filter( 'wp_speculation_rules_href_exclude_paths', 'nss_sp_prefetch_skip' );
function nss_sp_prefetch_skip( $paths ) {
    return array_merge( (array) $paths, array( '/cart/*', '/checkout/*', '/my-account/*', '/stock/*' ) );
}
