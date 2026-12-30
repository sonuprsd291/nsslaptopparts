<?php
/** Checks for inc/speed.php: which styles and scripts stay on a finished page. */
if ( PHP_SAPI !== 'cli' ) exit;
define( 'ABSPATH', __DIR__ );
error_reporting( E_ALL );
set_error_handler( function( $severity, $message, $file, $line ) { throw new ErrorException( $message, 0, $severity, $file, $line ); } );
function add_action( ...$a ) {}
function add_filter( ...$a ) {}
function nss_hf_enabled() { return true; }
function wp_normalize_path( $p ) { return str_replace( '\\', '/', $p ); }
function get_stylesheet_directory() { return '/theme'; }
function get_stylesheet_directory_uri() { return 'https://shop.test/theme'; }
function is_admin() { return false; }
function esc_url( $u ) { return $u; }
function wp_get_theme() { return new class { function get( $k ) { return '9.9'; } }; }
function wp_scripts() { return $GLOBALS['scripts']; }
require dirname( __DIR__ ) . '/inc/speed.php';

$failed = 0;
function check( $name, $ok ) {
    echo ( $ok ? 'PASS: ' : 'FAIL: ' ) . $name . "\n";
    if ( ! $ok ) $GLOBALS['failed']++;
}
function has_tag( $html, $id ) { return false !== strpos( $html, 'id="' . $id . '"' ); }
function css( $h ) { return '<link rel="stylesheet" id="' . $h . '-css" href="/' . $h . '.css" media="all">' . "\n"; }
function js( $h, $more = '' ) { return '<script src="/' . $h . '.js" id="' . $h . '-js"' . $more . '></script>' . "\n"; }
function page( $body, $foot = '' ) {
    $styles = array( 'normalize', 'animate', 'fontawesome-pro', 'novaworks_plugin_fontend', 'novaworks-icons', 'nova-miniture-layout', 'nova-miniture-styles', 'photoswipe-default-skin', 'kitify-base', 'elementor-frontend', 'elementor-post-8', 'elementor-icons-ekiticons', 'widget-spacer', 'select2', 'wp-block-library', 'gravity_forms_theme_framework', 'fluent-form-styles', 'fluentform-public-default', 'ht_ctc_main_css', 'nss-child-style', 'nss-home', 'nss-model-check', 'some-new-plugin' );
    $late   = array( 'foundation', 'cookies', 'mojs', 'swiper', 'slick', 'nova-app', 'elementor-frontend', 'jquery-ui-core', 'kitify-base', 'kitify-w__nova-menu', 'fluent-form-submission', 'comment-reply', 'underscore', 'wc-single-product', 'wc-select2', 'gform_gravityforms_theme', 'wp-i18n', 'sourcebuster-js', 'wc-order-attribution', 'wc-cart-fragments', 'ht_ctc_app_js', 'nss-model-check', 'some-new-plugin' );
    return '<html><head>' . implode( '', array_map( 'css', $styles ) ) . '<style id="wp-emoji-styles-inline-css">img.emoji{}</style><style id="nss-specs-css">.a{}</style><style>:root{--site-width:1280px}</style>'
        . js( 'jquery-core' ) . js( 'jquery-migrate' ) . js( 'woocommerce', ' defer' ) . '<script id="nova-app-js-extra">var nova_js={}</script><script type="application/ld+json">{"a":"jQuery( )"}</script></head><body>'
        . $body . implode( '', array_map( 'js', $late ) ) . '<script id="wp-i18n-js-after">wp.i18n.setLocaleData()</script>' . $foot . '</body></html>';
}
$dep     = function ( ...$d ) { return (object) array( 'deps' => $d ); };
$scripts = (object) array( 'registered' => array( 'woocommerce' => $dep( 'jquery' ), 'jquery' => $dep( 'jquery-core', 'jquery-migrate' ), 'nova-app' => $dep( 'jquery', 'swiper' ) ) );

