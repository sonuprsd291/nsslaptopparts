<?php
/**
 * Product photos on white.
 *
 * Many product photos have a flat grey background baked in. This makes a copy
 * with the grey replaced by white and the product centred at one size, and
 * keeps it in uploads/nss-white/. The original photos are never changed.
 *
 * Photos without a flat grey or white background are left as they are.
 *
 * PHP 7.4 compatible.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'NSS_WHITE_VERSION', 2 );
define( 'NSS_WHITE_MAX_SIDE', 700 );
/* Kept low so that silver laptops do not lose their edges. */
define( 'NSS_WHITE_TOLERANCE', 6 );

/* Largest difference between two colours in any one channel. */
function nss_white_diff( $c, $g ) {
    return max( abs( ( $c >> 16 & 255 ) - $g[0] ), abs( ( $c >> 8 & 255 ) - $g[1] ), abs( ( $c & 255 ) - $g[2] ) );
}

/* The flat grey or white behind the product as array( r, g, b ), or null. */
function nss_white_ground( $px, $w, $h ) {
    $corners = array( 3 * $w + 3, 4 * $w - 4, ( $h - 4 ) * $w + 3, ( $h - 3 ) * $w - 4 );
    $c = $px[ $corners[0] ];
    $g = array( $c >> 16 & 255, $c >> 8 & 255, $c & 255 );
    if ( min( $g ) < 120 || max( $g ) - min( $g ) > 12 ) return null;
    foreach ( $corners as $i ) if ( nss_white_diff( $px[ $i ], $g ) > 6 ) return null;
    return $g;
}

/* 1 for every pixel of the background, 0 for the product. */
function nss_white_mask( $px, $w, $h, $g ) {
    $n    = $w * $h;
    $near = array();
    for ( $i = 0; $i < $n; $i++ ) $near[ $i ] = nss_white_diff( $px[ $i ], $g );
    $mask  = array_fill( 0, $n, 0 );
    $stack = array();
    for ( $x = 0; $x < $w; $x++ ) { $stack[] = $x; $stack[] = $n - 1 - $x; }
    for ( $y = 0; $y < $h; $y++ ) { $stack[] = $y * $w; $stack[] = $y * $w + $w - 1; }
    while ( $stack ) {
        $i = array_pop( $stack );
        if ( $mask[ $i ] || $near[ $i ] > NSS_WHITE_TOLERANCE ) continue;
        $mask[ $i ] = 1;
        $x = $i % $w;
        if ( $x > 0 ) $stack[] = $i - 1;
        if ( $x < $w - 1 ) $stack[] = $i + 1;
        if ( $i >= $w ) $stack[] = $i - $w;
        if ( $i < $n - $w ) $stack[] = $i + $w;
    }
    /* Background seen through the product (a coiled cable, a bracket): enclosed
       areas count only when they are as flat as the background itself. */
    $seen = $mask;
    for ( $s = 0; $s < $n; $s++ ) {
        if ( $seen[ $s ] || $near[ $s ] > 2 ) continue;
        $area = array(); $flat = 0; $stack = array( $s );
        while ( $stack ) {
            $i = array_pop( $stack );
            if ( $seen[ $i ] || $near[ $i ] > NSS_WHITE_TOLERANCE ) continue;
            $seen[ $i ] = 1;
            $area[] = $i;
            if ( $near[ $i ] <= 2 ) $flat++;
            $x = $i % $w;
            if ( $x > 0 ) $stack[] = $i - 1;
            if ( $x < $w - 1 ) $stack[] = $i + 1;
            if ( $i >= $w ) $stack[] = $i - $w;
            if ( $i < $n - $w ) $stack[] = $i + $w;
        }
        if ( count( $area ) >= 60 && $flat >= .7 * count( $area ) ) foreach ( $area as $i ) $mask[ $i ] = 1;
    }
    /* Specks of compression noise around the product. */
    $seen = $mask;
    for ( $s = 0; $s < $n; $s++ ) {
        if ( $seen[ $s ] ) continue;
        $seen[ $s ] = 1;
        $area = array( $s );
        for ( $k = 0; $k < count( $area ); $k++ ) {
            $i = $area[ $k ];
            $x = $i % $w;
            foreach ( array( $x > 0 ? $i - 1 : $i, $x < $w - 1 ? $i + 1 : $i, $i - $w, $i + $w ) as $j ) {
                if ( isset( $seen[ $j ] ) && ! $seen[ $j ] ) { $seen[ $j ] = 1; $area[] = $j; }
            }
        }
        if ( count( $area ) < $n / 1500 ) foreach ( $area as $i ) $mask[ $i ] = 1;
    }
    return $mask;
}

/* A silver laptop almost the colour of the grey behind it has no edge to cut
   along. True when more than 15% of the outline is that faint. */
function nss_white_is_faint( $px, $mask, $w, $h, $g ) {
    if ( min( $g ) > 249 ) return false;
    $edge  = 0;
    $faint = 0;
    for ( $y = 3; $y < $h - 3; $y++ ) {
        for ( $x = 3; $x < $w - 3; $x++ ) {
            $i = $y * $w + $x;
            if ( $mask[ $i ] || ! ( $mask[ $i - 1 ] || $mask[ $i + 1 ] || $mask[ $i - $w ] || $mask[ $i + $w ] ) ) continue;
            $edge++;
            $far = 0;
            for ( $b = -3; $b <= 3 && $far < 16; $b++ ) {
                for ( $a = -3; $a <= 3; $a++ ) {
                    $j = $i + $b * $w + $a;
                    if ( ! $mask[ $j ] ) $far = max( $far, nss_white_diff( $px[ $j ], $g ) );
                }
            }
            if ( $far < 16 ) $faint++;
        }
    }
    return $edge > 0 && $faint > .15 * $edge;
}

