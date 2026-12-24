<?php
/**
 * Product data corrections for Google (product audit, 22 Dec 2026).
 *
 * Applied at render time, so nothing stored in WordPress changes and removing
 * this file restores the old output:
 *  - Feed titles with the model, size and specification shoppers search for.
 *  - Feed photos: clean repair photos (assets/repair-photos/{id}.jpg) without
 *    logos, text or phone numbers; the part itself first when the listing's
 *    main photo shows a whole laptop.
 *  - Page schema: real condition, and no product ID passed off as a barcode.
 *  - Descriptions: no "genuine" claims, no text left over from other websites.
 *
 * When a product is corrected in WordPress, delete its line here.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ---------- feed titles ---------- */

function nss_pd_feed_titles() {
    $titles = array(
        8456  => 'ASUS ROG G531GT Laptop Speaker Set, Left and Right, Replacement',
        8473  => 'Seagate ST1000LM035 1TB 2.5 inch SATA Laptop Hard Disk Drive 5400 RPM',
        8489  => 'HP 15-da Series DC Power Jack Cable, Laptop Charging Port Replacement',
        8494  => 'HP 14s-cf0055TU Laptop Touchpad Trackpad Replacement',
        8502  => 'Acer Aspire ES1-131 Laptop Motherboard Replacement',
        9540  => 'MacBook Air A2337 M1 2020 Screen 13 inch Retina Display Replacement',
        9546  => 'MacBook Air A1369 Mid 2011 Screen 13 inch Full Display Assembly',
        9553  => 'MacBook Air 11 inch A1465 Battery Replacement (Mid 2012 to Early 2015)',
        9556  => 'MacBook Air 11 inch A1465 Battery Replacement (Early 2014, Core i7)',
        9559  => 'A1417 Battery for MacBook Pro 15 inch Retina (Mid 2012 to Early 2013)',
        9562  => 'A1494 Battery for MacBook Pro 15 inch Retina ME293 ME294 (Late 2013 to Mid 2014)',
        9565  => 'MacBook Pro 13 inch Charger, MagSafe Power Adapter for A1278 A1181 A1184 A1185',
        9568  => 'MacBook Air 13 inch A1369 Hinge Set Replacement (Mid 2011)',
        9571  => 'MacBook Air 13 inch A1369 Keyboard Replacement, US Layout (Mid 2011)',
        9574  => 'MacBook Air 11 inch A1465 Keyboard Replacement, US Layout (Early 2015)',
        9577  => 'MacBook Pro 13 inch A1502 Keyboard Replacement, US Layout (Early 2015)',
        9580  => 'MacBook Pro 13 inch A1706 Keyboard Replacement, Touch Bar Model (2017)',
        9583  => 'MacBook Pro A1151 Logic Board 2.16 GHz Core Duo',
        9588  => 'MacBook Pro 13 inch A1278 Screen Replacement, LED 1280x800 (2008 to 2012)',
        9591  => 'MacBook Pro 15 inch A1398 Retina Display Assembly 2880x1800 (2012 to 2015)',
        9595  => 'MacBook Air 13 inch A1466 Screen, Full Display Assembly (Mid 2013 to 2017)',
        9599  => 'MacBook Air 13 inch A1369 Battery Replacement (Mid 2010 and Mid 2011)',
        9600  => 'MacBook Pro 16 inch A2141 Battery Replacement (2019 to 2020)',
        9601  => 'MacBook Air 13 inch A2337 M1 Keyboard Replacement (2020)',
        9603  => 'MacBook Pro 16 inch A2141 Keyboard Replacement (2019 to 2020)',
        9606  => 'Apple 96W USB-C Power Adapter, Charger for MacBook Pro, MacBook Air and iPad Pro',
        9609  => 'MacBook USB-C Magnetic Charger for A1706 A1707 A1708 A1718',
        9611  => 'MacBook Pro 13 inch A1278 Hinge Set Replacement (2008 to 2012)',
        9613  => 'MacBook Air 13 inch A2337 M1 Hinge Set Replacement (2020)',
        9615  => 'MacBook Pro 15 inch A1286 Unibody Logic Board 2.4 GHz',
        9617  => 'MacBook Pro 17 inch A1261 Logic Board 2.6 GHz Core 2 Duo (Early 2008)',
        9667  => 'Dell Alienware 13 R2 Laptop Screen, LCD Display Replacement',
        9675  => 'HP Pavilion x360 13-u131TU 13-u Series Laptop Screen Display Replacement',
        9720  => 'Dell Alienware 15 R4 Laptop Screen, LCD Display Replacement',
        9726  => 'Dell G3 3500 Laptop Screen Full HD 1920x1080 LCD Display Replacement',
        9729  => 'HP L20376-001 Laptop Screen, LED Display Replacement Panel',
        9735  => 'HP 15s-du0094tu Laptop Screen 15.6 inch FHD IPS 30 Pin Replacement',
        9746  => 'Lenovo IdeaPad 110 Laptop Screen 15.6 inch HD 1366x768 30 Pin Replacement',
        9749  => 'Lenovo ThinkPad L420 Laptop Screen 14 inch HD 1366x768 Matte Replacement',
        9752  => 'Asus ZenBook 14 UX433FA Laptop Screen 14 inch FHD IPS Display Replacement',
        9758  => 'Asus ROG Flow X16 Laptop Screen 16 inch QHD+ 2560x1600 165Hz Replacement',
        9761  => 'Asus ROG Zephyrus Duo 16 Laptop Screen 16 inch LCD Display Replacement',
        9764  => 'Microsoft Surface Book 2 13.5 inch Touch Screen Display Replacement',
        9774  => 'Microsoft Surface Book 3 15 inch Touch Screen Display Replacement',
        9777  => 'Microsoft Surface Laptop 5 13.5 inch Touch Screen Display Replacement',
        9891  => 'HP 2000 430 431 435 630 Laptop Keyboard Replacement, English Layout',
        9904  => 'Dell Alienware 15 R2 Laptop Keyboard Replacement',
        9908  => 'Lenovo ThinkPad Edge E430 E430C E435 Laptop Keyboard Replacement',
        9932  => 'HP SR03XL Laptop Battery 11.55V 4550mAh 3 Cell',
        9935  => 'Dell Inspiron 15 Laptop Battery Replacement',
        9938  => 'Lenovo 45W Laptop Charger, AC Wall Adapter',
        9941  => 'HP 65W Laptop Charger 4.5mm Blue Pin Adapter',
        9945  => '90W Laptop Charger Compatible with HP, 4.5mm Blue Pin Adapter',
        9948  => 'Dell 65W USB-C Laptop Charger, Type-C AC Adapter',
        9952  => 'HP Pavilion 15-p001tx Laptop Hinges, Left and Right Pair, Replacement',
        9980  => 'MSI G255F 25 inch Gaming Monitor, Full HD IPS 180Hz 1ms',
        9988  => 'Acer EK220Q Ebi 21.5 inch Full HD IPS Monitor, 1ms VRB',
        10023 => 'Sony INZONE M10S 27 inch (26.5 inch viewable) QHD 480Hz HDR Gaming Monitor',
        10101 => 'Dell Latitude 7490 Refurbished Laptop, Core i5 8th Gen, 8GB RAM, 256GB SSD, Windows 10 Pro',
        10104 => 'HP EliteBook 840 G3 Refurbished Laptop, Core i5 6th Gen, 16GB RAM, 512GB SSD, 14 inch, Windows 10 Pro',
        10107 => 'Lenovo E40-70 Refurbished Laptop, Core i5 4th Gen, 14 inch HD, Windows 10',
        10111 => 'Microsoft Surface Laptop Refurbished, Intel Core i5, Touchscreen',
        10116 => 'Apple MacBook Pro A1278 Refurbished Laptop, Core i5, 4GB RAM, 500GB Hard Drive',
        10119 => 'HP 450 Refurbished Laptop, Core i3 3rd Gen, 4GB RAM, 320GB Hard Drive',
        10122 => 'Lenovo ThinkPad T480 Refurbished Laptop, Core i5, 256GB SSD, 14 inch FHD',
        10127 => 'Dell Precision 5530 Refurbished Laptop, Core i7, NVIDIA Quadro, SSD',
        10134 => 'Lenovo V310 Refurbished Laptop, Core i5 7th Gen, 256GB SSD, 15.6 inch',
        10144 => 'HP EliteBook 830 G7 Refurbished Laptop, Core i5 10th Gen, 13.3 inch, Windows 10 Pro',
        10147 => 'Apple MacBook Air 2025 M4 Chip, 16GB Memory, 256GB SSD, New Sealed Pack',
        10150 => 'Apple MacBook Pro 14 inch 2023 A2779 M2 Pro Refurbished Laptop',
        10157 => 'Dell Latitude 5470 Refurbished Laptop, Core i5 6th Gen, 8GB RAM, 256GB SSD, 14 inch',
        10163 => 'Dell Latitude 5410 Refurbished Laptop, Core i5 10th Gen, 8GB RAM, 512GB SSD',
        10166 => 'ASUS ZenBook Flip S OLED Refurbished Laptop, Core i7 11th Gen, 16GB RAM, 1TB SSD, Windows 10',
        10182 => 'Dell Inspiron 15 3530 Laptop Motherboard Core i3-N305 IDH50 LA-M369P Replacement',
        10185 => 'HP Pavilion 15-r Laptop Motherboard Core i5 LA-B972P LA-A992P Replacement',
        11873 => 'Dell Inspiron 15 3510 3511 3515 3520 3525 LCD Back Cover with Front Bezel, Replacement',
    );
    /* A part renamed in the stock app uses its new name. */
    return function_exists( 'nss_stock_rewritten' ) ? array_diff_key( $titles, nss_stock_rewritten( 'name' ) ) : $titles;
}

