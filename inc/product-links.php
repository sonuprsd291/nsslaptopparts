<?php
/**
 * Search visibility for product pages.
 *
 *  - Repair listings: one clear name ("Dell Laptop Charging Port & Power
 *    Repair"), used for the heading, the Shopping title and the page text, and
 *    the live starting price in the Google title.
 *  - Parts and laptops: Google title and description built from checked facts
 *    and the live price.
 *  - Related links on every product page, so each product is linked from
 *    several others. In December 2026 most repair listings had only two
 *    internal links and Google had not indexed them.
 *  - Sitemap dates and caches refreshed once after each release.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* Raise with a release that changes product pages: refreshes caches once. */
define( 'NSS_PL_BUILD', '3.28.0' );
define( 'NSS_PL_UPDATED', '2026-12-30T00:00:00+05:30' );

/* =====================================================
   1. REPAIR LISTING NAMES
   ===================================================== */

/* URL part => heading words, sentence words. */
function nss_pl_repair_kinds() {
    return array(
        'motherboard'                 => array( 'Motherboard Repair', 'motherboard repair' ),
        'headphone-jack'              => array( 'Headphone Jack Repair', 'headphone jack repair' ),
        'power-button-jack-ic'        => array( 'Charging Port & Power IC Repair', 'charging port and power IC repair' ),
        'touchpad'                    => array( 'Touchpad Replacement', 'touchpad replacement' ),
        'hardware-repair-diagnostics' => array( 'Hardware Diagnosis', 'hardware diagnosis' ),
        'hard-drive'                  => array( 'SSD & Hard Drive Replacement', 'SSD or hard drive replacement' ),
        'speaker'                     => array( 'Speaker Replacement', 'speaker replacement' ),
        'fan'                         => array( 'Fan Replacement', 'fan replacement' ),
        'hinge'                       => array( 'Hinge Repair', 'hinge repair' ),
        'battery'                     => array( 'Battery Replacement', 'battery replacement' ),
        'keyboard'                    => array( 'Keyboard Replacement', 'keyboard replacement' ),
        'screen'                      => array( 'Screen Replacement', 'screen replacement' ),
        'body'                        => array( 'Body Replacement', 'body replacement' ),
        'upgrade'                     => array( 'RAM & SSD Upgrade', 'RAM and SSD upgrade' ),
    );
}

/* URL part => brand name, device name. */
function nss_pl_repair_brands() {
    return array(
        'hp'        => array( 'HP', 'HP Laptop' ),
        'dell'      => array( 'Dell', 'Dell Laptop' ),
        'lenovo'    => array( 'Lenovo', 'Lenovo Laptop' ),
        'asus'      => array( 'Asus', 'Asus Laptop' ),
        'acer'      => array( 'Acer', 'Acer Laptop' ),
        'macbook'   => array( 'MacBook', 'MacBook' ),
        'microsoft' => array( 'Microsoft Surface', 'Microsoft Surface' ),
        'msi'       => array( 'MSI', 'MSI Laptop' ),
    );
}

/* Listings for one exact model: product ID => name, brand, kind. */
function nss_pl_model_repairs() {
    return array(
        11878 => array( 'HP Pavilion 14-CE Fan Replacement', 'hp', 'fan' ),
        11884 => array( 'Microsoft Surface Go 2 (1943) Motherboard Replacement', 'microsoft', 'motherboard' ),
        11886 => array( 'Microsoft Surface Go 2 (1943) Touchscreen Replacement', 'microsoft', 'screen' ),
        11888 => array( 'HP 15s-gr0012AU Screen Replacement', 'hp', 'screen' ),
        11890 => array( 'HP Pavilion 14-dh1178TU Battery Replacement', 'hp', 'battery' ),
        11892 => array( 'HP Pavilion 14-dh1178TU Touchscreen Replacement', 'hp', 'screen' ),
        12171 => array( 'MSI Claw A1M Motherboard & Charging Repair', 'msi', 'motherboard' ),
        12303 => array( 'HP Laptop Power IC Repair', 'hp', 'power-button-jack-ic' ),
        12373 => array( 'Lenovo IdeaPad Hinge Repair', 'lenovo', 'hinge' ),
        12377 => array( 'Lenovo IdeaPad Flex 5 Hinge Repair', 'lenovo', 'hinge' ),
        12389 => array( 'ASUS TUF F15 Power Button Repair', 'asus', 'power-button-jack-ic' ),
        12403 => array( 'ASUS Laptop Hinge Mount Repair', 'asus', 'hinge' ),
        11894 => array( 'HP Envy x360 13-ay1059AU Touchscreen Replacement', 'hp', 'screen' ),
    );
}

/**
 * array( name, phrase, brand, kind, model ) for a repair listing, or null.
 * name: "Dell Laptop Hinge Repair". phrase: "Dell laptop hinge repair".
 */
