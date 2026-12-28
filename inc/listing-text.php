<?php
/**
 * Clean text for parts added from the stock app.
 *
 * New listings are often pasted together with notes that customers and Google
 * should not see: SEO settings, keyword lists, price research from other shops.
 * This tidies them when the page or the Google feed is made. The stored text
 * does not change, and the stock app and wp-admin still show it as saved.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* Listings from this ID on came through the stock app. */
define( 'NSS_LT_FROM', 12205 );

/* "HP Victus OG Battery" -> "HP Victus Battery": we can't prove a part is original. */
function nss_lt_name( $name ) {
    if ( ! is_string( $name ) || ! preg_match( '/^\s*:|\bOG\b|original|genuine/i', $name ) ) return $name;
    $out = preg_replace( '/\b(?:OG|Original|Genuine)\s*(?:&(?:amp;|\#0?38;)?|and)\s*(?=compatible)/i', '', $name );
    $out = preg_replace( '/\b(?:OG|Original OEM|Original|Genuine)(?=[A-Z\s,|]|$)\s*/', '', (string) $out );
    $out = trim( (string) preg_replace( '/\s{2,}/', ' ', (string) $out ), " :" );
    return '' !== $out ? $out : $name;
}

add_filter( 'woocommerce_product_get_name', 'nss_lt_filter_name', 5 );
function nss_lt_filter_name( $name ) {
    if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) return $name;
    return nss_lt_name( $name );
}

/* Product cards and breadcrumbs print the post title. */
add_filter( 'the_title', 'nss_lt_filter_title', 5, 2 );
function nss_lt_filter_title( $title, $id = 0 ) {
    if ( ! $id || ! preg_match( '/^\s*:|\bOG\b|original|genuine/i', (string) $title ) || 'product' !== get_post_type( $id ) ) return $title;
    return nss_lt_filter_name( $title );
}

function nss_lt_lines( $html ) {
    $t = preg_replace( '#<(?:script|style)\b.*?</(?:script|style)>#is', '', (string) $html );
    $t = preg_replace( '#<li\b[^>]*>\s*(?:<p[^>]*>)?\s*(?:&\#8211;|&ndash;|\x{2013})?#iu', "\n\u{2013} ", (string) $t );
    $t = preg_replace( '#</?(?:p|li|ul|ol|h\d|div|tr|table|tbody|blockquote)\b[^>]*>|<br[^>]*>#i', "\n", (string) $t );
    $t = html_entity_decode( strip_tags( (string) $t ), ENT_QUOTES, 'UTF-8' );
    $out = array();
    foreach ( preg_split( '/\R/u', $t ) as $line ) {
        $line = trim( (string) preg_replace( '/[\s\x{00A0}]+/u', ' ', str_replace( '**', '', $line ) ) );
        if ( '' === $line || preg_match( '/^[-_=*]{3,}$/', $line ) ) continue;
        /* The rest of a line that was broken in two. */
        if ( $out && preg_match( '/^[a-z]/', $line ) && ! preg_match( '/[.:!?]$/', end( $out ) ) ) {
            $out[ count( $out ) - 1 ] .= ' ' . $line;
            continue;
        }
        $out[] = $line;
    }
    return $out;
}