function nss_pd_feed_title( $id, $title, $mode = 'parts' ) {
    $map = nss_pd_feed_titles();
    if ( isset( $map[ (int) $id ] ) ) return $map[ (int) $id ];
    if ( 'repairs' === $mode && function_exists( 'nss_pl_repair' ) && ( $r = nss_pl_repair( $id, get_post_field( 'post_name', $id ) ) ) ) return $r['name'] . ' Cost';
    /* "HP Laptop Hinge Cost" -> "HP Laptop Hinge Repair Cost" */
    if ( 'repairs' === $mode && preg_match( '/\sCost$/i', $title ) && ! preg_match( '/\b(repair|replacement|upgrade|diagnostics)\b/i', $title ) ) {
        $verb = preg_match( '/\b(battery|screen|keyboard|touchpad|speaker|fan|hard drive|headphone jack|body)\b/i', $title ) ? 'Replacement' : 'Repair';
        return preg_replace( '/\sCost$/i', " $verb Cost", $title );
    }
    return $title;
}

/* ---------- feed photos ---------- */

/* Main photo shows a whole laptop, or the wrong version of the part; the
 * second photo shows what is sold. */
function nss_pd_second_photo_first() {
    $ids = array( 9591, 9595, 9726, 9764, 9777 );
    /* Photos arranged in the stock app keep that order. */
    return function_exists( 'nss_stock_rewritten' ) ? array_values( array_diff( $ids, array_keys( nss_stock_rewritten( 'photos' ) ) ) ) : $ids;
}