function nss_pl_repair( $id, $slug ) {
    if ( function_exists( 'nss_stock_rewritten' ) && isset( nss_stock_rewritten( 'name' )[ (int) $id ] ) ) return null;
    $models = nss_pl_model_repairs();
    if ( isset( $models[ (int) $id ] ) ) {
        $m = $models[ (int) $id ];
        return array( 'name' => $m[0], 'phrase' => preg_replace_callback( '/\b(?:(?:Fan|Motherboard|Touchscreen|Screen|Battery) Replacement|(?:Hinge|Hinge Mount|Power Button) Repair)$/', function ( $x ) { return strtolower( $x[0] ); }, $m[0] ), 'brand' => $m[1], 'kind' => $m[2], 'model' => true );
    }
    if ( ! preg_match( '/^([a-z]+)-laptop-([a-z-]+)-cost$/', (string) $slug, $m ) ) return null;
    $brands = nss_pl_repair_brands();
    $kinds  = nss_pl_repair_kinds();
    if ( ! isset( $brands[ $m[1] ], $kinds[ $m[2] ] ) ) return null;
    $device = $brands[ $m[1] ][1];
    return array(
        'name'   => $device . ' ' . $kinds[ $m[2] ][0],
        'phrase' => str_replace( ' Laptop', ' laptop', $device ) . ' ' . $kinds[ $m[2] ][1],
        'brand'  => $m[1], 'kind' => $m[2], 'model' => false,
    );
}

function nss_pl_repair_of( $product ) {
    return $product ? nss_pl_repair( $product->get_id(), $product->get_slug() ) : null;
}

/* =====================================================
   2. GOOGLE TITLES AND DESCRIPTIONS
   ===================================================== */

function nss_pl_rupees( $n ) {
    return "\u{20B9}" . number_format( (float) $n, 0, '.', ',' );
}

function nss_pl_len( $s ) {
    return function_exists( 'mb_strlen' ) ? mb_strlen( $s ) : strlen( $s );
}

/* First version that fits what Google shows. */
function nss_pl_first_fit( $options, $max = 60 ) {
    foreach ( $options as $o ) if ( nss_pl_len( $o ) <= $max ) return $o;
    return end( $options );
}

/* Kind of repair => words people search for, longest first. */
function nss_pl_title_words() {
    $part = array( 'Price & Replacement Cost', 'Replacement Price', 'Price' );
    return array(
        'battery'  => array( 'Battery', $part ),
        'screen'   => array( 'Screen', $part ),
        'keyboard' => array( 'Keyboard', $part ),
        'fan'      => array( 'Fan', $part ),
        'speaker'  => array( 'Speaker', $part ),
        'touchpad' => array( 'Touchpad', $part ),
        'body'     => array( 'Body', $part ),
        'motherboard'                 => array( 'Motherboard', array( 'Price & Repair Cost', 'Repair Price', 'Price' ) ),
        'hinge'                       => array( 'Hinge', array( 'Repair Cost in India', 'Repair Cost' ) ),
        'headphone-jack'              => array( 'Headphone Jack', array( 'Repair Cost in India', 'Repair Cost' ) ),
        'power-button-jack-ic'        => array( 'IC &', array( 'Charging Port Repair Cost', 'Charging Port Cost' ) ),
        'hardware-repair-diagnostics' => array( 'Repair', array( 'Service Charge & Diagnosis Cost', 'Service Charge' ) ),
        'hard-drive'                  => array( 'SSD &', array( 'Hard Disk Replacement Cost', 'Hard Disk Price' ) ),
        'upgrade'                     => array( 'RAM & SSD', array( 'Upgrade Price in India', 'Upgrade Price' ) ),
    );
}

/* "HP Laptop Battery Price & Replacement Cost from Rs 1,850 | NSS" */
function nss_pl_cost_title( $r, $price ) {
    $from  = $price > 0 ? ' from ' . nss_pl_rupees( $price ) : '';
    $words = nss_pl_title_words()[ $r['kind'] ] ?? null;
    $opts  = array();
    if ( $words && ! $r['model'] ) {
        $device = str_replace( 'Microsoft Surface', 'Surface', nss_pl_repair_brands()[ $r['brand'] ][1] );
        foreach ( $words[1] as $w ) {
            $t = $device . ' ' . $words[0] . ' ' . $w . $from;
            $opts[] = $t . ' | NSS';
            $opts[] = $t;
        }
        return nss_pl_first_fit( $opts );
    }
    $name = preg_replace( '/^Microsoft Surface (?!Go)/', 'Surface ', $r['name'] ) . ' Cost';
    return nss_pl_first_fit( array( $name . ' in India' . $from . ' | NSS', $name . $from . ' | NSS', $name . $from, $name . ' | NSS', $name ) );
}