/* Returns a new square image on white, or null when the photo does not qualify. */
function nss_white_convert( $im ) {
    $w = imagesx( $im );
    $h = imagesy( $im );
    if ( $w < 100 || $h < 100 ) return null;
    if ( max( $w, $h ) > NSS_WHITE_MAX_SIDE ) {
        $r  = NSS_WHITE_MAX_SIDE / max( $w, $h );
        $im = imagescale( $im, (int) round( $w * $r ), (int) round( $h * $r ), IMG_BICUBIC );
        if ( ! $im ) return null;
        $w = imagesx( $im );
        $h = imagesy( $im );
    }
    /* Flatten transparency and palettes. */
    $flat = imagecreatetruecolor( $w, $h );
    imagefill( $flat, 0, 0, 0xFFFFFF );
    imagecopy( $flat, $im, 0, 0, 0, 0, $w, $h );

    $px = array();
    for ( $y = 0; $y < $h; $y++ ) for ( $x = 0; $x < $w; $x++ ) $px[] = imagecolorat( $flat, $x, $y );
    $g = nss_white_ground( $px, $w, $h );
    if ( ! $g ) return null;
    $mask = nss_white_mask( $px, $w, $h, $g );

    if ( nss_white_is_faint( $px, $mask, $w, $h, $g ) ) return null;

    $x0 = $w; $x1 = -1; $y0 = $h; $y1 = -1; $count = 0;
    foreach ( $mask as $i => $m ) {
        if ( $m ) continue;
        $x = $i % $w; $y = intdiv( $i, $w ); $count++;
        if ( $x < $x0 ) $x0 = $x;
        if ( $x > $x1 ) $x1 = $x;
        if ( $y < $y0 ) $y0 = $y;
        if ( $y > $y1 ) $y1 = $y;
    }
    if ( $count < .03 * $w * $h ) return null;

    $side = (int) ceil( max( $x1 - $x0, $y1 - $y0 ) / .88 );
    $dx   = (int) round( ( $side - $x1 + $x0 ) / 2 ) - $x0;
    $dy   = (int) round( ( $side - $y1 + $y0 ) / 2 ) - $y0;
    $out  = imagecreatetruecolor( $side, $side );
    imagefill( $out, 0, 0, 0xFFFFFF );
    for ( $y = $y0; $y <= $y1; $y++ ) {
        for ( $x = $x0; $x <= $x1; $x++ ) {
            $i = $y * $w + $x;
            if ( $mask[ $i ] ) continue;
            $c = $px[ $i ];
            /* Edge pixels are part product, part grey. Swap the grey share for
               white, judged by the strongest product colour close by. */
            $edge = false;
            foreach ( array( -1, 1, -2, 2 ) as $d ) {
                if ( ( isset( $mask[ $i + $d ] ) && $mask[ $i + $d ] ) || ( isset( $mask[ $i + $d * $w ] ) && $mask[ $i + $d * $w ] ) ) { $edge = true; break; }
            }
            $far = 0;
            if ( $edge ) {
                for ( $b = max( 0, $y - 2 ); $b <= min( $h - 1, $y + 2 ); $b++ ) {
                    for ( $a = max( 0, $x - 2 ); $a <= min( $w - 1, $x + 2 ); $a++ ) {
                        if ( ! $mask[ $b * $w + $a ] ) $far = max( $far, nss_white_diff( $px[ $b * $w + $a ], $g ) );
                    }
                }
            }
            if ( $far > 0 ) {
                $share = 1 - nss_white_diff( $c, $g ) / $far;
                $c = min( 255, (int) round( ( $c >> 16 & 255 ) + $share * ( 255 - $g[0] ) ) ) << 16
                    | min( 255, (int) round( ( $c >> 8 & 255 ) + $share * ( 255 - $g[1] ) ) ) << 8
                    | min( 255, (int) round( ( $c & 255 ) + $share * ( 255 - $g[2] ) ) );
            }
            imagesetpixel( $out, $x + $dx, $y + $dy, $c );
        }
    }
    return $out;
}

/* White copy of an attachment as array( url, side ), or null to use the
   original. Made once; a replaced photo gets a new copy. */
function nss_white_photo( $attachment_id ) {
    $src = get_attached_file( $attachment_id );
    $up  = wp_upload_dir( null, false );
    if ( ! $src || ! is_readable( $src ) || empty( $up['basedir'] ) || ! function_exists( 'imagecreatefromstring' ) ) return null;
    $name = (int) $attachment_id . '-' . NSS_WHITE_VERSION . '-' . filemtime( $src ) . '.jpg';
    $dir  = $up['basedir'] . '/nss-white';
    $file = $dir . '/' . $name;
    if ( file_exists( $file . '.none' ) ) return null;
    if ( ! file_exists( $file ) ) {
        $size = @getimagesize( $src );
        if ( ! $size || $size[0] * $size[1] > 6000000 || ! wp_mkdir_p( $dir ) ) return null;
        $im  = @imagecreatefromstring( (string) file_get_contents( $src ) );
        $out = $im ? nss_white_convert( $im ) : null;
        /* Remember a photo that does not qualify. */
        if ( ! $out ) { @touch( $file . '.none' ); return null; }
        if ( ! imagejpeg( $out, $file . '.tmp', 90 ) || ! @rename( $file . '.tmp', $file ) ) return null;
    }
    $size = @getimagesize( $file );
    return $size ? array( $up['baseurl'] . '/nss-white/' . $name, $size[0] ) : null;
}