/* which pages */
nss_sp_template( '/theme/templates/home.php' );
check( 'Own templates are lean', nss_sp_lean() );
$font = nss_sp_style_tag( css( 'nova-google-fonts' ), 'nova-google-fonts' );
check( 'The font comes from this site', '' === $font );
check( 'Lean pages load base.css', false !== strpos( nss_sp_style_tag( css( 'nova-miniture-styles' ), 'nova-miniture-styles' ), '/css/base.css?ver=9.9' ) );
check( 'Our own stylesheet is untouched', css( 'nss-child-style' ) === nss_sp_style_tag( css( 'nss-child-style' ), 'nss-child-style' ) );
nss_sp_template( '/theme/templates/stock-app.php' );
check( 'The stock app is left alone', ! nss_sp_lean() );
nss_sp_template( '/parent/page.php' );
check( 'Parent templates are not lean', ! nss_sp_lean() );
$late = nss_sp_style_tag( css( 'nova-miniture-styles' ), 'nova-miniture-styles' );
check( 'Other pages load first.css, then the full file without blocking', strpos( $late, 'first.css' ) < strpos( $late, 'media="print" onload' ) && false !== strpos( $late, '<noscript>' ) );
check( 'Other pages keep every file', page( '' ) === nss_sp_buffer( page( '' ) ) );
$_GET['nss_classic'] = '1';
nss_sp_template( '/theme/templates/home.php' );
check( 'nss_classic turns it off', ! nss_sp_lean() );
unset( $_GET['nss_classic'] );

/* a page without a form */
nss_sp_template( '/theme/templates/home.php' );
$out = nss_sp_buffer( page( '<p>Hi</p>' ) );
foreach ( array( 'normalize-css', 'kitify-base-css', 'elementor-frontend-css', 'elementor-post-8-css', 'select2-css', 'wp-block-library-css', 'gravity_forms_theme_framework-css', 'fluent-form-styles-css', 'wp-emoji-styles-inline-css', 'nova-app-js', 'nova-app-js-extra', 'swiper-js', 'elementor-frontend-js', 'jquery-migrate-js', 'gform_gravityforms_theme-js', 'wp-i18n-js', 'wp-i18n-js-after', 'comment-reply-js' ) as $id ) check( "Removed: $id", ! has_tag( $out, $id ) );
foreach ( array( 'nova-miniture-styles-css', 'nss-child-style-css', 'nss-home-css', 'nss-model-check-css', 'nss-specs-css', 'ht_ctc_main_css-css', 'some-new-plugin-css', 'jquery-core-js', 'woocommerce-js', 'sourcebuster-js-js', 'wc-order-attribution-js', 'wc-cart-fragments-js', 'ht_ctc_app_js-js', 'nss-model-check-js', 'some-new-plugin-js' ) as $id ) check( "Kept: $id", has_tag( $out, $id ) );
check( 'Theme colours stay', false !== strpos( $out, '--site-width' ) );
check( 'Structured data stays', false !== strpos( $out, '{"a":"jQuery( )"}' ) );
check( 'jQuery waits for the page', false !== strpos( $out, '<script defer src="/jquery-core.js"' ) );
check( 'A deferred script is not marked twice', 1 === substr_count( $out, 'id="woocommerce-js" defer' ) && false === strpos( $out, 'defer src="/woocommerce.js"' ) );

/* a plugin that needs a file from the list */
$scripts->registered['some-new-plugin'] = $dep( 'jquery', 'underscore' );
check( 'A script needed by a kept script stays', has_tag( nss_sp_buffer( page( '' ) ), 'underscore-js' ) );
unset( $scripts->registered['some-new-plugin'] );

/* forms */
$gf  = nss_sp_buffer( page( "<div class='gf_browser_chrome gform_wrapper gform-theme' id='gform_wrapper_1'></div>", '<script>gform.initializeOnLoaded( function() { jQuery(document).trigger("x"); } );</script>' ) );
check( 'Gravity Forms files stay with a form', has_tag( $gf, 'gravity_forms_theme_framework-css' ) && has_tag( $gf, 'gform_gravityforms_theme-js' ) && has_tag( $gf, 'wp-i18n-js-after' ) );
check( 'wp-i18n runs before the code after it', false !== strpos( $gf, '<script src="/wp-i18n.js"' ) );
check( 'jQuery still waits: Gravity Forms does too', false !== strpos( $gf, '<script defer src="/jquery-core.js"' ) );
check( 'Fluent Forms files stay with a form', has_tag( nss_sp_buffer( page( '<form class="frm-fluent-form x"></form>' ) ), 'fluent-form-submission-js' ) );
check( 'Review form keeps comment-reply', has_tag( nss_sp_buffer( page( '<div id="respond"></div>' ) ), 'comment-reply-js' ) );
check( 'Elementor content keeps its styles', has_tag( nss_sp_buffer( page( '<div class="elementor-element" data-element_type="widget"></div>' ) ), 'elementor-frontend-css' ) );
$inline = nss_sp_buffer( page( '', '<script>jQuery(function(){});</script>' ) );
check( 'jQuery does not wait when the page calls it', false !== strpos( $inline, '<script src="/jquery-core.js"' ) );

echo $failed ? "$failed failed\n" : "All passed\n";
exit( $failed ? 1 : 0 );