function nss_pd_feed_images( $id, $urls, $mode = 'parts' ) {
    $id = (int) $id;
    if ( 'repairs' === $mode ) {
        $file = "/assets/repair-photos/$id.jpg";
        if ( is_readable( get_stylesheet_directory() . $file ) ) return array( get_stylesheet_directory_uri() . $file );
        return $urls;
    }
    if ( in_array( $id, nss_pd_second_photo_first(), true ) && count( $urls ) > 1 ) {
        $first   = $urls[0];
        $urls[0] = $urls[1];
        $urls[1] = $first;
    }
    return $urls;
}

/* ---------- identifiers ---------- */

/** A barcode Google can accept: right length and a correct check digit. */
function nss_pd_valid_gtin( $gtin ) {
    $gtin = (string) $gtin;
    if ( ! preg_match( '/^(\d{8}|\d{12,14})$/', $gtin ) || ! (int) $gtin ) return false;
    $digits = array_map( 'intval', str_split( $gtin ) );
    $check  = array_pop( $digits );
    $sum    = 0;
    foreach ( array_reverse( $digits ) as $i => $d ) $sum += $d * ( $i % 2 ? 1 : 3 );
    return ( 10 - $sum % 10 ) % 10 === $check;
}

/* Branded retail goods whose brand the name lookup misses, with the maker's
 * part number where the listing states it. */
function nss_pd_identifiers( $id ) {
    $map = array(
        8473 => array( 'brand' => 'Seagate', 'mpn' => 'ST1000LM035' ),
        9910 => array( 'brand' => 'HyperX' ),
        9919 => array( 'brand' => 'Zebronics' ),
    );
    return $map[ (int) $id ] ?? array();
}

/* Retail goods that do have a barcode we don't hold yet: don't tell Google
 * that no identifier exists. */
function nss_pd_has_unknown_barcode( $id ) {
    return in_array( (int) $id, array( 8473, 9910, 9919, 9980, 9988, 10023, 10147 ), true );
}