/* Short names for parts and laptops, for the Google title. */
function nss_pl_short_names() {
    return array(
        8456  => 'ASUS ROG G531GT Laptop Speakers',
        8468  => 'Laptop DC Power Jack (Charging Port)',
        8473  => 'Seagate 1TB Laptop Hard Disk ST1000LM035',
        8478  => 'Acer Nitro 16 Battery AP21D8M',
        8489  => 'HP 15-da DC Jack Charging Port Cable',
        8494  => 'HP 14s-cf0055TU Touchpad',
        8502  => 'Acer Aspire ES1-131 Motherboard',
        9540  => 'MacBook Air M1 A2337 Display',
        9546  => 'MacBook Air A1369 Screen (Mid 2011)',
        9553  => 'MacBook Air 11 inch A1465 Battery',
        9556  => 'MacBook Air A1465 Battery (Early 2014)',
        9559  => 'A1417 MacBook Pro 15 inch Battery',
        9562  => 'A1494 MacBook Pro 15 inch Battery',
        9565  => 'MacBook Pro A1278 MagSafe Charger',
        9568  => 'MacBook Air A1369 Hinge',
        9571  => 'MacBook Air A1369 Keyboard',
        9574  => 'MacBook Air A1465 Keyboard',
        9577  => 'MacBook Pro A1502 Keyboard',
        9580  => 'MacBook Pro A1706 Keyboard',
        9583  => 'MacBook Pro A1151 Logic Board',
        9588  => 'MacBook Pro A1278 Screen',
        9591  => 'MacBook Pro A1398 Retina Display',
        9595  => 'MacBook Air A1466 Screen',
        9599  => 'MacBook Air A1369 Battery',
        9600  => 'MacBook Pro 16 inch A2141 Battery',
        9601  => 'MacBook Air M1 A2337 Keyboard',
        9603  => 'MacBook Pro 16 inch A2141 Keyboard',
        9606  => 'Apple 96W USB-C MacBook Charger',
        9609  => 'MacBook USB-C Charger A1706 A1708',
        9611  => 'MacBook Pro A1278 Hinge',
        9613  => 'MacBook Air M1 A2337 Hinge',
        9615  => 'MacBook Pro A1286 Logic Board',
        9617  => 'MacBook Pro A1261 Logic Board',
        9667  => 'Dell Alienware 13 R2 Screen',
        9675  => 'HP Pavilion x360 13-u131TU Screen',
        9720  => 'Dell Alienware 15 R4 Screen',
        9726  => 'Dell G3 3500 Screen',
        9729  => 'HP L20376-001 Laptop Screen',
        9735  => 'HP 15s-du0094tu Display 15.6 FHD',
        9746  => 'Lenovo IdeaPad 110 Screen',
        9749  => 'Lenovo ThinkPad L420 Screen',
        9752  => 'Asus ZenBook 14 UX433FA Screen',
        9758  => 'Asus ROG Flow X16 Screen',
        9761  => 'Asus ROG Zephyrus Duo 16 Screen',
        9764  => 'Microsoft Surface Book 2 Screen',
        9774  => 'Microsoft Surface Book 3 Screen',
        9777  => 'Microsoft Surface Laptop 5 Screen',
        9891  => 'HP 2000, 430, 431, 435, 630 Keyboard',
        9904  => 'Dell Alienware 15 R2 Keyboard',
        9908  => 'Lenovo ThinkPad Edge E430 E435 Keyboard',
        9910  => 'HyperX Alloy Core RGB Keyboard',
        9919  => 'Zebronics K5000MW Wireless Keyboard',
        9932  => 'HP SR03XL Battery 4550mAh',
        9935  => 'Dell Inspiron 15 Battery',
        9938  => 'Lenovo 45W Laptop Charger',
        9941  => 'HP 65W Laptop Charger Blue Pin',
        9945  => '90W Charger for HP Laptop, Blue Pin',
        9948  => 'Dell 65W Type-C Laptop Charger',
        9952  => 'HP Pavilion 15 Hinges (15-p001tx)',
        9960  => 'HP Laptop Bottom Base Cover',
        9980  => 'MSI G255F 25 inch 180Hz Monitor',
        9988  => 'Acer EK220Q 21.5 inch IPS Monitor',
        10023 => 'Sony INZONE M10S 480Hz Monitor',
        10101 => 'Refurbished Dell Latitude 7490 i5',
        10104 => 'Refurbished HP EliteBook 840 G3 i5 16GB',
        10107 => 'Refurbished Lenovo E40-70 i5',
        10111 => 'Refurbished Microsoft Surface Laptop i5',
        10116 => 'Refurbished MacBook Pro A1278 i5',
        10119 => 'Refurbished HP 450 Laptop i3 3rd Gen',
        10122 => 'Refurbished Lenovo ThinkPad T480 i5',
        10127 => 'Refurbished Dell Precision 5530 i7',
        10134 => 'Refurbished Lenovo V310 i5 7th Gen',
        10144 => 'Refurbished HP EliteBook 830 G7 i5',
        10147 => 'MacBook Air M4 2025 16GB/256GB',
        10150 => 'Refurbished MacBook Pro 14 M2 Pro A2779',
        10157 => 'Refurbished Dell Latitude 5470 i5',
        10163 => 'Refurbished Dell Latitude 5410 i5 10th Gen',
        10166 => 'Refurbished ASUS ZenBook Flip S OLED i7',
        10182 => 'Dell Inspiron 15 3530 Motherboard LA-M369P',
        10185 => 'HP Pavilion 15-r Motherboard LA-A992P',
        11873 => 'Dell Inspiron 15 3511 3520 Back Cover & Bezel',
        12149 => 'Dell Latitude 3420 Laptop Keyboard',
        12152 => 'Surface Pro 8 9 11 Keyboard, Black',
        12154 => 'InnoLux 15.6 FHD IPS Screen 30 Pin',
        12156 => 'Surface Pro 3 4 5 6 7 7+ Keyboard, Grey',
        12158 => 'Surface Laptop 3 and 4 Keyboard',
        12161 => 'Surface Pro 8 9 11 Keyboard, Platinum',
        12163 => 'Surface Laptop 1 and 2 Keyboard',
        12165 => 'Microsoft Surface 65W Charger',
        12167 => 'Microsoft Surface 44W Charger',
        12169 => 'Microsoft Surface 102W Charger 1798',
        12173 => 'Surface Book Battery Replacement',
        12176 => 'HP Omen 16 Body Parts',
        12178 => 'Surface Pro 5 and Pro 6 Battery',
        12180 => 'HP Envy Laptop Touchpad',
        12182 => 'HP Pavilion Aero 13 Screen',
        12184 => 'Surface Laptop 3 Battery G3HTA052H',
        12186 => 'Surface Pro 4 Battery G3HTA027H',
        12188 => 'HP Pavilion Gaming 15 Screen 144Hz',
        12190 => 'HP Victus Touchpad with Flex Cable',
        12192 => 'Surface Laptop 1 and 2 Battery G3HTA036H',
        12194 => 'ASUS Vivobook 16X Hinge Set',
        12196 => 'ASUS Vivobook Pro 15 Body Parts',
        12198 => 'ASUS Laptop Hinge Set',
        12200 => 'ASUS ZenBook 14 OLED UX3402 Screen',
        12202 => 'HP Laptop Display Replacement',
        12204 => 'HP Victus Laptop Body Parts',
        12206 => 'HP Victus Laptop Battery',
        12208 => 'HP Victus Hinge Set',
        12210 => 'HP LCD LED Laptop Screen',
        12212 => 'HP Omen 16 Screen 16.1 inch',
        12214 => 'HP 15s Display 15.6 inch',
        12216 => 'HP Envy x360 Touchpad',
        12229 => 'ASUS ZenBook 14 LCD Screen',
        12239 => 'HP Victus Touchpad Replacement',
        12241 => 'JOGEEK P4X4 512GB NVMe SSD Gen4',
        12243 => 'ASUS VivoBook 15 X512 Hinge Set',
        12245 => 'ASUS Vivobook S14 OLED Screen',
        12247 => 'ASUS ROG Strix G15 Screen',
        12249 => 'ASUS TUF Gaming Body Parts',
        12251 => 'ASUS VivoBook Touchpad',
        12253 => 'ASUS TUF Gaming Hinge Set',
        12255 => 'ASUS VivoBook 16X Left and Right Hinges',
        12257 => 'ASUS ZenBook 14 Q407 Screen FHD 30 Pin',
        12259 => 'ASUS VivoBook 16X Screen',
        12261 => 'ASUS VivoBook Body Parts',
        12263 => 'ASUS VivoBook 15 Screen',
        12265 => 'HP Laptop Cooling Fan',
        12267 => 'HP Victus Motherboard',
        12269 => 'HP x360 Touchscreen Display',
        12271 => 'HP Victus 15 and 16 Hinges',
        12273 => 'HP Pavilion Laptop Speakers',
        12275 => 'HP Envy Hinge Set',
        12277 => 'HP Omen Touchpad',
        12279 => 'HP Envy Laptop Screen',
        12281 => 'HP Victus Battery Replacement',
        12283 => 'HP Pavilion Gaming Speakers',
        12285 => 'HP Pavilion x360 Body Parts',
        12287 => 'HP Envy x360 Body Parts',
        12289 => 'Lenovo IdeaPad Slim 5 Hinges',
        12291 => 'HP Envy x360 Keyboard',
        12293 => 'Lenovo Yoga Slim 6 Motherboard',
        12295 => 'HP Pavilion Laptop Screen',
        12297 => 'Lenovo Legion 5 Screen',
        12299 => 'HP Envy x360 Trackpad / Clickpad',
        12301 => 'HP Envy x360 Hinge Set',
        12305 => 'HP Victus Left and Right Screen Hinges',
        12307 => 'HP Pavilion Gaming Body Parts',
        12309 => 'HP Pavilion x360 Touchscreen',
        12311 => 'HP Pavilion Gaming 144Hz Display',
        12313 => 'Lenovo Legion 5i Motherboard',
        12315 => 'HP ZBook Laptop Screen',
        12317 => 'HP Envy x360 Motherboard',
        12319 => 'Lenovo LOQ RTX 3050 Motherboard',
        12321 => 'HP i5 12th Gen Motherboard',
        12323 => 'HP 15s Laptop Body Parts',
        12325 => 'Lenovo ThinkPad Screen',
        12327 => 'HP Chromebook x360 Display',
        12329 => 'HP Spectre x360 Display',
        12331 => 'ASUS Laptop Internal Speakers',
        12333 => 'Lenovo LOQ Battery',
        12335 => 'ASUS OLED Laptop Screen',
        12337 => 'HP Chromebook Motherboard',
        12340 => 'ASUS Vivobook Pro 15 Motherboard',
        12342 => 'ASUS Laptop Cooling Fan',
        12344 => 'Lenovo LOQ i5 RTX 2050 Motherboard',
        12346 => 'HP Victus Laptop Keyboard',
        12348 => 'ASUS ZenBook Laptop Screen',
        12350 => 'Lenovo IdeaPad Flex 5 Screen',
        12352 => 'Lenovo LOQ 15 Laptop Battery',
        12355 => 'Lenovo LOQ Laptop Keyboard',
        12357 => 'Lenovo IdeaPad Slim 3 Hinges',
        12359 => 'Lenovo IdeaPad Slim 3 Screen',
        12361 => 'ASUS VivoBook 14 Motherboard',
        12363 => 'ASUS TUF F15 CPU and GPU Fan',
        12365 => 'ASUS VivoBook Laptop Speakers',
        12367 => 'ASUS VivoBook Laptop Trackpad',
        12369 => 'ASUS TUF F17 Top Panel',
        12371 => 'ASUS TUF F17 Body Cover Set',
        12375 => 'Lenovo Legion Laptop Screen',
        12379 => 'Lenovo IdeaPad 3 Screen',
        12381 => 'Lenovo Yoga Slim 7 Keyboard',
        12383 => 'Lenovo Gaming Laptop Motherboard',
        12385 => 'ASUS TUF A15 Laptop Screen',
        12387 => 'ASUS Laptop Display',
        12391 => '512GB SATA SSD for ASUS Laptop',
        12393 => 'ASUS TUF A14 Laptop Keyboard',
        12395 => 'ASUS Laptop Speaker Set',
        12397 => 'ASUS VivoBook 15 Pro Motherboard',
        12399 => 'ASUS Laptop Internal Fan',
        12401 => 'ASUS TUF F15 Laptop Fan',
        12406 => 'ASUS VivoBook Back Panel',
        12408 => 'ASUS VivoBook 15 Palmrest Keyboard',
        12410 => 'ASUS VivoBook 15 Top Panel',
        12412 => 'ASUS TUF F17 LCD Back Cover',
        12414 => '8GB DDR4 RAM for ASUS Laptop',
    );
}

