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
        12149 => 'Dell Latitude 3420 Laptop Keyboard Replacement, US Layout, Backlit, Grey',
        12152 => 'Microsoft Surface Pro 13 inch Keyboard with Slim Pen Storage, Black, for Surface Pro 8, 9, 10 for Business and 11',
        12154 => 'InnoLux N156HCA-EAB 15.6 inch Laptop Screen, Full HD IPS, 30 Pin',
        12156 => 'Backlit Keyboard with Touchpad for Microsoft Surface Pro 3, 4, 5, 6, 7 and 7+, Magnetic, Grey',
        12158 => 'Microsoft Surface Laptop 3 and 4 Keyboard Replacement, 13.5 and 15 inch, US Layout, Not Backlit',
        12161 => 'Microsoft Surface Pro Keyboard with Pen Storage 1964, Platinum Alcantara, for Surface Pro 8, 9, 10 and 11',
        12163 => 'Microsoft Surface Laptop 1 and 2 Keyboard Replacement, 13.5 inch, Model 1769 1782, Grey, US Layout',
        12165 => 'Microsoft Surface 65W Charger, Magnetic Connector Power Adapter for Surface Laptop, Pro and Go',
        12167 => 'Microsoft Surface 44W Charger, 15V 2.58A Magnetic Connector Power Adapter',
        12169 => 'Microsoft Surface 102W Charger Model 1798, Magnetic Connector Power Adapter with USB-A Port',
        12173 => 'Microsoft Surface Book and Surface Laptop Battery Replacement, Matched to Your Model',
        12176 => 'HP Omen 16 Laptop Body Parts: Top Lid, Bezel, Palmrest and Bottom Base',
        12178 => 'Microsoft Surface Pro 5 and Pro 6 Battery G3HTA038H Replacement, 7.57V 5400mAh',
        12180 => 'HP Envy Laptop Touchpad Replacement, Matched to Your Model',
        12182 => 'HP Pavilion Aero 13 Laptop Screen Replacement, 13.3 inch IPS Display',
        12184 => 'Microsoft Surface Laptop 3 13.5 inch Battery G3HTA052H DYNT02 Replacement, 7.58V 6041mAh',
        12186 => 'Microsoft Surface Pro 4 Battery G3HTA027H Replacement, Model 1724, 12.3 inch',
        12188 => 'HP Pavilion Gaming 15 Laptop Screen Replacement, 15.6 inch Full HD 144Hz',
        12190 => 'HP Victus 15 and 16 Laptop Touchpad Replacement with Flex Cable',
        12192 => 'Microsoft Surface Laptop 1 and 2 Battery G3HTA036H DYNK01 Replacement, 5970mAh, Model 1769 1782',
        12194 => 'ASUS Vivobook 16X Laptop Hinge Replacement, Left and Right Set, M1603 X1603 X1605 K3605',
        12196 => 'ASUS Vivobook Pro 15 Laptop Body Parts: Top Cover, Bezel, Palmrest and Bottom Base',
        12198 => 'ASUS Laptop Hinge Replacement, Left and Right Set, for Vivobook, ZenBook, TUF and ROG',
        12200 => 'ASUS ZenBook 14 OLED UX3402 Laptop Screen Replacement, 14 inch OLED Display',
        12202 => 'HP Laptop Screen Replacement for Pavilion, Victus, Envy and EliteBook, Matched to Your Model',
        12204 => 'HP Victus Laptop Body Parts: A, B, C and D Cover Replacement',
        12206 => 'HP Victus Laptop Battery Replacement, Matched to Your Model',
        12208 => 'HP Victus Laptop Hinge Replacement, Left and Right Hinge Set',
        12210 => 'HP Laptop Screen Replacement, LCD LED Display, Matched to Your Model',
        12212 => 'HP Omen 16 Laptop Screen Replacement, 16.1 inch Gaming Display',
        12214 => 'HP 15s Laptop Screen Replacement, 15.6 inch LED Display',
        12216 => 'HP Envy x360 Laptop Touchpad Replacement, Matched to Your Model',
        12229 => 'ASUS ZenBook 14 LCD Screen Replacement, 14 inch, Matched to Your Model',
        12239 => 'HP Victus 15 and 16 Laptop Touchpad Replacement, Matched to Your Model',
        12241 => 'JOGEEK P4X4 512GB NVMe SSD, M.2 2280, PCIe Gen4, for Laptops',
        12243 => 'ASUS VivoBook 15 X512U, X512D and F512D Laptop Hinges, Left and Right Set',
        12245 => 'ASUS Vivobook S14 OLED Laptop Screen Replacement, K3402 and M3402 Series',
        12247 => 'ASUS ROG Strix G15 Laptop Screen Replacement, 15.6 inch, G512 and G513 Series',
        12249 => 'ASUS TUF Gaming Laptop Body Replacement: Lid, Bezel, Palmrest or Bottom Base',
        12251 => 'ASUS VivoBook Laptop Touchpad Replacement, Matched to Your Model',
        12253 => 'ASUS TUF Gaming Laptop Hinges, Left and Right Set, Matched to Your Model',
        12255 => 'ASUS VivoBook 16X Laptop Hinge Replacement, Left and Right, by Model Number',
        12257 => 'ASUS ZenBook 14 Q407 Q407I Q407IQ Laptop Screen, 14 inch Full HD, 30 Pin, Non Touch',
        12259 => 'ASUS VivoBook 16X Laptop Screen Replacement, 16 inch, Matched to Your Model',
        12261 => 'ASUS VivoBook Laptop Body Replacement: Lid, Bezel, Palmrest or Bottom Base',
        12263 => 'ASUS VivoBook 15 Laptop Screen Replacement, 15.6 inch, Matched to Your Model',
        12265 => 'HP Laptop Cooling Fan for Pavilion, Victus, Omen, Envy and EliteBook, by Model',
        12267 => 'HP Victus 15 and 16 Laptop Motherboard Replacement, Matched to Your Model',
        12269 => 'HP x360 Laptop Touchscreen Replacement for Pavilion, Envy and Spectre x360',
        12271 => 'HP Victus 15 and Victus 16 Laptop Hinge Replacement, Left and Right',
        12273 => 'HP Pavilion Laptop Internal Speakers, Left and Right, Matched to Your Model',
        12275 => 'HP Envy Laptop Hinge Replacement, Left and Right, Matched to Your Model',
        12277 => 'HP Omen Gaming Laptop Touchpad Replacement, Matched to Your Model',
        12279 => 'HP Envy Laptop Screen Replacement, LCD Display Matched to Your Model',
        12281 => 'HP Victus 15 and 16 Laptop Battery Replacement, Matched to Your Model',
        12283 => 'HP Pavilion Gaming Laptop Speakers, Left and Right, 15-dk and 15-ec Series',
        12285 => 'HP Pavilion x360 Laptop Body Replacement: Lid, Bezel, Palmrest or Bottom Case',
        12287 => 'HP Envy x360 Laptop Body Replacement: Lid, Bezel, Palmrest or Bottom Case',
        12289 => 'Lenovo IdeaPad Slim 5 Laptop Hinge Replacement, Left and Right',
        12291 => 'HP Envy x360 Laptop Keyboard Replacement, Backlit or Not Backlit, by Model',
        12293 => 'Lenovo Yoga Slim 6 Laptop Motherboard Replacement, Matched to Your Model',
        12295 => 'HP Pavilion Laptop Screen Replacement, LCD Display Matched to Your Model',
        12297 => 'Lenovo Legion 5 Laptop Screen Replacement, Matched to Your Model',
        12299 => 'HP Envy x360 Laptop Trackpad and Clickpad Replacement, by Model Number',
        12301 => 'HP Envy x360 Laptop Hinge Replacement, Left and Right',
        12305 => 'HP Victus Laptop Screen Hinges, Left and Right, for 15-fa, 15-fb, 16-d, 16-e, 16-r and 16-s',
        12307 => 'HP Pavilion Gaming Laptop Body Replacement: Lid, Palmrest or Bottom Case',
        12309 => 'HP Pavilion x360 Laptop Touchscreen Display Replacement, Matched to Your Model',
        12311 => 'HP Pavilion Gaming 144Hz Laptop Display Replacement, Full HD, 15-dk and 15-ec',
        12313 => 'Lenovo Legion 5i Gaming Laptop Motherboard Replacement, Matched to Your Model',
        12315 => 'HP ZBook Laptop Screen Replacement, LCD Display Matched to Your Model',
        12317 => 'HP Envy x360 Laptop Motherboard Replacement, Matched to Your Model',
        12319 => 'Lenovo LOQ RTX 3050 Laptop Motherboard Replacement, 15IRH8, 15APH8, 15IAX9, 15IRX9',
        12321 => 'HP Laptop Motherboard, Intel Core i5 12th Gen, Matched to Your Model',
        12323 => 'HP 15s Laptop Body Replacement: Lid, Bezel, Palmrest or Bottom Base',
        12325 => 'Lenovo ThinkPad Laptop Screen Replacement, LCD Display Matched to Your Model',
        12327 => 'HP Chromebook x360 Laptop Display Replacement, Matched to Your Model',
        12329 => 'HP Spectre x360 Touchscreen Display Replacement, LCD or OLED, by Model',
        12331 => 'ASUS Laptop Internal Speaker Replacement, Matched to Your Model',
        12333 => 'Lenovo LOQ Gaming Laptop Battery Replacement, Matched to Your Model',
        12335 => 'ASUS OLED Laptop Screen Replacement for ZenBook, VivoBook and ProArt, by Model',
        12337 => 'HP Chromebook Laptop Motherboard Replacement, Matched to Your Model',
        12340 => 'ASUS Vivobook Pro 15 Laptop Motherboard Replacement, N3500 and K3500 Series',
        12342 => 'ASUS Laptop CPU and GPU Cooling Fan Replacement, Matched to Your Model',
        12344 => 'Lenovo LOQ 15IAX9 Laptop Motherboard, Core i5 12th Gen, RTX 2050',
        12346 => 'HP Victus 15 and 16 Laptop Keyboard Replacement, Matched to Your Model',
        12348 => 'ASUS ZenBook Laptop Screen Replacement, Display Matched to Your Model',
        12350 => 'Lenovo IdeaPad Flex 5 Laptop Screen Replacement, Touch or Non Touch, by Model',
        12352 => 'Lenovo LOQ 15 Laptop Battery Replacement for 15IRH8, 15APH8, 15IAX9, 15IRX9, 15AHP9',
        12355 => 'Lenovo LOQ Gaming Laptop Keyboard Replacement, Matched to Your Model',
        12357 => 'Lenovo IdeaPad Slim 3 Laptop Hinges, Left and Right, Matched to Your Model',
        12359 => 'Lenovo IdeaPad Slim 3 Laptop Screen Replacement, HD or Full HD, by Model',
        12361 => 'ASUS VivoBook 14 Laptop Motherboard Replacement, X1400 to X1405, M1402, M1405',
        12363 => 'ASUS TUF Gaming F15 CPU and GPU Cooling Fan Replacement, FX506 and FX507 Series',
        12365 => 'ASUS VivoBook Laptop Speaker Replacement, Left and Right, by Model',
        12367 => 'ASUS VivoBook Laptop Trackpad Replacement, Matched to Your Model',
        12369 => 'ASUS TUF Gaming F17 Laptop Top Cover Replacement, Matched to Your Model',
        12371 => 'ASUS TUF Gaming F17 Laptop Body Covers, FX706 and FX707 Series, by Model',
        12375 => 'Lenovo Legion Gaming Laptop Screen Replacement, Matched to Your Model',
        12379 => 'Lenovo IdeaPad 3 Laptop Screen Replacement, HD or Full HD, by Model',
        12381 => 'Lenovo Yoga Slim 7 Laptop Keyboard Replacement, Matched to Your Model',
        12383 => 'Lenovo Gaming Laptop Motherboard for Legion, LOQ and IdeaPad Gaming, by Model',
        12385 => 'ASUS TUF Gaming A15 Laptop Screen Replacement, 15.6 inch, Matched to Your Model',
        12387 => 'ASUS Laptop Display Replacement, LCD Screen Matched to Your Model',
        12391 => '512GB SATA SSD, 2.5 inch, for ASUS Laptops with a SATA Drive Bay',
        12393 => 'ASUS TUF Gaming A14 Laptop Keyboard Replacement, Matched to Your Model',
        12395 => 'ASUS Laptop Speaker Set Replacement for VivoBook, ZenBook, TUF and ROG, by Model',
        12397 => 'ASUS VivoBook Pro 15 Laptop Motherboard, Matched to Your Model Number',
        12399 => 'ASUS Laptop Internal Fan Replacement, Matched to Your Model Number',
        12401 => 'ASUS TUF Gaming F15 Laptop Fan Replacement, FX506 and FX507, by Model',
        12406 => 'ASUS VivoBook Laptop Bottom Base Cover Replacement, Matched to Your Model',
        12408 => 'ASUS VivoBook 15 Laptop Palmrest with Keyboard, Matched to Your Model',
        12410 => 'ASUS VivoBook 15 Laptop Lid, LCD Back Cover, Matched to Your Model',
        12412 => 'ASUS TUF Gaming F17 Laptop Lid, LCD Back Cover, Matched to Your Model',
        12414 => '8GB DDR4 Laptop RAM, SODIMM, for ASUS Laptops with a Memory Slot',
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
    /* New listings without a title here: no "Price" or "Cost" in a Google product title. */
    if ( 'parts' === $mode && (int) $id >= NSS_LT_FROM ) return trim( preg_replace( array( '/\s+(?:Price|Cost)\b/i', '/\s{2,}/' ), array( '', ' ' ), nss_lt_name( $title ) ), " \t|&-" );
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
        12152 => array( 'brand' => 'Microsoft' ),
        12154 => array( 'brand' => 'InnoLux', 'mpn' => 'N156HCA-EAB' ),
        12161 => array( 'brand' => 'Microsoft', 'mpn' => 'EP2-01942' ),
        12165 => array( 'brand' => 'Microsoft' ),
        12167 => array( 'brand' => 'Microsoft' ),
        12169 => array( 'brand' => 'Microsoft' ),
        9910 => array( 'brand' => 'HyperX' ),
        9919 => array( 'brand' => 'Zebronics' ),
    );
    /* Replacement parts made for these laptops: the laptop brand is not the maker. */
    $no_brand = array( 12149, 12156, 12158, 12163, 12173, 12176, 12178, 12180, 12182, 12184, 12186, 12188, 12190, 12192, 12194, 12196, 12198, 12200, 12202, 12204, 12206, 12208, 12210, 12212, 12214, 12216, 12229, 12239, 12243, 12245, 12247, 12249, 12251, 12253, 12255, 12257, 12259, 12261, 12263, 12265, 12267, 12269, 12271, 12273, 12275, 12277, 12279, 12281, 12283, 12285, 12287, 12289, 12291, 12293, 12295, 12297, 12299, 12301, 12305, 12307, 12309, 12311, 12313, 12315, 12317, 12319, 12321, 12323, 12325, 12327, 12329, 12331, 12333, 12335, 12337, 12340, 12342, 12344, 12346, 12348, 12350, 12352, 12355, 12357, 12359, 12361, 12363, 12365, 12367, 12369, 12371, 12375, 12379, 12381, 12383, 12385, 12387, 12391, 12393, 12395, 12397, 12399, 12401, 12406, 12408, 12410, 12412, 12414 );
    if ( in_array( (int) $id, $no_brand, true ) ) return array( 'brand' => '' );
    return $map[ (int) $id ] ?? array();
}