/* Third-party parts: the laptop brand is not the maker. */
function nss_pd_is_compatible( $name ) {
    return (bool) preg_match( '/\bcompatible\b/i', $name );
}

/* ---------- descriptions ---------- */

function nss_pd_descriptions() {
    return array(
        8463 => '<p>ADATA FALCON 1TB PCIe Gen3x4 M.2 2280 NVMe SSD for laptops and desktops. Rated read and write speeds of up to 3100 MB/s and 1500 MB/s.</p><p>Check that your laptop has an M.2 2280 slot that supports NVMe before ordering, or send us your model number and we will confirm it.</p>',
        8478 => '<p>Replacement battery for the Acer Nitro 16 (AN16-41, AN16-51). It replaces battery models AP21D8M and KT.0040G.015 and fits in the same place as the old battery.</p><p>Before ordering, compare the model number, voltage and capacity printed on your present battery, or send us a photo of the label and we will confirm the match.</p>',
        11873 => '<p>LCD back cover (top cover) with front bezel for Dell Inspiron 15 laptops. Use it to replace a lid that is cracked, broken, loose or scratched.</p><ul><li>Fits: Dell Inspiron 15 3510, 3511, 3515, 3520 and 3525</li><li>Colours: black or silver, subject to stock</li><li>Includes: back cover and front bezel</li></ul><h3>Fitting</h3><p>Our technicians can fit the cover at a service centre or, in some cities, at your home. Fitting is included in the price. Inspection or visit charges may apply, and we tell you before the visit.</p><h3>Before you order</h3><p>Send your laptop model number and colour on WhatsApp. The final price depends on the model, colour and the condition of the hinges, and we confirm it with you first.</p>',
        9735 => '<p>Replacement 15.6 inch screen for the HP 15s-du0094tu laptop. Use it to replace a cracked, flickering, dim or broken display.</p><ul><li>Size: 15.6 inch</li><li>Resolution: Full HD 1920 x 1080, IPS panel</li><li>Connector: 30 pin eDP, bottom right</li><li>Finish: anti-glare matte</li></ul><p>Before ordering, check the connector, finish and resolution of your present screen, or send us your model number and we will confirm the fit.</p>',
        9764 => '<p>Replacement 13.5 inch touch screen display for the Microsoft Surface Book 2 (HNL-00001). It fits the detachable tablet part of the device.</p><ul><li>Size: 13.5 inch, 3:2</li><li>Resolution: 3000 x 2000</li><li>Touch: 10 point multi-touch, works with Surface Pen</li></ul><p>Send us your Surface model number before ordering and we will confirm the fit.</p>',
        9774 => '<p>Replacement 15 inch touch screen display for the Microsoft Surface Book 3. It fits the detachable tablet part of the device.</p><ul><li>Size: 15 inch, 3:2</li><li>Resolution: 3240 x 2160</li><li>Touch: 10 point multi-touch, works with Surface Pen</li></ul><p>Send us your Surface model number before ordering and we will confirm the fit.</p>',
        9777 => '<p>Replacement 13.5 inch touch screen display for the Microsoft Surface Laptop 5. Use it to replace a cracked, unresponsive or faulty screen.</p><ul><li>Size: 13.5 inch, 3:2</li><li>Resolution: 2256 x 1504</li><li>Touch: 10 point multi-touch</li></ul><p>This part is for the 13.5 inch model only. Send us your Surface model number before ordering and we will confirm the fit.</p>',
    );
}

/* No product claims to be "genuine" or "original" until the supplier can prove
 * it, so this runs on every product. */
function nss_pd_no_genuine( $id, $text ) {
    if ( ! is_string( $text ) || ! preg_match( '/genuine|original/i', $text ) ) return $text;
    $out = str_replace( array( ' (4.5mm Pin, Original)', 'SR03XL Original OEM', 'Display Screen**' ), array( ' (4.5mm Pin)', 'SR03XL', 'Display Screen.' ), $text );
    /* Tags already stripped: "Laptop BatteryGenuine HP" -> "Laptop Battery. HP" */
    $out = preg_replace( '/(?<=[\w)])Genuine(?:\s|&nbsp;)+/u', '. ', $out );
    $out = preg_replace_callback( '/(?<=[\w)]\. )replacement/u', function () { return 'Replacement'; }, (string) $out );
    /* "Genuine replacement" -> "Replacement", also across an opening tag. */
    $out = preg_replace_callback( '/\bGenuine(?:\s|&nbsp;)+((?:<[^>]*>)*)(\w)/u', function ( $m ) {
        return $m[1] . strtoupper( $m[2] );
    }, (string) $out );
    $out = preg_replace( '/\bgenuine(?:\s|&nbsp;)+/u', '', (string) $out );
    return is_string( $out ) && '' !== $out ? $out : $text;
}