function nss_pl_short_name( $id ) {
    if ( function_exists( 'nss_stock_rewritten' ) && isset( nss_stock_rewritten( 'name' )[ (int) $id ] ) ) return '';
    $names = nss_pl_short_names();
    if ( isset( $names[ (int) $id ] ) ) return $names[ (int) $id ];
    return (int) $id > 12414 && function_exists( 'get_post_field' ) ? nss_pl_auto_name( (string) get_post_field( 'post_title', $id ) ) : '';
}

/* A part added from the stock app that has no name above yet:
 * "ASUS TUF A15 Display Price in India | Screen Replacement Cost" -> "ASUS TUF A15 Display".
 * Empty when it is a repair, too long, or already the name of another part. */
function nss_pl_auto_name( $title ) {
    $t = nss_lt_name( html_entity_decode( $title, ENT_QUOTES, 'UTF-8' ) );
    if ( preg_match( '/\brepair\b|refurbished|renewed/i', $t ) ) return '';
    $t = (string) preg_split( '/\s+[\x{2013}\x{2014}|-]\s+/u', $t )[0];
    $t = preg_replace( array( '/\s+in india\b.*$/i', '/\s+(?:price|cost)\b/i', '/\s+replacement(?:\s+service)?$/i' ), '', $t );
    $t = trim( preg_replace( '/\s{2,}/', ' ', $t ), " \t:,|-" );
    if ( nss_pl_len( $t ) < 12 || nss_pl_len( $t ) > 42 || in_array( strtolower( $t ), array_map( 'strtolower', nss_pl_short_names() ), true ) ) return '';
    return preg_replace_callback( '/\b(laptop|motherboard|screen|display|battery|keyboard|touchpad|speaker|hinge|fan)(s?)\b/', function ( $m ) { return ucfirst( $m[0] ); }, $t );
}