/* Listings kept out of Google Shopping, but sold on the website: the picture is
 * an illustration instead of a photo of the part, or one listing covers several
 * different parts. Delete an ID once a real photo of that part is uploaded. */
function nss_pd_shopping_hold() {
    return array( 12149, 12173, 12176, 12180, 12182, 12188, 12190, 12194, 12196, 12198, 12200, 12202, 12204, 12206, 12208, 12210, 12212, 12214, 12216, 12229,
        /* 25 Dec: another seller's mark on the photo, or one price for a whole range of laptops. */
        12249, 12251, 12253, 12261, 12265, 12269, 12279, 12285, 12287, 12295, 12307, 12315, 12321, 12323, 12325, 12331, 12333, 12335, 12337, 12342, 12348,
        /* The photo shows the lid or the lid and base, the text sells the palmrest. */
        12369, 12371,
        /* 28 Dec: one price for a whole range (12375, 12383, 12387, 12395), text or another maker's mark on the photo
         * (12385, 12399), maker of the drive not known (12391), same part as 12340 or 12363 at another price (12397, 12401). */
        12375, 12383, 12385, 12387, 12391, 12395, 12397, 12399, 12401,
        12412, 12414 ); /* 30 Dec: same lid as 12369 at another price; maker of the memory not known */
}

