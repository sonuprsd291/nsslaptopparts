<?php
/** Corrections for the imported Elementor homepage; no database rewrites. */
if ( ! defined( 'ABSPATH' ) ) exit;

function nss_homepage_content( $content ) {
    if ( ! is_front_page() || is_admin() ) return $content;
    $content = str_replace(
        array( 'Craft Own Furniture', 'Your new forever favorites are here', 'Feel free to choose one that resonates with your personal style or customize one to fit your specific smart home setup.', 'Discovery now', 'The Perpetual ChronoSculpt', 'FutureWear Timepiece Odyssey', 'EmpowerHer Suits', 'Classic Elegance for Women', 'Feel free to adapt or modify them to suit your specific collection or branding.', "Naming a collection of women's suit jackets can help convey the style and identity of your brand." ),
        array( 'Laptop Parts & Accessories', 'Find parts that fit your laptop', 'Share your laptop model with our team for help finding compatible parts.', 'Explore laptop parts', 'Laptop Parts for All Brands', 'Parts for Everyday Repairs', 'Laptop Parts & Accessories', 'Compatible Parts for Your Laptop', 'Find compatible batteries, screens, keyboards, and more.', 'Share your laptop model with our team for help choosing the right part.' ),
        $content
    );
    // Promote the existing introductory heading, preserving its design.
    if ( ! preg_match( '/<h1\b/i', $content ) ) {
        $content = preg_replace( '/<h2\b([^>]*)>(India’s Most Trusted Laptop Parts Store.*?)<\/h2>/s', '<h1$1>$2</h1>', $content, 1 );
    }
    // The imported category cards currently link to the invalid URL http://@.
    $content = preg_replace_callback( '/<a\b([^>]*class="kitify-bannerlist__link"[^>]*)>(.*?)<\/a>/s', function( $match ) {
        $fallback = '<a' . preg_replace( '/href="http:\/\/@"/', 'href="' . esc_url( home_url( '/shop/' ) ) . '"', $match[1], 1 ) . '>' . $match[2] . '</a>';
        if ( ! preg_match( '/kitify-bannerlist__title">\s*([^<]+)/', $match[2], $title ) ) return $fallback;
        $terms = array(
            'Battery' => array( 'laptop-batteries', 'laptop-battery' ),
            'Keyboard' => array( 'laptop-keyboards', 'laptop-keyboard' ),
            'Adapter' => array( 'laptop-chargers-adapters', 'laptop-adapters' ),
            'Screen' => array( 'laptop-screen', 'laptop-screens' ),
            'Motherboard' => array( 'laptop-motherboards', 'laptop-motherboard' ),
        );
        $label = trim( $title[1] );
        if ( ! isset( $terms[ $label ] ) ) return $fallback;
        $url = add_query_arg( array( 's' => $label, 'post_type' => 'product' ), home_url( '/' ) );
        foreach ( $terms[ $label ] as $slug ) {
            $term = get_term_by( 'slug', $slug, 'product_cat' );
            if ( ! $term ) continue;
            $term_url = get_term_link( $term );
            if ( ! is_wp_error( $term_url ) ) { $url = $term_url; break; }
        }
        $attrs = preg_replace( '/href="[^"]*"/', 'href="' . esc_url( $url ) . '"', $match[1], 1 );
        return '<a' . $attrs . '>' . $match[2] . '</a>';
    }, $content );
    return $content;
}
add_filter( 'the_content', 'nss_homepage_content', 99 );
add_filter( 'elementor/frontend/the_content', 'nss_homepage_content', 99 );

/* Kitify's archive breadcrumb widget uses H3 for the page title. Promote the
 * existing title instead of inserting an extra heading into the product loop. */
function nss_archive_heading( $content ) {
    if ( ! nss_is_shop() && ! nss_is_product_category() ) return $content;
    return preg_replace_callback( '/<h3\b([^>]*class="kitify-breadcrumbs__title"[^>]*)>(.*?)<\/h3>/s', function( $match ) {
        $title = nss_is_shop() ? 'Laptop Parts &amp; Accessories' : $match[2];
        return '<h1' . $match[1] . '>' . $title . '</h1>';
    }, $content );
}
add_filter( 'elementor/widget/render_content', 'nss_archive_heading', 99 );
add_filter( 'elementor/frontend/the_content', 'nss_archive_heading', 99 );