function nss_pl_part_title( $name ) {
    return nss_pl_first_fit( array( $name . ' Price in India | NSS', $name . ' Price in India', $name . ' Price | NSS', $name . ' | NSS', $name ) );
}

/* "Buy X for Rs 1,250. Fits: ... Free delivery across India, ..." */
function nss_pl_part_description( $name, $price, $specs, $in_stock, $laptop ) {
    $out = ( $in_stock ? 'Buy ' : '' ) . $name . ( $price > 0 ? ( $in_stock ? ' for ' : ', ' ) . nss_pl_rupees( $price ) : '' ) . '.';
    $bits = array();
    foreach ( array( 'Fits', 'Works with', 'Processor', 'Chip', 'RAM', 'Memory', 'Storage', 'Size', 'Display', 'Resolution', 'Output', 'Connector', 'Capacity', 'Refresh rate' ) as $k ) {
        if ( ! isset( $specs[ $k ] ) || preg_match( '/confirm|depending|send your|by model/', $specs[ $k ] ) ) continue;
        $v = preg_replace( '/, (?:on board|check your charger tip)$/', '', $specs[ $k ] );
        if ( false !== strpos( $name . ' ' . implode( ' ', $bits ), $v ) ) continue; /* already said */
        if ( in_array( $k, array( 'Fits', 'Works with' ), true ) ) $v = $k . ' ' . $v;
        if ( 'RAM' === $k || 'Memory' === $k ) $v .= ' RAM';
        if ( nss_pl_len( implode( ', ', $bits ) . $v ) > 46 ) continue;
        $bits[] = $v;
    }
    if ( $bits ) $out .= ' ' . implode( ', ', $bits ) . '.';
    $out .= ' Free delivery in India, 7-day replacement.';
    return $out . ( $laptop ? ' Ask us on WhatsApp first.' : ' Check the fit on WhatsApp first.' );
}