/* Retail goods that do have a barcode we don't hold yet: don't tell Google
 * that no identifier exists. */
function nss_pd_has_unknown_barcode( $id ) {
    return in_array( (int) $id, array( 8473, 9910, 9919, 9980, 9988, 10023, 10147, 12152, 12161, 12165, 12167, 12169 ), true );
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
        12149 => '<p>Replacement keyboard for the Dell Latitude 14 3420 laptop, part number 04PX9K. Use it to replace a keyboard with dead, sticking or worn keys, or one damaged by a liquid spill.</p><ul><li>US English layout with backlight</li><li>Colour: grey</li></ul><p>Similar Dell models such as the Latitude 3320, 3330, 3430 and 3440 use keyboards that look alike. Send us your model number or a photo of the old keyboard and we will confirm the match.</p>',
        12152 => '<p>Black 13 inch keyboard with touchpad for the Microsoft Surface Pro 8, Surface Pro 9, Surface Pro 11 and Surface Pro 10 for Business. It attaches magnetically and has a storage slot for the Slim Pen.</p><ul><li>Built-in touchpad</li><li>Slim Pen storage slot</li><li>Magnetic attachment</li></ul><p>The pen is not listed as included. It does not fit the 12.3 inch Surface Pro 3 to Pro 7+, which use a different keyboard.</p>',
        12154 => '<p>InnoLux N156HCA-EAB 15.6 inch laptop screen with a Full HD 1920 x 1080 IPS panel and a 30 pin connector. It can replace a cracked, flickering or dim screen in laptops that use this panel type.</p><ul><li>Slim panel</li><li>Resolution: 1920 x 1080</li><li>Connector: 30 pin</li></ul><p>Many laptops use a 15.6 inch 30 pin panel, but the mounting brackets and connector position differ. Send us the number printed on the back of your present screen and we will confirm the match.</p>',
        12156 => '<p>Backlit keyboard with touchpad for the Microsoft Surface Pro 3, Pro 4, Pro 5, Pro 6, Pro 7 and Pro 7+. It attaches magnetically and has a grey Alcantara-style finish.</p><ul><li>Backlit keys, QWERTY layout</li><li>Built-in touchpad</li><li>Magnetic attachment</li></ul><p>It does not fit the 13 inch Surface Pro 8, 9, 10 or 11, which use a different keyboard.</p>',
        12158 => '<p>Replacement keyboard for the Microsoft Surface Laptop 3 and Surface Laptop 4, 13.5 inch and 15 inch. Use it to replace keys that stick, stop working or were damaged by a spill.</p><ul><li>Fits models 1867, 1868, 1872, 1873, 1950, 1951 and 1953</li><li>US English layout</li><li>Not backlit</li></ul><p>The keyboard is fitted inside the top case, so we recommend having a technician install it.</p>',
        12161 => '<p>Platinum Alcantara keyboard with Slim Pen storage for the Microsoft Surface Pro 8, Surface Pro 9, Surface Pro 10 and Surface Pro 11. Model number 1964, product code EP2-01942.</p><ul><li>Precision glass touchpad</li><li>Slim Pen storage slot</li><li>English layout</li></ul><p>The pen is not listed as included. Send us your Surface model before ordering and we will confirm the fit.</p>',
        12163 => '<p>Replacement keyboard for the 13.5 inch Microsoft Surface Laptop 1 and Surface Laptop 2, models 1769 and 1782. Use it to replace a faulty or damaged keyboard.</p><ul><li>US English layout, grey</li><li>Keyboard only, touchpad not included</li></ul><p>Ask us about the backlight before ordering. The keyboard is fitted inside the top case, so we recommend having a technician install it.</p>',
        12165 => '<p>65W power adapter with the magnetic Surface connector, for Surface Laptop, Surface Pro and Surface Go devices that charge through the magnetic port.</p><ul><li>Output: 65W</li><li>Colour: black</li></ul><p>Check the wattage printed on your present charger, or send us your Surface model and we will confirm the right one.</p>',
        12167 => '<p>44W power adapter with the magnetic Surface connector, for Surface Pro and Surface Laptop models that use a 44W charger.</p><ul><li>Output: 15 V, 2.58 A</li><li>Colour: black</li></ul><p>Check the wattage printed on your present charger, or send us your Surface model and we will confirm the right one.</p>',
        12169 => '<p>102W Surface power supply, model 1798, with the magnetic Surface Connect plug and an extra USB-A charging port. It suits the Surface Book and Surface Book 2, and also charges Surface Laptop 1 to 3, Surface Pro 3 to 7 and Surface Pro X.</p><ul><li>Main output: 15 V, 6.33 A</li><li>USB-A charging port</li><li>Input: 100 to 240 V</li></ul><p>Send us your Surface model before ordering and we will confirm the right charger.</p>',
        12173 => '<p>Replacement batteries for the Microsoft Surface Book, Surface Book 2 and Surface Book 3, and for the Surface Laptop 2, 3 and 4. Each model uses its own battery, so we match the battery to your device before dispatch.</p><ul><li>Send the model number printed on your Surface</li><li>We confirm the battery part number and the price with you first</li></ul><p>A Surface Book has separate batteries in the tablet and in the keyboard base. Tell us which one you need. Stop using a device with a swollen battery and have it checked.</p>',
        12176 => '<p>Replacement body panels for the HP Omen 16 gaming laptop: top lid, screen bezel, palmrest and bottom base. Use them to replace a cracked, broken or bent part, or a lid damaged around the hinges.</p><ul><li>A cover: lid behind the screen</li><li>B cover: bezel around the screen</li><li>C cover: palmrest and keyboard frame</li><li>D cover: bottom base</li></ul><p>Tell us which panel you need and send the model number from the sticker under the laptop. We confirm the part and the price before dispatch.</p>',
        12178 => '<p>Compatible replacement battery G3HTA038H for the Microsoft Surface Pro 5 and Surface Pro 6, models 1796, 1807 and 1809. Use it when the battery drains quickly, does not hold a charge or the device switches off without warning.</p><ul><li>Capacity: 5400 mAh, 41.3 Wh</li><li>Voltage: 7.57 V</li><li>4 cells, lithium-ion</li></ul><p>The screen has to be lifted to reach the battery, so we recommend having a technician fit it. Stop using a device with a swollen battery.</p>',
        12180 => '<p>Replacement touchpad for HP Envy laptops. Use it when the cursor does not move, clicks do not register, or the touchpad surface is damaged.</p><ul><li>Supplied for your exact HP Envy model</li></ul><p>HP Envy models use different touchpads. Send the model number from the sticker under the laptop and we will confirm the right one before you order.</p>',
        12182 => '<p>Replacement 13.3 inch IPS screen for the HP Pavilion Aero 13. Use it to replace a screen that is cracked, flickering, very dim or shows lines.</p><ul><li>WUXGA 1920 x 1200 or WQXGA 2560 x 1600, to match your laptop</li><li>Panel: IPS</li></ul><p>Tell us your laptop model number, or the number on the back of the old screen, and we will send the version with the right resolution and connector.</p>',
        12184 => '<p>Compatible replacement battery G3HTA052H (DYNT02) for the 13.5 inch Microsoft Surface Laptop 3, models 1867 and 1868. Use it when the battery drains quickly, does not charge or the laptop runs only on the charger.</p><ul><li>Capacity: 6041 mAh</li><li>Voltage: 7.58 V</li><li>Also replaces G3HTA053H, G3HTA057H and G3HTA058H</li></ul><p>This battery is for the 13.5 inch model, not the 15 inch. Stop using a laptop with a swollen battery.</p>',
        12186 => '<p>Compatible replacement battery G3HTA027H for the 12.3 inch Microsoft Surface Pro 4, model 1724. Use it to replace a battery that is weak, damaged or no longer charges.</p><ul><li>2 cells, lithium-ion</li></ul><p>The screen has to be lifted to reach the battery, so we recommend having a technician fit it. Stop using a device with a swollen battery.</p>',
        12188 => '<p>Replacement 15.6 inch Full HD 144 Hz screen for HP Pavilion Gaming laptops, including the 15-ec1544AX, 15-ec2004AX, 15-ec2008AX and 15-ec2048AX. Use it to replace a screen that is cracked, flickering or shows lines.</p><ul><li>Resolution: 1920 x 1080</li><li>Refresh rate: 144 Hz</li></ul><p>Some Pavilion Gaming models have a 60 Hz screen with a different connector. Send us your model number or the number on the back of the old screen and we will confirm the match.</p>',
        12190 => '<p>Replacement touchpad with flex cable for HP Victus 15 and Victus 16 gaming laptops, including the 15-fa and 15-fb series. Use it when the cursor jumps, clicks do not register or the surface is damaged.</p><ul><li>Touchpad and flex cable</li><li>Left and right click, scrolling and gestures</li></ul><p>Send the model number from the sticker under the laptop before ordering and we will confirm the right version.</p>',
        12192 => '<p>Replacement battery G3HTA036H (DYNK01) for the 13.5 inch Microsoft Surface Laptop 1 and Surface Laptop 2, models 1769 and 1782. Use it when the battery drains quickly, does not charge or the laptop runs only on the charger.</p><ul><li>Capacity: 5970 mAh</li></ul><p>Send us the model number printed on your Surface before ordering and we will confirm the match. Stop using a laptop with a swollen battery.</p>',
        12194 => '<p>Left and right screen hinges for ASUS Vivobook 16X laptops: M1603, X1603, X1605 and K3605 series. Use them when the lid is loose, stiff or cracks as you open it.</p><ul><li>Set of two: left and right</li><li>Material: metal</li></ul><p>Stiff hinges often crack the lid around the screw mounts. Send us a photo of the damage and your model number, and we will tell you if the lid needs replacing too.</p>',
        12196 => '<p>Replacement body panels for the ASUS Vivobook Pro 15, including the K3500, X3500 and M6500 series: top cover, screen bezel, palmrest and bottom base.</p><ul><li>A cover: lid behind the screen</li><li>B cover: bezel around the screen</li><li>C cover: palmrest and keyboard frame</li><li>D cover: bottom base</li></ul><p>Tell us which panel you need and send your laptop model number. We confirm the part and the price before dispatch.</p>',
        12198 => '<p>Left and right screen hinges for ASUS laptops, including Vivobook, Vivobook Pro, ZenBook, TUF Gaming and ROG models. Use them when the lid is loose, stiff or does not stay at an angle.</p><ul><li>Set of two: left and right</li><li>Material: metal</li></ul><p>Each ASUS model uses its own hinges. Send the model number from the sticker under the laptop and we will match the set before you order.</p>',
        12200 => '<p>Replacement 14 inch OLED screen for the ASUS ZenBook 14 OLED UX3402. Use it to replace a screen that is cracked, flickering, shows lines or has dark patches.</p><ul><li>Size: 14 inch</li><li>Panel: OLED</li></ul><p>Have a UX3404 or another ZenBook OLED? Send us the full model number first, because its screen size, resolution and touch version can differ.</p>',
        12202 => '<p>Replacement laptop screens for HP Pavilion, Victus, Envy, EliteBook, ProBook and Omen models. HD, Full HD and 144 Hz panels are available, and we match the panel to your laptop.</p><ul><li>Sizes and resolutions to match your model</li><li>60 Hz and 144 Hz panels, by model</li></ul><p>HP laptops use different screen sizes, connectors and mounts. Send your model number or the number on the back of the old screen, and we confirm the panel and the price first.</p>',
        12204 => '<p>Replacement body panels for HP Victus gaming laptops: lid, screen bezel, palmrest and bottom base. Use them to replace a cracked or broken part, or a lid damaged around the hinges.</p><ul><li>A cover: lid behind the screen</li><li>B cover: bezel around the screen</li><li>C cover: palmrest and keyboard frame</li><li>D cover: bottom base</li></ul><p>Tell us which panel you need and send the model number from the sticker under the laptop. We confirm the part and the price before dispatch.</p>',
        12206 => '<p>Replacement battery for HP Victus gaming laptops. Use it when the battery drains fast, is not detected or the laptop works only with the charger connected.</p><ul><li>Matched to your HP Victus model</li></ul><p>HP Victus laptops use more than one battery type. Send your laptop model number or a photo of the old battery label and we will confirm the match before you order.</p>',
        12208 => '<p>Left and right screen hinges for HP Victus gaming laptops. Use them when the lid is stiff, loose or does not close properly.</p><ul><li>Set of two: left and right</li></ul><p>Victus 15 and Victus 16 use different hinges. Send your model number and a photo of any damage around the hinge, and we will tell you if the lid needs replacing too.</p>',
        12210 => '<p>Replacement LCD and LED screens for HP laptops, from HD and Full HD panels to IPS, touch and 144 Hz versions. We match the panel to your laptop before dispatch.</p><ul><li>HD, Full HD, IPS, touch and 144 Hz panels, by model</li></ul><p>The price depends on the panel your laptop needs. Send your model number or the number on the back of the old screen, and we confirm both first.</p>',
        12212 => '<p>Replacement 16.1 inch screen for the HP Omen 16 gaming laptop. Use it to replace a screen that is cracked, black, flickering or shows lines.</p><ul><li>Full HD 1920 x 1080 or QHD 2560 x 1440, to match your laptop</li><li>144, 165 or 240 Hz, by model</li></ul><p>Send your model number or the number on the back of the old screen. We confirm the panel and the price with you first.</p>',
        12214 => '<p>Replacement 15.6 inch screen for HP 15s laptops, including the 15s-fq, 15s-eq and 15s-du series. Use it to replace a screen that is cracked, black, flickering or shows lines.</p><ul><li>HD 1366 x 768 or Full HD 1920 x 1080, to match your laptop</li><li>30 pin or 40 pin connector, by model</li></ul><p>Send your model number or the number on the back of the old screen and we will confirm the resolution, connector and price first.</p>',
        12216 => '<p>Replacement touchpad for HP Envy x360 convertible laptops. Use it when the cursor jumps, clicks do not register or gestures stop working.</p><ul><li>Supplied for your exact Envy x360 model</li></ul><p>Envy x360 models use different touchpads. Send the model number from the sticker under the laptop and we will confirm the right one before you order.</p>',
        12229 => '<p>Replacement 14 inch LCD screen for ASUS ZenBook 14 laptops. Use it to replace a screen that is cracked, flickering, black or shows lines.</p><ul><li>Size: 14 inch</li><li>Panel: LCD</li></ul><p>ZenBook 14 models use different resolutions and connectors, and OLED models need an OLED screen. Send us your model number or a photo of the label on the back of the old screen, and we will confirm the match before you order.</p>',
        12241 => '<p>JOGEEK P4X4 512GB NVMe SSD in the M.2 2280 size, with a PCIe Gen4 interface. Use it to replace a slow or failed drive, or to add faster storage to a laptop or desktop.</p><ul><li>Storage: 512GB</li><li>Interface: NVMe, PCIe Gen4</li><li>Form factor: M.2 2280</li></ul><p>Your laptop needs a free M.2 2280 slot that supports NVMe drives. In an older PCIe Gen3 slot it runs at Gen3 speed. Send us your laptop model number and we will check the slot before you order.</p>',
        12243 => '<p>Left and right screen hinges for the ASUS VivoBook 15, models X512U, X512D and F512D. Use them when the lid is loose, stiff or cracks as you open it.</p><ul><li>Set of two: left and right</li></ul><p>Stiff hinges often crack the lid around the screw mounts. Send us a photo of the damage and your model number, and we will tell you if the lid needs replacing too.</p>',
        12273 => '<p>Replacement internal speakers for HP Pavilion laptops. Use them when the sound is distorted, crackling or low, or when one side has stopped working.</p><ul><li>Left and right speaker</li><li>Matched to your laptop model</li></ul><p>Pavilion speakers differ in shape, cable length and connector. Send us your model number or a photo of the old speakers, and we will confirm the match before you order.</p>',
        12277 => '<p>Replacement touchpad for HP Omen gaming laptops. Use it when the cursor jumps, clicks do not register or gestures stop working.</p><ul><li>Part: touchpad (trackpad)</li><li>Matched to your laptop model</li></ul><p>Omen touchpads differ by model in size, colour and connector. Send us your model number or a photo of the old part, and we will confirm the match before you order.</p>',
        12352 => '<p>Replacement battery for Lenovo LOQ 15 inch gaming laptops. Use it when the battery drains fast, is not detected or the laptop works only with the charger connected.</p><ul><li>For LOQ 15IRH8, 15APH8, 15IAX9, 15IRX9 and 15AHP9</li><li>Matched to your battery part number</li></ul><p>LOQ laptops use more than one battery, with different voltage and capacity. Send us your model number or a photo of the old battery label and we will confirm the match before you order. Stop using a laptop with a swollen battery.</p>',
        12355 => '<p>Replacement keyboard for Lenovo LOQ gaming laptops. Use it when keys stop working, stick or repeat, or after a liquid spill.</p><ul><li>Full size layout with number pad</li><li>Matched to your LOQ model</li></ul><p>LOQ keyboards differ by model in backlight, layout and cable position. Send us your model number or a photo of the old keyboard, and we will confirm the match before you order.</p>',
        12357 => '<p>Left and right screen hinges for Lenovo IdeaPad Slim 3 laptops. Use them when the lid is stiff, loose, makes a cracking sound or does not stay at an angle.</p><ul><li>Set of two: left and right</li><li>For 14, 15 and 16 inch Slim 3 models, by model number</li></ul><p>Hinges differ between Slim 3 models, and a stiff hinge often breaks the screw mounts in the lid. Send us your model number and a photo of the damage, and we will tell you if the lid or base needs replacing too.</p>',
        12363 => '<p>Replacement CPU and GPU cooling fans for the ASUS TUF Gaming F15. Use them when a fan rattles, grinds or stops, or when the laptop overheats and slows down in games.</p><ul><li>For FX506LH, FX506LU, FX506HC, FX506HE, FX506HM and FX507 models</li><li>CPU fan and GPU fan are different parts</li></ul><p>Fans can differ even within one series. Send us your model number or the part number on the old fan, tell us which side has failed, and we will confirm the match before you order.</p>',
        12365 => '<p>Replacement internal speakers for ASUS VivoBook laptops. Use them when the sound crackles, buzzes or stays low, or when one side has stopped working.</p><ul><li>Left and right speaker</li><li>Matched to your VivoBook model</li></ul><p>No sound at all can also come from the audio driver or a loose cable, so check those first. Send us your model number or a photo of the old speakers and we will confirm the match before you order.</p>',
        12367 => '<p>Replacement trackpad for ASUS VivoBook laptops. Use it when the cursor jumps or does not move, clicks do not register, or the surface is cracked or damaged by liquid.</p><ul><li>Part: touchpad (trackpad)</li><li>Matched to your VivoBook model</li></ul><p>VivoBook touchpads differ in size, colour and connector. A driver setting or loose cable can cause the same fault, so check those first. Send us your model number or a photo of the old part and we will confirm the match before you order.</p>',
        12369 => '<p>Replacement top panel for the ASUS TUF Gaming F17 laptop. Use it to replace a panel that is cracked, bent or broken around the screw mounts and hinges.</p><ul><li>Single body panel</li><li>Matched to your TUF F17 model</li></ul><p>People use "top panel" for both the lid behind the screen and the palmrest around the keyboard. Tell us which one you need and send your model number, and we will confirm the part and the price before dispatch.</p>',
        12371 => '<p>Replacement body covers for the ASUS TUF Gaming F17, FX706 and FX707 series. Use them when the lid, palmrest or base is cracked, or the casing is coming apart at the hinges.</p><ul><li>A cover: lid behind the screen</li><li>C cover: palmrest and keyboard frame</li><li>D cover: bottom base</li></ul><p>FX706 and FX707 laptops use different covers. Tell us which panels you need and send your model number, and we will confirm the parts and the price before dispatch.</p>',
        12373 => '<p>Hinge repair for Lenovo IdeaPad laptops. Bring it in when the lid is stiff, wobbles, cracks as you open it, or the body is opening near the hinge.</p><h3>What we check and repair</h3><ul><li>Left and right hinges</li><li>Broken hinge mounts and screw points</li><li>Cracked back cover or bezel around the hinge</li><li>Display cable, if the hinge has pulled on it</li></ul><h3>What decides the price</h3><p>The price shown is where the repair starts. It goes up if the lid or base needs replacing too. A technician checks the laptop first and confirms the price with you. Until then, do not force the lid: a stiff hinge can crack the screen.</p>',
        12377 => '<p>Hinge repair for the Lenovo IdeaPad Flex 5, the 2-in-1 whose screen folds all the way round. Book it when the screen is hard to turn, feels loose or does not hold its position.</p><h3>What we check and repair</h3><ul><li>The two 360 degree hinges</li><li>Hinge mounts in the lid and base</li><li>Touchscreen and display cable</li><li>Tablet and tent position after the repair</li></ul><h3>What decides the price</h3><p>The price shown is where the repair starts. It depends on whether only the hinge has failed or the lid is cracked as well. A technician confirms the price before any work starts. Keep the screen in one position until it is checked.</p>',
        12389 => '<p>Power button repair for the ASUS TUF Gaming F15. Book it when the button is stuck or loose, or when the laptop starts only after several presses.</p><h3>What we check and repair</h3><ul><li>The button and the switch under it</li><li>The cable or keyboard connection it uses</li><li>The power circuit on the motherboard</li></ul><h3>What decides the price</h3><p>The price shown is where the repair starts. On some models the button is part of the keyboard or top cover, which costs more to replace. A laptop that does not start can also have a faulty charger, battery or motherboard, so a technician finds the cause and confirms the price first.</p>',
        12403 => '<p>Hinge and hinge mount repair for ASUS laptops: VivoBook, ZenBook, TUF Gaming, ROG and ExpertBook. Book it when the hinge has come off its mount, the lid is separating or you hear cracking as you open it.</p><h3>What we check and repair</h3><ul><li>Loose or stiff hinges</li><li>Broken hinge mounts and brackets</li><li>Back cover and bezel damage near the hinge</li><li>Screen alignment after the repair</li></ul><h3>What decides the price</h3><p>The price shown is where the repair starts. It depends on your model, on one or both hinges, and on whether the lid needs replacing. A technician confirms the price before any work starts.</p>',
        12375 => '<p>Replacement screen for Lenovo Legion gaming laptops. Use it when the display is cracked, flickers, shows lines or has black patches.</p><ul><li>Matched to your Legion model</li><li>Full HD and higher resolution panels, by model</li></ul><p>Legion laptops differ in screen size, resolution, refresh rate and connector, and the price depends on the panel. Send us your model number or a photo of the label on the back of the old screen, and we confirm both before you order.</p>',
        12379 => '<p>Replacement screen for Lenovo IdeaPad 3 laptops. Use it when the display is cracked, flickers, shows lines or stays dark while the laptop runs.</p><ul><li>HD or Full HD, to match your laptop</li><li>Matched by model number</li></ul><p>IdeaPad 3 laptops come in more than one size, and touch models need a touch screen. Send us your model number or the number on the back of the old screen, and we will confirm the size, resolution and connector before you order.</p>',
        12381 => '<p>Replacement keyboard for the Lenovo Yoga Slim 7. Use it when keys stop working, stick or repeat, or after a liquid spill.</p><ul><li>Compact layout without a number pad</li><li>Backlit or not backlit, by model</li></ul><p>On slim laptops the keyboard is fixed inside the top case, so we recommend having a technician fit it. Send us your model number or a photo of the old keyboard, and we will confirm the layout, colour and cable before you order.</p>',
        12383 => '<p>Replacement motherboard for Lenovo gaming laptops in the Legion, LOQ and IdeaPad Gaming series. Consider it when the laptop does not start or shows no display, and a technician has confirmed that the board cannot be repaired.</p><ul><li>Matched to your model, processor and graphics card</li></ul><p>The price depends on the processor and graphics chip on the board. Send us your model number and the part number printed on the old board, and we confirm the match and the price before you order. A chip-level repair often costs less than a new board, so ask us to check that first.</p>',
        12385 => '<p>Replacement 15.6 inch screen for the ASUS TUF Gaming A15. Use it when the display is cracked, flickers, shows lines or stays black.</p><ul><li>Size: 15.6 inch</li><li>Refresh rate to match your laptop</li></ul><p>TUF A15 models use panels with different refresh rates and connectors: a 60 Hz and a 144 Hz screen are not always interchangeable. Send us your model number or the number on the back of the old screen, and we will confirm the match before you order.</p>',
        12387 => '<p>Replacement displays for ASUS laptops, including VivoBook, ZenBook, TUF Gaming, ROG, ExpertBook and ProArt models. Use one when the screen is cracked, flickers, shows lines or has dead pixels.</p><ul><li>Matched to your ASUS model</li></ul><p>The price shown is not for every ASUS laptop. It depends on the size, resolution, refresh rate and touch version. Send us your model number or the number on the back of the old screen, and we confirm the panel and the price before you order.</p>',
        12391 => '<p>512GB SATA SSD in the 2.5 inch size, for ASUS and other laptops with a 2.5 inch SATA drive bay. Use it to replace a slow or failing hard disk, so that Windows and your programs open faster.</p><ul><li>Storage: 512GB</li><li>Interface: SATA</li><li>Size: 2.5 inch</li></ul><p>Many newer ASUS laptops take only an M.2 drive and have no 2.5 inch bay. Send us your model number and we will check before you order. Ask us too about fitting the drive and moving your data.</p>',
        12393 => '<p>Replacement keyboard for the ASUS TUF Gaming A14. Use it when keys stop working, stick or repeat, or after a liquid spill.</p><ul><li>14 inch layout without a number pad</li><li>Backlit or not backlit, by model</li></ul><p>On some models the keyboard comes fixed to the palmrest. Send us your model number or a photo of the old keyboard, and we will confirm the layout, cable and part before you order.</p>',
        12395 => '<p>Replacement speaker set for ASUS laptops, including VivoBook, ZenBook, TUF Gaming, ROG and ExpertBook models. Use it when the sound buzzes, crackles or comes from one side only.</p><ul><li>Left and right speaker</li><li>Matched to your ASUS model</li></ul><p>Each ASUS model uses its own speaker shape and cable. Send us your model number or a photo of the old speakers, and we confirm the part and the price before you order.</p>',
        12397 => '<p>Replacement motherboard for the ASUS VivoBook Pro 15. Consider it when the laptop does not start, shows no display or does not charge, and a technician has confirmed that the board has failed.</p><ul><li>Matched to your model, processor and graphics card</li></ul><p>VivoBook Pro 15 is a name used on several generations of laptop, and their boards are not interchangeable. Send us the full model number and the part number on the old board, and we confirm the match and the price before you order.</p>',
        12399 => '<p>Replacement cooling fan for ASUS laptops, including VivoBook, ZenBook, TUF Gaming, ROG and ExpertBook models. Use it when the fan rattles, grinds or stops, or the laptop overheats and switches off.</p><ul><li>Matched to your ASUS model</li></ul><p>Fans differ in shape, voltage and connector. Send us your model number or the part number on the old fan, and we confirm the part and the price before you order. If the fan only sounds loud, it may just need cleaning.</p>',
        12401 => '<p>Replacement cooling fan for the ASUS TUF Gaming F15, FX506 and FX507 series. Use it when a fan is noisy or stops, or the laptop gets too hot and switches off during games.</p><ul><li>CPU side or GPU side fan</li><li>Matched to your FX506 or FX507 model</li></ul><p>The photo shows both fans. Tell us which side you need, or if you need the pair, and send your model number or the part number on the old fan. We confirm the part and the price before you order.</p>',
        12406 => '<p>Replacement bottom base cover for ASUS VivoBook laptops. Use it when the panel under the laptop is cracked, bent or missing its screw mounts.</p><ul><li>Part: bottom base, also called the back panel or D cover</li><li>Matched to your VivoBook model</li></ul><p>VivoBook covers differ in screw positions, vents and port cut-outs. Send us the model number and a photo of the underside, and we will confirm the match before you order. If you need the lid behind the screen instead, tell us and we will check that part.</p>',
        12408 => '<p>Replacement palmrest with keyboard for the ASUS VivoBook 15. Use it when the palmrest is cracked, the keyboard mounts are broken, or both were damaged by a spill.</p><ul><li>Palmrest and keyboard in one piece, also called the C cover</li><li>Full size layout with number pad</li><li>Touchpad not shown in the photo: ask us if you need one</li></ul><p>VivoBook 15 models differ in colour, backlight and cut-outs. Send us your model number and a photo of the old part, and we will confirm the match before you order.</p>',
        12410 => '<p>Replacement lid for the ASUS VivoBook 15: the cover behind the screen. Use it when the lid is cracked, dented or broken where the hinges are fixed.</p><ul><li>Part: LCD back cover, also called the top panel or A cover</li><li>Matched to your VivoBook 15 model and colour</li></ul><p>If the lid broke near a hinge, check the hinges too, because a stiff one will crack the new lid. Send us your model number and a photo of the damage, and we will confirm the part before you order.</p>',
        12412 => '<p>Replacement lid for the ASUS TUF Gaming F17: the cover behind the screen. Use it when the lid is cracked or bent, or the screw mounts at the hinges have broken.</p><ul><li>Part: LCD back cover, also called the top panel or A cover</li><li>Matched to your TUF F17 model</li></ul><p>FX706 and FX707 laptops use different lids. Send us your model number and a photo of the old lid, and we confirm the part and the price before you order.</p>',
        12414 => '<p>8GB DDR4 memory module in the laptop size (SODIMM), for ASUS and other laptops with a DDR4 slot. Add it when the laptop slows down with many browser tabs or programs open.</p><ul><li>Memory: 8GB</li><li>Type: DDR4</li><li>Size: SODIMM, for laptops</li></ul><p>Some ASUS laptops have memory fixed to the board and no free slot, and newer ones use DDR5, which does not fit a DDR4 slot. Send us your model number and we will check the type, speed and maximum memory before you order.</p>',
        12303 => '<p>Repair for HP laptops that do not turn on, do not charge or switch off suddenly because of a fault in the power circuit. We test the motherboard, find the failed power IC and replace it.</p><ul><li>Diagnosis of the charging and power circuit</li><li>Power IC replacement on the motherboard</li><li>Testing after the repair</li></ul><p>A dead laptop can also have a faulty charger, charging port or battery, so a technician checks those first and confirms the price before any work starts.</p>',
        12171 => '<p>Repair for the MSI Claw A1M handheld gaming console. We repair consoles that do not charge, do not turn on or have a damaged charging port, at component level where possible.</p><h3>What we repair</h3><ul><li>Not charging, or charging only at an angle</li><li>Charging port and charging IC</li><li>No power, or a short circuit after a spill</li><li>Overheating</li></ul><h3>What decides the price</h3><p>The price shown is where the repair starts. It depends on the fault and on the parts the board needs. A technician checks the console first and confirms the price with you before any work starts.</p>',
    );
}