function nss_pd_description( $id, $text ) {
    $map = nss_pd_descriptions();
    if ( isset( $map[ (int) $id ] ) ) return $map[ (int) $id ];
    if ( ! is_string( $text ) ) return $text;
    /* "Original" is only for parts the supplier can prove are original. */
    $original = array(
        8502 => array( 'this original Acer' => 'this Acer' ),
        9583 => array( ', designed for the 15-inch model featuring' => ', featuring' ),
        9617 => array( 'this original 2.6 GHz' => 'this 2.6 GHz' ),
        9932 => array( ' Original OEM' => '' ),
        9938 => array( 'this original Lenovo' => 'this Lenovo' ),
        9941 => array( 'Original Charger' => 'Charger' ),
    );
    if ( isset( $original[ (int) $id ] ) ) $text = strtr( $text, $original[ (int) $id ] );
    return nss_pd_no_genuine( $id, $text );
}

add_filter( 'woocommerce_product_get_description', 'nss_pd_filter_description', 5, 2 );
function nss_pd_filter_description( $text, $product = null ) {
    /* Not in wp-admin or REST: editors must see and save the stored text. */
    if ( ! is_object( $product ) || is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) return $text;
    return nss_pd_description( $product->get_id(), $text );
}
add_filter( 'woocommerce_product_get_short_description', 'nss_pd_filter_short', 5, 2 );
function nss_pd_filter_short( $text, $product = null ) {
    if ( ! is_object( $product ) || is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) return $text;
    return nss_pd_no_genuine( $product->get_id(), $text );
}
add_filter( 'the_content', 'nss_pd_filter_content', 1 );
function nss_pd_filter_content( $content ) {
    if ( is_admin() || ! nss_is_product() || (int) get_the_ID() !== (int) get_queried_object_id() ) return $content;
    return nss_pd_description( get_the_ID(), $content );
}

/* The stored excerpt also feeds the page summary, meta and social text. */
add_filter( 'woocommerce_short_description', 'nss_pd_summary_text', 5 );
add_filter( 'rank_math/frontend/description', 'nss_pd_summary_text', 90 );
add_filter( 'rank_math/opengraph/facebook/og_description', 'nss_pd_summary_text', 90 );
add_filter( 'rank_math/opengraph/twitter/twitter_description', 'nss_pd_summary_text', 90 );
function nss_pd_summary_text( $text ) {
    return nss_is_product() ? nss_pd_no_genuine( 0, $text ) : $text;
}

/* ---------- page schema ---------- */

add_filter( 'rank_math/json_ld', 'nss_pd_json_ld', 100 );
function nss_pd_json_ld( $data ) {
    if ( ! is_array( $data ) || ! nss_is_product() ) return $data;
    $product = nss_get_current_product();
    if ( ! $product || nss_is_cost_page( $product ) ) return $data;
    foreach ( $data as $key => $entity ) {
        if ( is_array( $entity ) && array_intersect( array( 'Product', 'ProductGroup' ), (array) ( $entity['@type'] ?? array() ) ) ) {
            $data[ $key ] = nss_pd_product_schema( $entity, $product );
        }
    }
    return $data;
}
add_filter( 'woocommerce_structured_data_product', 'nss_pd_wc_schema', 20, 2 );
function nss_pd_wc_schema( $data, $product = null ) {
    return is_array( $data ) && $data && is_object( $product ) ? nss_pd_product_schema( $data, $product ) : $data;
}