/* After the saved Rank Math titles (10) and the theme's other title rules. */
add_filter( 'rank_math/frontend/title', 'nss_pl_seo_title', 42 );
function nss_pl_seo_title( $title ) {
    if ( nss_is_product() ) {
        $p = nss_get_current_product();
        if ( ! $p ) return $title;
        $r = nss_pl_repair_of( $p );
        if ( $r ) return nss_pl_cost_title( $r, (float) $p->get_price() );
        $short = nss_pl_short_name( $p->get_id() );
        return '' !== $short && (float) $p->get_price() > 0 ? nss_pl_part_title( $short ) : $title;
    }
    /* Repair-by-problem pages: "Laptop Hinge Repair Cost in India from Rs 850 | NSS" */
    if ( function_exists( 'nss_rt_current_term' ) && ( $term = nss_rt_current_term() ) && preg_match( '/^(.*\bCost) in India\b/', (string) $title, $m ) ) {
        $range = nss_cat_price_range( nss_cat_products( $term ) );
        if ( $range[0] > 0 ) {
            $from = ' from ' . nss_pl_rupees( $range[0] );
            return nss_pl_first_fit( array( $m[1] . ' in India' . $from . ' | NSS', $m[1] . $from . ' | NSS', $title ) );
        }
    }
    return $title;
}

add_filter( 'rank_math/frontend/description', 'nss_pl_seo_description', 42 );
function nss_pl_seo_description( $desc ) {
    if ( ! nss_is_product() || ! ( $p = nss_get_current_product() ) ) return $desc;
    $price = (float) $p->get_price();
    $r = nss_pl_repair_of( $p );
    if ( $r ) {
        if ( 'power-button-jack-ic' === $r['kind'] && ! $r['model'] && $price > 0 ) {
            return str_replace( ' Laptop', ' laptop', nss_pl_repair_brands()[ $r['brand'] ][1] ) . ' IC repair cost from ' . nss_pl_rupees( $price ) . ': charging IC, power IC, DC jack, USB-C port and power button. We check it and confirm the price first.';
        }
        if ( ! $r['model'] ) return $desc; /* written one by one, with the live price */
        return $r['name'] . ( $price > 0 ? ' from ' . nss_pl_rupees( $price ) : '' ) . '. A technician checks ' . ( 12171 === (int) $p->get_id() ? 'the console' : 'your laptop' ) . ' and confirms the price before any work starts. Walk in or book doorstep pickup.';
    }
    $short = nss_pl_short_name( $p->get_id() );
    if ( '' === $short ) return $desc;
    return nss_pl_part_description( $short, $price, nss_ps_get( $p->get_id() ), $p->is_in_stock(), 'refurb' === nss_pp_type( $p ) || 10147 === (int) $p->get_id() );
}

/* =====================================================
   3. RELATED LINKS
   ===================================================== */

/* One row per published product, kept for 12 hours or until a product changes. */
function nss_pl_index() {
    static $rows = null;
    if ( null !== $rows ) return $rows;
    $rows = get_transient( 'nss_pl_index' );
    if ( is_array( $rows ) && $rows ) return $rows;
    $rows = array();
    $skip = nss_mf_excluded_ids();
    foreach ( wc_get_products( array( 'status' => 'publish', 'limit' => -1, 'orderby' => 'ID', 'order' => 'ASC' ) ) as $p ) {
        $id = (int) $p->get_id();
        if ( in_array( $p->get_catalog_visibility(), array( 'hidden', 'search' ), true ) ) continue;
        $r    = nss_pl_repair_of( $p );
        $type = $r ? 'service' : nss_pp_type( $p );
        $cat  = null;
        foreach ( (array) get_the_terms( $id, 'product_cat' ) as $t ) {
            if ( ! is_object( $t ) || ! isset( $t->term_id ) || 'uncategorized' === $t->slug ) continue;
            $depth = count( get_ancestors( $t->term_id, 'product_cat', 'taxonomy' ) );
            if ( ! $cat || $depth > $cat[2] ) $cat = array( (int) $t->term_id, $t->name, $depth );
        }
        $brand = strtolower( nss_cat_brand_of( $p->get_name() ) );
        if ( 'apple' === $brand ) $brand = 'macbook';
        $short = nss_pl_short_name( $id );
        $rows[ $id ] = array(
            'id'    => $id,
            'type'  => $type,
            'name'  => $r ? $r['name'] : ( '' !== $short ? $short : $p->get_name() ),
            'url'   => get_permalink( $id ),
            'price' => (float) $p->get_price(),
            'img'   => 'service' === $type ? '' : (string) get_the_post_thumbnail_url( $id, 'thumbnail' ),
            'brand' => $r ? $r['brand'] : $brand,
            'kind'  => $r ? $r['kind'] : str_replace( 'charging port', 'power-button-jack-ic', nss_ps_kind( $id ) ),
            'model' => $r ? $r['model'] : false,
            'cat'   => $cat ? $cat[0] : 0,
            'offer' => $p->is_in_stock() && (float) $p->get_price() > 0 && ! in_array( $id, $skip, true ),
        );
    }
    set_transient( 'nss_pl_index', $rows, 12 * HOUR_IN_SECONDS );
    return $rows;
}
foreach ( array( 'woocommerce_update_product', 'woocommerce_new_product', 'woocommerce_product_set_stock_status', 'woocommerce_delete_product', 'woocommerce_trash_product' ) as $nss_pl_hook ) add_action( $nss_pl_hook, 'nss_pl_flush_index' );
unset( $nss_pl_hook );
add_action( 'transition_post_status', 'nss_pl_flush_on_status', 10, 3 );
function nss_pl_flush_on_status( $new, $old, $post ) {
    if ( $new !== $old && isset( $post->post_type ) && 'product' === $post->post_type ) nss_pl_flush_index();
}
function nss_pl_flush_index() {
    delete_transient( 'nss_pl_index' );
}