/* No product claims to be "genuine" or "original" until the supplier can prove
 * it, so this runs on every product. */
function nss_pd_no_genuine( $id, $text ) {
    if ( ! is_string( $text ) || ! preg_match( '/genuine|original/i', $text ) ) return $text;
    $out = str_replace( array( ' (4.5mm Pin, Original)', 'SR03XL Original OEM', 'Display Screen**', 'Original 2.6 GHz logic board', 'ES1-131 Original Motherboard', 'Original Apple MacBook' ), array( ' (4.5mm Pin)', 'SR03XL', 'Display Screen.', 'Replacement 2.6 GHz logic board', 'ES1-131 Motherboard', 'Apple MacBook' ), $text );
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
    if ( (int) $id >= NSS_LT_FROM ) return nss_lt_clean( $text );
    /* "Original" is only for parts the supplier can prove are original. */
    $original = array(
        8502 => array( 'original Acer Aspire' => 'Acer Aspire' ),
        9583 => array( ', designed for the 15-inch model featuring' => ', featuring' ),
        9617 => array( 'this original ' => 'this ' ),
        9932 => array( ' Original OEM' => '' ),
        9938 => array( 'original Lenovo 45W' => 'Lenovo 45W' ),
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
    /* The readable name, not the Google title with "Price in India | NSS". */
    $entity['name'] = nss_pd_feed_title( $id, $product->get_name() );
    $text = nss_plain_text( $product->get_description() );
    if ( '' !== $text ) $entity['description'] = mb_strlen( $text ) > 1000 ? preg_replace( '/\s+\S*$/u', '', mb_substr( $text, 0, 1000 ) ) : $text;
    if ( ! empty( $entity['offers'] ) && is_array( $entity['offers'] ) ) {
        if ( isset( $entity['offers']['@type'] ) ) {
            $entity['offers'] = nss_pd_offer_schema( $entity['offers'], $condition );
        } else {
            foreach ( $entity['offers'] as $i => $offer ) {
                if ( is_array( $offer ) ) $entity['offers'][ $i ] = nss_pd_offer_schema( $offer, $condition );
            }
        }
    }
    $ids = nss_pd_identifiers( $id );
    if ( ! empty( $ids['mpn'] ) ) $entity['mpn'] = $ids['mpn'];
    $specs = function_exists( 'nss_ps_get' ) ? nss_ps_get( $id ) : array();
    $brand = $ids['brand'] ?? ( $specs['Brand'] ?? '' );
    if ( '' !== $brand ) $entity['brand'] = array( '@type' => 'Brand', 'name' => $brand );
    elseif ( isset( $ids['brand'] ) ) unset( $entity['brand'] );
    foreach ( array( 'Model', 'Model number', 'Battery model' ) as $k ) {
        if ( empty( $entity['model'] ) && ! empty( $specs[ $k ] ) ) $entity['model'] = $specs[ $k ];
    }
    if ( function_exists( 'nss_ps_schema' ) ) $entity = nss_ps_schema( $entity, $id );
    if ( isset( $entity['description'] ) ) $entity['description'] = nss_pd_no_genuine( $id, $entity['description'] );
    return $entity;
}

/* Condition, seller, delivery and returns, as the policy pages state them. */
function nss_pd_offer_schema( $offer, $condition ) {
    $offer['itemCondition'] = $condition;
    $offer['seller'] = array( '@type' => 'Organization', '@id' => home_url( '/#organization' ), 'name' => 'NSS Laptop Parts', 'url' => home_url( '/' ) );
    $offer['shippingDetails'] = array(
        '@type'               => 'OfferShippingDetails',
        'shippingRate'        => array( '@type' => 'MonetaryAmount', 'value' => 0, 'currency' => 'INR' ),
        'shippingDestination' => array( '@type' => 'DefinedRegion', 'addressCountry' => 'IN' ),
    );
    $offer['hasMerchantReturnPolicy'] = array(
        '@type'                => 'MerchantReturnPolicy',
        'applicableCountry'    => 'IN',
        'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
        'merchantReturnDays'   => 7,
        'returnMethod'         => 'https://schema.org/ReturnByMail',
        'merchantReturnLink'   => home_url( '/return-refund-policy/' ),
    );
    return $offer;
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
        /* December 2026 parts: posters with a logo, badges and a phone number,
         * some saying "Original" or "Genuine". */
        'laptop-keyboard-for-dell-latitude-14-3420-1.jpg' => 12149,
        'microsoft-surface-pro-13-inch-keyboard-with-touchpad-slim-pen-storage-compatible.jpg' => 12152,
        'premium-quality-innolux-15-6-inch-30-pin-connector-laptop-lcd-full-hd-ips-displa.jpg' => 12154,
        'microsoft-surface-pro-3-4-5-6-7-7-magnetic-backlit-keyboard-with-touchpad-grey-a.jpg' => 12156,
        'microsoft-surface-laptop-3-4-keyboard-13-5-15-us-layout-without-backlit-compatib-1.jpg' => 12158,
        'microsoft-surface-pro-13-inch-keyboard-with-pen-storage-platinum-alcantara-compa.jpg' => 12161,
        'microsoft-surface-laptop-1-2-keyboard-replacement-13-5-inch-model-1769-1782-grey.jpg' => 12163,
        'microsoft-surface-65w-power-supply-charger-adapter-with-magnetic-connector-for-s.jpg' => 12165,
        'microsoft-surface-44w-power-supply-charger-magnetic-connector.jpg' => 12167,
        'microsoft-surface-102w-power-supply-charger-model-1798.jpg' => 12169,
        'msi-claw-a1m-gaming-console-motherboard-repair-charging-issue-repair-service.jpg' => 12171,
        'microsoft-surface-book-battery-surface-book-1-book-2-book-3-surface-laptop-2-3-4.jpg' => 12173,
        'hp-omen-16-laptop-body-replacement-top-lid-bottom-base-palmrest-body-cover.jpg' => 12176,
        'microsoft-surface-pro-5-pro-6-battery-g3hta038h-5400mah-4-cell-replacement-batte.jpg' => 12178,
        'hp-envy-laptop-touchpad-replacement-hp-envy-series-touchpad-trackpad-available.jpg' => 12180,
        'hp-pavilion-aero-13-laptop-display-replacement-13-3-inch-wuxga-wqxga-ips-lcd-scr.jpg' => 12182,
        'microsoft-surface-laptop-3-battery-g3hta052h-dynt02-6041mah-replacement-battery-.jpg' => 12184,
        'microsoft-surface-pro-4-battery-g3hta027h-4900mah-2-cell-replacement-battery-for.jpg' => 12186,
        'hp-pavilion-gaming-144hz-fhd-laptop-display-screen-replacement-15-6-inch-full-hd.jpg' => 12188,
        'hp-victus-laptop-touchpad-replacement-trackpad-with-flex-cable-hp-victus-15-16-s.jpg' => 12190,
        'asus-vivobook-16x-laptop-screen-hinges-replacement-left-right-lcd-hinge-set.jpg' => 12194,
        'asus-vivobook-pro-15-laptop-body-replacement-full-body-casing-top-cover-palmrest.jpg' => 12196,
        'asus-laptop-hinge-replacement-lcd-screen-left-right-hinge-set-for-vivobook-zenbo.jpg' => 12198,
        'asus-zenbook-14-oled-display-replacement-14-inch-laptop-screen-for-asus-zenbook-.jpg' => 12200,
        'hp-laptop-display-replacement-hp-pavilion-victus-envy-elitebook-lcd-led-screen.jpg' => 12202,
        'hp-victus-laptop-body-replacement-cost-a-cover-b-cover-c-cover-d-cover-all-model.jpg' => 12204,
        'hp-victus-og-battery-replacement-hp-victus-gaming-laptop-battery.jpg' => 12206,
        'hp-victus-hinge-replacement-cost-og-left-right-hinge-set-for-hp-victus-gaming-la.jpg' => 12208,
        'hp-og-laptop-screen-replacement-hp-lcd-led-display-price-for-all-models.jpg' => 12210,
        'hp-omen-16-og-laptop-screen-replacement-16-1-inch-fhd-qhd-gaming-display-price.jpg' => 12212,
        'hp-15s-laptop-screen-replacement-og-lcd-led-display-price-15-6-inch.jpg' => 12214,
        'hp-envy-x360-touchpad-replacement-og-touchpad-price-for-hp-envy-x360-2-in-1-lapt.jpg' => 12216,
    );
}
/* Theme file for a clean photo: parts and repairs are kept apart. */
function nss_pd_clean_file( $id ) {
    foreach ( array( 'part-photos', 'repair-photos' ) as $dir ) {
        if ( is_readable( get_stylesheet_directory() . "/assets/$dir/$id.jpg" ) ) return "/assets/$dir/$id.jpg";
    }
    return '';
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
        $file = nss_pd_clean_file( $map[ $name ] );
        $size = '' !== $file ? getimagesize( get_stylesheet_directory() . $file ) : false;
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