/** Clean HTML for a pasted description. */
function nss_lt_clean( $html ) {
    $blocks = array();
    $skip   = false;
    foreach ( nss_lt_lines( $html ) as $line ) {
        $plain = trim( preg_replace( '/^(?:#+\s*|\d+[.)]\s+)/', '', $line ) );
        /* Everything after these headings is notes for the editor. */
        if ( preg_match( '/^(?:rank math|seo\b|google search keywords|focus keyword|search keywords|keywords?\b|meta (?:title|description)|url slug|image alt|pricing guidance|(?:\w+ )?price reference)/i', $plain ) ) break;
        if ( preg_match( '/\+\d+$/', $plain ) && strlen( $plain ) < 60 && false === strpos( $plain, ':' ) ) continue; /* "Other Shop+1" */
        if ( preg_match( '/not (?:confirmed )?NSS selling|price checker|parts lookup tool|indicative|^(?:important: |product authenticity: )?use the term\b|\bon your product page\b/i', $plain ) ) continue;
        if ( preg_match( '/^(?:call|whats ?app|call \/ whatsapp|contact NSS)\b/i', $plain ) || false !== stripos( $plain, 'Review. Upgrade. Dominate' ) || preg_match( '/^Available at NSS/i', $plain ) ) continue;
        if ( preg_match( '/^For .*\bcontact NSS\b/i', $plain ) ) continue;
        /* The service centre's own website, and its price lists. */
        if ( preg_match( '/nsslaptopservice|^\W*(?:call or whats ?app|book your repair|share your complete)\b|\x{20B9}\s?\d|^(?:repair type|estimated .*\bcosts?)\b/iu', $plain ) ) continue;
        if ( ! $blocks && preg_match( '/^(?:Buy .* at NSS Laptop Parts|.* Replacement\b.*[^.?!])$/i', $plain ) && strlen( $plain ) < 110 ) continue; /* repeats the page heading */

        /* "Why buy from NSS": the page has its own, checked version. */
        if ( preg_match( '/^why (?:buy|choose)\b/i', $plain ) ) { $skip = true; continue; }
        if ( $skip && preg_match( '/^[\x{2013}\x{2014}\x{2022}*-]/u', $plain ) ) continue;
        $skip = false;
        if ( preg_match( '/\bsince 20\d\d\b|^website\b|\blatest price\b/i', $plain ) ) continue;
        if ( preg_match( '/\b(?:price|pricing)\b[^.?]{0,20}$/i', $plain ) && strlen( $plain ) < 60 ) continue; /* heading: the price is on the page */

        $plain = str_replace( 'NSS Laptop Service Center', 'NSS Laptop Parts', $plain );
        $plain = preg_replace( '/\b(?:original|genuine|OG)(?:\s+and\s+|\s*&\s*)(?=compatible)/i', '', $plain );
        $bullet = (bool) preg_match( '/^[\x{2013}\x{2014}\x{2022}*-]\s*/u', $plain );
        if ( $bullet ) {
            $plain = trim( preg_replace( '/^[\x{2013}\x{2014}\x{2022}*-]\s*/u', '', $plain ) );
            if ( preg_match( '/\b(?:original|genuine|OG)\b/i', $plain ) ) continue;
        } else {
            $plain = preg_replace( '/\b(?:Original|Genuine|OG|original|genuine) (?=HP|Lenovo|A[Ss][Uu][Ss]|Dell|Acer|Apple|MSI|Microsoft|Laptop|(?:display|battery|screen|keyboard|motherboard|touchpad|hinge|fan|speaker)s?\b)/', '', $plain );
        }
        if ( '' === $plain ) continue;
        $plain = preg_replace_callback( '/^\p{Ll}/u', function ( $m ) { return mb_strtoupper( $m[0] ); }, $plain );
        if ( $bullet ) $blocks[] = array( 'li', $plain );
        elseif ( strlen( $plain ) < 80 && ( ':' === substr( $plain, -1 ) || ! preg_match( '/[.?!]$/', $plain ) ) ) $blocks[] = array( 'h', rtrim( $plain, ': ' ) );
        else $blocks[] = array( 'p', $plain );
    }

    $out = '';
    $n   = count( $blocks );
    foreach ( $blocks as $i => $b ) {
        $next = $blocks[ $i + 1 ][0] ?? '';
        if ( 'h' === $b[0] ) {
            if ( '' !== $next && 'h' !== $next ) $out .= '<p><strong>' . htmlspecialchars( $b[1], ENT_QUOTES ) . '</strong></p>';
            continue;
        }
        if ( 'li' === $b[0] ) {
            if ( ! $i || 'li' !== $blocks[ $i - 1 ][0] ) $out .= '<ul>';
            $out .= '<li>' . htmlspecialchars( rtrim( $b[1], '.' ), ENT_QUOTES ) . '</li>';
            if ( 'li' !== $next ) $out .= '</ul>';
            continue;
        }
        $out .= '<p>' . htmlspecialchars( $b[1], ENT_QUOTES ) . '</p>';
    }
    return $n ? $out : '';
}