/**
 * Parts or laptops to show with a product: the closest matches first, then
 * the next ones in the catalogue, so that every product is linked from others.
 */
function nss_pl_similar( $rows, $me, $type, $limit = 6, $fill = 2 ) {
    $pool = array();
    $n = 0;
    $at = 0;
    foreach ( $rows as $r ) {
        if ( $r['type'] !== $type || ! $r['offer'] ) continue;
        if ( $r['id'] < $me['id'] ) $at = $n + 1;
        $pool[ $n++ ] = $r;
    }
    if ( ! $n ) return array();
    $score = array();
    foreach ( $pool as $i => $r ) {
        if ( $r['id'] === $me['id'] ) continue;
        $s = 0;
        if ( $r['brand'] === $me['brand'] && 'other' !== $r['brand'] ) $s += 3;
        if ( '' !== $me['kind'] && $r['kind'] === $me['kind'] ) $s += 3;
        if ( $me['cat'] && $r['cat'] === $me['cat'] ) $s += 2;
        /* Nearer in the catalogue wins a tie; the order runs round to the start. */
        $score[ $i ] = array( $s, ( $i - $at + $n ) % $n );
    }
    uasort( $score, function ( $a, $b ) { return $b[0] - $a[0] ?: $a[1] - $b[1]; } );
    $best = array_keys( array_filter( $score, function ( $s ) { return $s[0] >= 3; } ) );
    $pick = array_slice( $best, 0, $limit - $fill );
    uasort( $score, function ( $a, $b ) { return $a[1] - $b[1]; } );
    foreach ( array_keys( $score ) as $i ) {
        if ( count( $pick ) >= $limit ) break;
        if ( ! in_array( $i, $pick, true ) ) $pick[] = $i;
    }
    return array_map( function ( $i ) use ( $pool ) { return $pool[ $i ]; }, $pick );
}

function nss_pl_repairs( $rows, $test ) {
    return array_filter( $rows, function ( $r ) use ( $test ) { return 'service' === $r['type'] && '' !== $r['kind'] && $test( $r ); } );
}

function nss_pl_chips( $title, $rows, $extra = array() ) {
    if ( ! $rows && ! $extra ) return;
    echo '<h3 class="nss-h3">' . esc_html( $title ) . '</h3><div class="nss-rc-chips">';
    foreach ( $rows as $r ) {
        echo '<a href="' . esc_url( $r['url'] ) . '">' . esc_html( $r['name'] ) . ( $r['price'] > 0 ? ' <small>from ' . esc_html( nss_pl_rupees( $r['price'] ) ) . '</small>' : '' ) . '</a>';
    }
    foreach ( $extra as $url => $label ) if ( $url ) echo '<a class="is-all" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
    echo '</div>';
}

/* The small white copy of a listing's photo, or its normal thumbnail. */
function nss_pl_photo( $r ) {
    $image = (int) get_post_thumbnail_id( $r['id'] );
    $white = $image && ! nss_pd_clean_poster( $image ) ? nss_white_photo( $image, false ) : null;
    $small = $white ? nss_white_small( $white[0] ) : '';
    return '' !== $small ? $small : $r['img'];
}

function nss_pl_cards( $rows ) {
    echo '<div class="nss-rc-list">';
    foreach ( $rows as $r ) {
        echo '<a class="nss-rc-item" href="' . esc_url( $r['url'] ) . '">'
            . ( $r['img'] ? '<img src="' . esc_url( nss_pl_photo( $r ) ) . '" alt="' . esc_attr( $r['name'] ) . '" width="56" height="56" loading="lazy">' : '<span class="nss-rc-item__ph" aria-hidden="true"></span>' )
            . '<span class="nss-rc-item__name">' . esc_html( $r['name'] ) . '</span>'
            . '<span class="nss-rc-item__price">' . esc_html( nss_pl_rupees( $r['price'] ) ) . '</span>'
            . '<span class="nss-rc-item__go" aria-hidden="true">&rarr;</span></a>';
    }
    echo '</div>';
}