function nss_pd_product_schema( $entity, $product ) {
    $id = (int) $product->get_id();
    foreach ( array( 'gtin', 'gtin8', 'gtin12', 'gtin13', 'gtin14' ) as $k ) {
        if ( isset( $entity[ $k ] ) && ( (string) $id === (string) $entity[ $k ] || ! nss_pd_valid_gtin( $entity[ $k ] ) ) ) unset( $entity[ $k ] );
    }
    $conditions = array( 'refurbished' => 'RefurbishedCondition', 'used' => 'UsedCondition', 'new' => 'NewCondition' );
    $condition  = 'https://schema.org/' . $conditions[ nss_mf_condition( $product->get_name() ) ];
    if ( isset( $entity['itemCondition'] ) ) $entity['itemCondition'] = $condition;
    if ( ! empty( $entity['offers'] ) && is_array( $entity['offers'] ) ) {
        if ( isset( $entity['offers']['@type'] ) ) {
            $entity['offers']['itemCondition'] = $condition;
        } else {
            foreach ( $entity['offers'] as $i => $offer ) {
                if ( is_array( $offer ) ) $entity['offers'][ $i ]['itemCondition'] = $condition;
            }
        }
    }
    $ids = nss_pd_identifiers( $id );
    if ( ! empty( $ids['mpn'] ) ) $entity['mpn'] = $ids['mpn'];
    if ( ! empty( $ids['brand'] ) ) $entity['brand'] = array( '@type' => 'Brand', 'name' => $ids['brand'] );
    if ( function_exists( 'nss_ps_schema' ) ) $entity = nss_ps_schema( $entity, $id );
    if ( isset( $entity['description'] ) ) $entity['description'] = nss_pd_no_genuine( $id, $entity['description'] );
    return $entity;
}

/* ---------- posters with a wrong phone number ---------- */

/* These uploaded posters print phone numbers that are not ours. Show the clean
 * photo instead until corrected posters are uploaded. */
function nss_pd_poster_map() {
    return array(
        'Acer-Laptop-Motherboard-Cost-Ad.webp'                 => 11420,
        'Acer-Laptop-Headphone-Jack-Cost-Poster.webp'          => 11426,
        'Acer-Laptop-Power-Components-Ad.webp'                 => 11432,
        'Acer-Laptop-Touchpad-Product-Ad.webp'                 => 11438,
        'Acer-Laptop-Hardware-Repair-Graphic.webp'             => 11444,
        'Acer-Laptop-SSD-HDD-Cost.webp'                        => 11450,
        'Acer-Laptop-Speaker-Cost-Promo.webp'                  => 11456,
        'Acer-Laptop-Fan-Cost-Advertisement-1.webp'            => 11462,
        'Acer-Laptop-Hinge-Cost-Graphic.webp'                  => 11468,
        'Acer-Laptop-Battery-Cost-Infographic.webp'            => 11474,
        'Acer-Laptop-Keyboard-Upgrade-Ad.webp'                 => 11480,
        'Acer-Laptop-Screen-Cost-Ad.webp'                      => 11486,
        'Acer-Laptop-Body-Cost-Promo.webp'                     => 11492,
        'NSS_Microsoft20Surface20Hard20Drive20Cost.jpg'        => 11694,
    );
}

/** Clean photo array( url, width, height ) for an attachment, or false. */
function nss_pd_clean_poster( $attachment_id ) {
    static $cache = array();
    $attachment_id = (int) $attachment_id;
    if ( isset( $cache[ $attachment_id ] ) ) return $cache[ $attachment_id ];
    $name = basename( (string) get_post_meta( $attachment_id, '_wp_attached_file', true ) );
    $map  = nss_pd_poster_map();
    $out  = false;
    if ( isset( $map[ $name ] ) ) {
        $file = '/assets/repair-photos/' . $map[ $name ] . '.jpg';
        $path = get_stylesheet_directory() . $file;
        $size = is_readable( $path ) ? getimagesize( $path ) : false;
        if ( $size ) $out = array( get_stylesheet_directory_uri() . $file, $size[0], $size[1] );
    }
    return $cache[ $attachment_id ] = $out;
}

add_filter( 'wp_get_attachment_image_src', 'nss_pd_poster_src', 20, 2 );
function nss_pd_poster_src( $image, $attachment_id ) {
    if ( is_admin() || ! $image ) return $image;
    $clean = nss_pd_clean_poster( $attachment_id );
    return $clean ? array( $clean[0], $clean[1], $clean[2], false ) : $image;
}
add_filter( 'wp_get_attachment_url', 'nss_pd_poster_url', 20, 2 );
function nss_pd_poster_url( $url, $attachment_id ) {
    if ( is_admin() ) return $url;
    $clean = nss_pd_clean_poster( $attachment_id );
    return $clean ? $clean[0] : $url;
}
add_filter( 'wp_calculate_image_srcset', 'nss_pd_poster_srcset', 20, 5 );
function nss_pd_poster_srcset( $sources, $size, $src, $meta, $attachment_id ) {
    return ! is_admin() && nss_pd_clean_poster( $attachment_id ) ? array() : $sources;
}