/* Last block before the questions on every product page. */
function nss_pl_render( $c ) {
    $rows = nss_pl_index();
    $id   = (int) $c['product']->get_id();
    if ( ! isset( $rows[ $id ] ) ) return;
    $me     = $rows[ $id ];
    $brands = nss_pl_repair_brands();
    $has    = isset( $brands[ $me['brand'] ] );
    $rc     = 'macbook' === $me['brand'] ? 'apple' : $me['brand'];
    $hub    = $has && isset( nss_rc_brands()[ $rc ] ) ? array( nss_rc_url( $rc ) => 'All ' . nss_rc_brands()[ $rc ]['label'] . ' repair prices' ) : array();
    echo '<section class="nss-section nss-section--tint nss-pl" id="nss-related"><div class="nss-wrap">';

    if ( 'service' === $me['type'] ) {
        $device = $has ? $brands[ $me['brand'] ][1] : 'Laptop';
        $kind   = nss_pl_repair_kinds()[ $me['kind'] ] ?? null;
        echo '<h2 class="nss-h2">More repair prices</h2>';
        nss_pl_chips( 'Other ' . str_replace( ' Laptop', ' laptop', $device ) . ' repairs', nss_pl_repairs( $rows, function ( $r ) use ( $me ) {
            return $r['id'] !== $me['id'] && $r['brand'] === $me['brand'] && ( ! $r['model'] || $r['kind'] === $me['kind'] );
        } ), $hub );
        if ( $kind ) {
            nss_pl_chips( 'The same repair on other laptops', nss_pl_repairs( $rows, function ( $r ) use ( $me ) {
                return ! $r['model'] && $r['kind'] === $me['kind'] && $r['brand'] !== $me['brand'];
            } ), array(
                nss_rt_term_url( 'laptop-' . $me['kind'] ) => 'Laptop ' . $kind[1] . ' cost in India',
                home_url( '/laptop-repair-service/' )     => 'Laptop repair service',
            ) );
        }
        /* Parts of this brand only; the exact part when we sell it. */
        $parts = $has ? array_filter( nss_pl_similar( $rows, $me, 'part', 4, 0 ), function ( $r ) use ( $me ) { return $r['brand'] === $me['brand']; } ) : array();
        $exact = array_filter( $parts, function ( $r ) use ( $me ) { return $r['kind'] === $me['kind']; } );
        if ( $parts ) {
            echo '<h3 class="nss-h3">' . esc_html( $exact ? 'Only need the part?' : $brands[ $me['brand'] ][0] . ' parts we sell' ) . '</h3>';
            nss_pl_cards( $exact ?: $parts );
        }
    } else {
        $laptop  = 'refurb' === $me['type'];
        $similar = nss_pl_similar( $rows, $me, $me['type'] );
        if ( $similar ) {
            echo '<h2 class="nss-h2">' . ( $laptop ? 'Compare with other refurbished laptops' : 'Similar products' ) . '</h2>';
            nss_pl_cards( $similar );
        }
        $term = $me['cat'] ? get_term( $me['cat'], 'product_cat' ) : null;
        $link = $term && ! is_wp_error( $term ) ? get_term_link( $term ) : '';
        $more = is_string( $link ) && '' !== $link ? array( $link => 'All ' . html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' ) ) : array();
        $own  = $has ? nss_pl_repairs( $rows, function ( $r ) use ( $me ) { return $r['brand'] === $me['brand'] && ! $r['model']; } ) : array();
        /* A different set of repairs on each product, starting with the matching one. */
        $own  = array_values( $own );
        if ( $own ) {
            $from = $id % count( $own );
            $own  = array_merge( array_slice( $own, $from ), array_slice( $own, 0, $from ) );
            usort( $own, function ( $a, $b ) use ( $me ) { return (int) ( $b['kind'] === $me['kind'] ) - (int) ( $a['kind'] === $me['kind'] ); } );
        }
        nss_pl_chips( $has ? $brands[ $me['brand'] ][0] . ' repair prices' : 'More to see', array_slice( $own, 0, 5 ), $hub + $more );
    }
    echo '</div></section>';
}

add_action( 'wp_head', 'nss_pl_css', 41 );
function nss_pl_css() {
    if ( nss_is_product() ) echo '<style id="nss-pl-css">.nss-pl .nss-h3{margin-top:28px}.nss-pl .nss-rc-chips small{font-size:inherit;opacity:.7;white-space:nowrap}</style>' . "\n";
}

/* =====================================================
   4. SITEMAP DATES AND ONE-TIME REFRESH
   ===================================================== */

/* The page content comes from the theme, so WordPress keeps the old date. */
add_filter( 'rank_math/sitemap/entry', 'nss_pl_sitemap_entry', 20, 3 );
function nss_pl_sitemap_entry( $url, $type = '', $object = null ) {
    if ( ! is_array( $url ) || empty( $url['loc'] ) || false === strpos( $url['loc'], '/product/' ) ) return $url;
    if ( empty( $url['mod'] ) || strtotime( $url['mod'] ) < strtotime( NSS_PL_UPDATED ) ) $url['mod'] = NSS_PL_UPDATED;
    return $url;
}

add_action( 'init', 'nss_pl_refresh_once', 99 );
function nss_pl_refresh_once() {
    if ( NSS_PL_BUILD === get_option( 'nss_pl_build' ) ) return;
    update_option( 'nss_pl_build', NSS_PL_BUILD );
    nss_pl_flush_index();
    nss_mf_flush();
    if ( is_callable( array( '\RankMath\Sitemap\Cache', 'invalidate_storage' ) ) ) \RankMath\Sitemap\Cache::invalidate_storage();
}
