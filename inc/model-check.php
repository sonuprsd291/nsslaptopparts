<?php
/**
 * Model check: does this part fit my laptop?
 *
 *  - nss_mc_check() compares the model a customer types with the models a
 *    product is listed for. Every surface uses it: search suggestions, the
 *    results page, the check on product pages and the labels on product cards.
 *  - /wp-json/nss/v1/parts?q=HP 15s returns the same answers to js/model-check.js.
 *  - The customer's laptop is remembered in their own browser only.
 *
 * A part is called "listed for your model" only when its listing names that
 * model. Everything else goes to a technician on WhatsApp.
 *
 * Models come from the "Fits laptop models" box on the product in WooCommerce,
 * or from nss_mc_models() below while that box is empty.
 *
 * PHP 7.4 compatible.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =====================================================
   WHICH MODELS A PRODUCT IS LISTED FOR
   Taken from the product listings (see inc/product-specs.php), one per comma:
     HP 15s-du0094tu        this exact model
     HP 15-da*              every model that starts with 15-da
     MacBook Air A1465 [2015]         only that year (or [2013-2017])
     Surface Book 2 ?       also comes in versions this part does not fit
     #SR03XL                a part number printed on the part, not a laptop model
   ===================================================== */
function nss_mc_models() {
    return array(
        8456  => 'Asus ROG G531GT*',
        8473  => '#ST1000LM035',
        8478  => 'Acer Nitro 16 AN16-41*, Acer Nitro 16 AN16-51*, #AP21D8M, #KT.0040G.015',
        8489  => 'HP 15-da*, HP 15-db*, HP 15-dw*',
        8494  => 'HP 14s-cf0055TU',
        8502  => 'Acer Aspire ES1-131*',
        9540  => 'MacBook Air A2337',
        9546  => 'MacBook Air A1369 [2011]',
        9553  => 'MacBook Air A1465',
        9556  => 'MacBook Air A1465 [2014]',
        9559  => 'MacBook Pro A1398 [2012-2013], #A1417',
        9562  => 'MacBook Pro A1398 [2013-2014], #A1494',
        9565  => 'MacBook Pro A1278, MacBook A1181, MacBook Pro A1150, MacBook Pro A1151, #A1172, #A1184, #A1185',
        9568  => 'MacBook Air A1369 [2011]',
        9571  => 'MacBook Air A1369 [2011]',
        9574  => 'MacBook Air A1465 [2015]',
        9577  => 'MacBook Pro A1502 [2015]',
        9580  => 'MacBook Pro A1706 [2017]',
        9583  => 'MacBook Pro A1151',
        9588  => 'MacBook Pro A1278',
        9591  => 'MacBook Pro A1398',
        9595  => 'MacBook Air A1466 [2013-2017]',
        9599  => 'MacBook Air A1369',
        9600  => 'MacBook Pro A2141',
        9601  => 'MacBook Air A2337',
        9603  => 'MacBook Pro A2141',
        9609  => 'MacBook Pro A1706, MacBook Pro A1707, MacBook Pro A1708, #A1718',
        9611  => 'MacBook Pro A1278',
        9613  => 'MacBook Air A2337',
        9615  => 'MacBook Pro A1286',
        9617  => 'MacBook Pro A1261',
        9667  => 'Dell Alienware 13 R2',
        9675  => 'HP Pavilion 13-u*',
        9720  => 'Dell Alienware 15 R4',
        9726  => 'Dell G3 3500',
        9729  => '#L20376-001',
        9735  => 'HP 15s-du0094tu',
        9746  => 'Lenovo IdeaPad 110* ?',
        9749  => 'Lenovo ThinkPad L420',
        9752  => 'Asus ZenBook UX433FA*',
        9758  => 'Asus ROG Flow X16',
        9761  => 'Asus ROG Zephyrus Duo 16',
        9764  => 'Microsoft Surface Book 2 ?',
        9774  => 'Microsoft Surface Book 3 ?',
        9777  => 'Microsoft Surface Laptop 5 ?',
        9891  => 'HP 2000, HP 430, HP 431, HP 435, HP 630',
        9904  => 'Dell Alienware 15 R2',
        9908  => 'Lenovo ThinkPad E430, Lenovo ThinkPad E430C, Lenovo ThinkPad E435',
        9932  => '#SR03XL',
        9952  => 'HP Pavilion 15-p001tx',
        10182 => 'Dell Inspiron 3530, #IDH50, #LA-M369P',
        10185 => 'HP Pavilion 15-r*, #LA-B972P, #LA-A992P',
        11873 => 'Dell Inspiron 3510, Dell Inspiron 3511, Dell Inspiron 3515, Dell Inspiron 3520, Dell Inspiron 3525',
        12149 => 'Dell Latitude 3420*, #04PX9K',
        12152 => 'Microsoft Surface Pro 8, Microsoft Surface Pro 9, Microsoft Surface Pro 10, Microsoft Surface Pro 11',
        12154 => '#N156HCA-EAB, #N156HCA',
        12156 => 'Microsoft Surface Pro 3, Microsoft Surface Pro 4, Microsoft Surface Pro 5, Microsoft Surface Pro 6, Microsoft Surface Pro 7, Microsoft Surface Pro 7+',
        12158 => 'Microsoft Surface Laptop 3, Microsoft Surface Laptop 4, #1867, #1868, #1872, #1873, #1950, #1951, #1953',
        12161 => 'Microsoft Surface Pro 8, Microsoft Surface Pro 9, Microsoft Surface Pro 10, Microsoft Surface Pro 11, #EP2-01942',
        12163 => 'Microsoft Surface Laptop 1, Microsoft Surface Laptop 2, #1769, #1782',
        12169 => '#1798, Microsoft Surface Book 2',
        12173 => 'Microsoft Surface Book 2 ?, Microsoft Surface Book 3 ?',
        12176 => 'HP Omen 16*',
        12178 => 'Microsoft Surface Pro 5, Microsoft Surface Pro 6, #G3HTA038H, #1796, #1807, #1809',
        12182 => 'HP Pavilion Aero 13*',
        12184 => 'Microsoft Surface Laptop 3, #G3HTA052H, #DYNT02, #G3HTA053H, #G3HTA057H, #G3HTA058H, #1867, #1868',
        12186 => 'Microsoft Surface Pro 4, #G3HTA027H, #1724',
        12188 => 'HP Pavilion Gaming 15-ec*',
        12190 => 'HP Victus 15* ?, HP Victus 16* ?',
        12192 => 'Microsoft Surface Laptop 1, Microsoft Surface Laptop 2, #G3HTA036H, #DYNK01, #1769, #1782',
        12194 => 'Asus Vivobook M1603*, Asus Vivobook X1603*, Asus Vivobook X1605*, Asus Vivobook K3605*',
        12196 => 'Asus Vivobook Pro 15 K3500*, Asus Vivobook Pro 15 X3500*, Asus Vivobook Pro 15 M6500*',
        12200 => 'Asus ZenBook 14 UX3402*',
        12204 => 'HP Victus 15*, HP Victus 16*',
        12206 => 'HP Victus 15* ?, HP Victus 16* ?',
        12208 => 'HP Victus 15* ?, HP Victus 16* ?',
        12212 => 'HP Omen 16*',
        12214 => 'HP 15s-fq*, HP 15s-eq*, HP 15s-du*',
        12216 => 'HP Envy x360 ?',
        12229 => 'Asus ZenBook 14* ?',
        12239 => 'HP Victus 15* ?, HP Victus 16* ?',
        12243 => 'Asus VivoBook 15 X512U*, Asus VivoBook 15 X512D*, Asus VivoBook 15 F512D*',
        12245 => 'Asus Vivobook S14 K3402* ?, Asus Vivobook S14 M3402* ?',
        12247 => 'Asus ROG Strix G15 G512* ?, Asus ROG Strix G15 G513* ?',
        12249 => 'Asus TUF Gaming F15 ?, Asus TUF Gaming F17 ?, Asus TUF Gaming A15 ?, Asus TUF Gaming A16 ?, Asus TUF Gaming A17 ?',
        12253 => 'Asus TUF Gaming F15 ?, Asus TUF Gaming F17 ?',
        12257 => 'Asus ZenBook 14 Q407*',
        12263 => 'Asus VivoBook 15* ?',
        12267 => 'HP Victus 15* ?, HP Victus 16* ?',
        12271 => 'HP Victus 15* ?, HP Victus 16* ?',
        12281 => 'HP Victus 15* ?, HP Victus 16* ?',
        12283 => 'HP Pavilion Gaming 15-dk* ?, HP Pavilion Gaming 15-ec* ?',
        12289 => 'Lenovo IdeaPad Slim 5 ?',
        12291 => 'HP Envy x360 ?',
        12293 => 'Lenovo Yoga Slim 6 ?',
        12299 => 'HP Envy x360 ?',
        12301 => 'HP Envy x360 ?',
        12305 => 'HP Victus 15-fa* ?, HP Victus 15-fb* ?, HP Victus 16-d* ?, HP Victus 16-e* ?, HP Victus 16-r* ?, HP Victus 16-s* ?',
        12311 => 'HP Pavilion Gaming 15-dk* ?, HP Pavilion Gaming 15-ec* ?',
        12313 => 'Lenovo Legion 5i ?',
        12317 => 'HP Envy x360 ?',
        12319 => 'Lenovo LOQ 15IRH8 ?, Lenovo LOQ 15APH8 ?, Lenovo LOQ 15IAX9 ?, Lenovo LOQ 15IRX9 ?',
        12333 => 'Lenovo LOQ 15IRH8 ?, Lenovo LOQ 15APH8 ?, Lenovo LOQ 15IAX9 ?, Lenovo LOQ 15IRX9 ?, Lenovo LOQ 15AHP9 ?',
        12340 => 'Asus Vivobook Pro 15 N3500* ?, Asus Vivobook Pro 15 K3500* ?',
        12344 => 'Lenovo LOQ 15IAX9 ?',
        12346 => 'HP Victus 15* ?, HP Victus 16* ?',
        12350 => 'Lenovo IdeaPad Flex 5 ?',
        12352 => 'Lenovo LOQ 15IRH8 ?, Lenovo LOQ 15APH8 ?, Lenovo LOQ 15IAX9 ?, Lenovo LOQ 15IRX9 ?, Lenovo LOQ 15AHP9 ?',
        12355 => 'Lenovo LOQ 15IRH8 ?, Lenovo LOQ 15APH8 ?, Lenovo LOQ 15IAX9 ?, Lenovo LOQ 15IRX9 ?, Lenovo LOQ 15AHP9 ?',
        12357 => 'Lenovo IdeaPad Slim 3 ?',
        12359 => 'Lenovo IdeaPad Slim 3 ?',
        12361 => 'Asus VivoBook 14 X1400* ?, Asus VivoBook 14 X1402* ?, Asus VivoBook 14 X1403* ?, Asus VivoBook 14 X1404* ?, Asus VivoBook 14 X1405* ?, Asus VivoBook 14 M1402* ?, Asus VivoBook 14 M1405* ?',
        12363 => 'Asus TUF Gaming F15 FX506LH* ?, Asus TUF Gaming F15 FX506LU* ?, Asus TUF Gaming F15 FX506HC* ?, Asus TUF Gaming F15 FX506HE* ?, Asus TUF Gaming F15 FX506HM* ?, Asus TUF Gaming F15 FX507* ?',
        12369 => 'Asus TUF Gaming F17 ?',
        12371 => 'Asus TUF Gaming F17 FX706* ?, Asus TUF Gaming F17 FX707* ?',
        12381 => 'Lenovo Yoga Slim 7 ?',
        12385 => 'Asus TUF Gaming A15 ?',
        12393 => 'Asus TUF Gaming A14 ?',
        12397 => 'Asus Vivobook Pro 15 ?',
        12401 => 'Asus TUF Gaming F15 FX506* ?, Asus TUF Gaming F15 FX507* ?',
        12412 => 'Asus TUF Gaming F17 ?',
    );
}

/* Word in a model name => brand. */
function nss_mc_brands() {
    return array(
        'hp' => 'HP', 'dell' => 'Dell', 'lenovo' => 'Lenovo', 'asus' => 'Asus', 'acer' => 'Acer', 'apple' => 'Apple', 'microsoft' => 'Microsoft', 'msi' => 'MSI', 'samsung' => 'Samsung', 'toshiba' => 'Toshiba', 'sony' => 'Sony',
    );
}
function nss_mc_families() {
    return array(
        'pavilion' => 'HP', 'probook' => 'HP', 'elitebook' => 'HP', 'zbook' => 'HP', 'omen' => 'HP', 'victus' => 'HP', 'envy' => 'HP', 'spectre' => 'HP', 'compaq' => 'HP',
        'inspiron' => 'Dell', 'vostro' => 'Dell', 'latitude' => 'Dell', 'precision' => 'Dell', 'xps' => 'Dell', 'alienware' => 'Dell',
        'thinkpad' => 'Lenovo', 'ideapad' => 'Lenovo', 'thinkbook' => 'Lenovo', 'legion' => 'Lenovo', 'yoga' => 'Lenovo',
        'zenbook' => 'Asus', 'vivobook' => 'Asus', 'rog' => 'Asus', 'tuf' => 'Asus',
        'aspire' => 'Acer', 'nitro' => 'Acer', 'predator' => 'Acer', 'swift' => 'Acer', 'travelmate' => 'Acer', 'extensa' => 'Acer',
        'macbook' => 'Apple', 'surface' => 'Microsoft',
    );
}

/* "HP Pavilion 15-r* [2014] ?" as parts, or null when it names no model. */
function nss_mc_parse( $text ) {
    $e = array( 'code' => '', 'brand' => '', 'families' => array(), 'series' => false, 'ask' => false, 'part' => false, 'years' => array(), 'name' => '' );
    $t = trim( preg_replace( '/\s+/', ' ', (string) $text ) );
    if ( '' !== $t && '#' === $t[0] ) {
        $e['part'] = true;
        $t         = trim( substr( $t, 1 ) );
    }
    if ( preg_match( '/\[(\d{4})(?:\s*-\s*(\d{4}))?\]/', $t, $m ) ) {
        $e['years'] = array( (int) $m[1], (int) ( $m[2] ?? $m[1] ) );
        $t          = trim( str_replace( $m[0], '', $t ) );
    }
    if ( '?' === substr( $t, -1 ) ) {
        $e['ask'] = true;
        $t        = trim( substr( $t, 0, -1 ) );
    }
    if ( '*' === substr( $t, -1 ) ) {
        $e['series'] = true;
        $t           = trim( substr( $t, 0, -1 ) );
    }
    $e['name'] = $t . ( $e['series'] ? ' series' : '' );
    $q         = nss_mc_words( $t );
    $e['brand']    = $q['brand'];
    $e['families'] = $q['families'];
    $e['code']     = $e['part'] ? strtolower( $t ) : $q['rest'];
    /* MacBooks are matched on the A-number; a screen size before the model is
       left out (Nitro 16 AN16-41, Inspiron 15 3511). */
    if ( preg_match( '/\ba[12]\d{3}\b/', $e['code'], $m ) ) $e['code'] = $m[0];
    if ( ! $e['part'] && preg_match( '/^\d+ (\S*[a-z]\S*\d\S*)$/', $e['code'], $m ) && strlen( $m[1] ) > 4 ) $e['code'] = $m[1];
    $e['code'] = preg_replace( '/^1[0-7] (?=\d{4}$)/', '', $e['code'] );
    return preg_match( '/\d/', $e['code'] ) && strlen( $e['code'] ) > 1 ? $e : null;
}

/* Brand, family names and the remaining words of a typed model. */
function nss_mc_words( $text ) {
    $brands = nss_mc_brands();
    $fams   = nss_mc_families();
    $out    = array( 'brand' => '', 'families' => array(), 'rest' => '' );
    $rest   = array();
    foreach ( preg_split( '/[\s,\/]+/', strtolower( trim( (string) $text ) ) ) as $w ) {
        if ( isset( $brands[ $w ] ) ) {
            $out['brand'] = $brands[ $w ];
        } elseif ( isset( $fams[ $w ] ) ) {
            $out['families'][] = $w;
        } elseif ( '' !== $w ) {
            $rest[] = $w;
        }
    }
    if ( '' === $out['brand'] && $out['families'] ) $out['brand'] = $fams[ $out['families'][0] ];
    $out['rest'] = implode( ' ', $rest );
    return $out;
}

/* What the customer typed, cleaned up. */
function nss_mc_clean( $q ) {
    $q = preg_replace( '/[^\p{L}\p{N}\s.,\/#+()_-]+/u', ' ', wp_strip_all_tags( (string) $q ) );
    return trim( mb_substr( preg_replace( '/\s+/', ' ', (string) $q ), 0, 60 ) );
}

/* =====================================================
   THE CHECK
   listed  the listing names this model
   check   the listing names it, or a model very close to it, and one thing
           must be confirmed first
   ''      nothing in the listing says so
   ===================================================== */
function nss_mc_match( $e, $q ) {
    $text = strtolower( $q );
    $w    = nss_mc_words( $q );
    if ( '' !== $e['brand'] && '' !== $w['brand'] && $e['brand'] !== $w['brand'] ) return null;

    /* Hyphens and spaces inside a model number are optional. */
    $chars = preg_split( '//', preg_replace( '/[\s-]+/', '', $e['code'] ), -1, PREG_SPLIT_NO_EMPTY );
    $re    = '(?<![a-z0-9])' . implode( '[\s-]*', array_map( function ( $c ) { return preg_quote( $c, '/' ); }, $chars ) );
    $exact = preg_match( '/' . $re . '(?![a-z0-9]|-[a-z0-9])/', $text );
    $long  = false;
    if ( ! $exact && $e['series'] ) {
        /* 15-da1041tu belongs to 15-da; 110S does not belong to 110. */
        $exact = $long = (bool) preg_match( '/' . $re . ( ctype_digit( end( $chars ) ) ? '-[a-z0-9]/' : '(?:-[a-z0-9]|\d)/' ), $text );
    }
    if ( $e['part'] ) return $exact ? array( 'listed', 'part' ) : null;

    if ( ! $exact ) {
        /* Part of the model ("HP 15s"), or another version of it (15s-du3047tx). */
        $code  = preg_replace( '/\s+/', '', $e['code'] );
        $typed = preg_replace( '/\s+/', '', $w['rest'] );
        $dash  = strpos( $code, '-' );
        if ( strlen( $typed ) < 3 || ! preg_match( '/\d/', $typed ) || false === $dash ) return null;
        if ( 0 === strpos( $code, $typed ) ) return array( 'check', 'model' );
        if ( ! $e['series'] && preg_match( '/^.+-[a-z]+/', $code, $m ) && 0 === strpos( $typed, $m[0] ) ) return array( 'check', 'model' );
        return null;
    }

    /* 3511 and E430 are used by more than one range, so the name must agree. */
    $short = strlen( implode( '', $chars ) ) < 5 || ctype_digit( implode( '', $chars ) );
    if ( $short && $long && '' === $w['brand'] && strlen( preg_replace( '/[\s-]+/', '', $w['rest'] ) ) < 6 ) return array( 'check', 'range' );
    if ( $short && ! $long ) {
        if ( $w['families'] && ! array_intersect( $w['families'], $e['families'] ) ) return null;
        if ( preg_match( '/' . $re . '\s+g\d{1,2}\b/', $text ) ) return null; /* HP 430 G3 is not the HP 430 */
        if ( '' === $w['brand'] || ( $e['families'] && ! $w['families'] ) ) return array( 'check', 'range' );
    }
    if ( $e['years'] ) {
        if ( ! preg_match_all( '/\b20[0-3]\d\b/', $text, $m ) ) return array( 'check', 'year' );
        foreach ( $m[0] as $y ) if ( $y < $e['years'][0] || $y > $e['years'][1] ) return null;
    }
    return $e['ask'] ? array( 'check', 'version' ) : array( 'listed', '' );
}

function nss_mc_years_text( $years ) {
    return $years[0] === $years[1] ? (string) $years[0] : $years[0] . ' to ' . $years[1];
}

/* Something about the part itself that the customer must confirm. */
function nss_mc_caution( $specs ) {
    if ( isset( $specs['Before you order'] ) ) return rtrim( $specs['Before you order'], '.' ) . '.';
    if ( preg_match( '/^(motherboard|logic board)/i', $specs['Part'] ?? '' ) ) {
        return isset( $specs['Processor'] ) ? 'This board has ' . $specs['Processor'] . '. Yours must have the same processor.' : 'Boards for one model come with different processors, so yours must match.';
    }
    foreach ( $specs as $k => $v ) if ( false !== stripos( $v, 'depending on your model' ) ) return 'The ' . strtolower( $k ) . ' depends on your model, so we confirm it with you.';
    return '';
}

/**
 * Does one product fit the typed model?
 *
 * @param array $row One product from nss_mc_index().
 * @return array status (listed, check or ''), text
 */
function nss_mc_check( $row, $q ) {
    $best = null;
    foreach ( explode( ',', $row['models'] ) as $m ) {
        $e = nss_mc_parse( $m );
        $r = $e ? nss_mc_match( $e, $q ) : null;
        if ( $r && ( ! $best || ( 'listed' === $r[0] && 'listed' !== $best[0] ) ) ) $best = array( $r[0], $r[1], $e );
    }
    if ( ! $best ) return array( 'status' => '', 'text' => '' );
    list( $status, $why, $e ) = $best;
    $name = $e['name'];
    if ( 'part' === $why ) {
        $text = 'Matches part number ' . strtoupper( $name ) . '.';
    } elseif ( 'year' === $why ) {
        $text = 'Listed for ' . $name . ' from ' . nss_mc_years_text( $e['years'] ) . '. Check the year of yours.';
    } elseif ( 'model' === $why || 'range' === $why ) {
        $text = 'Listed for ' . $name . '. Check that this is your exact model.';
    } elseif ( 'version' === $why ) {
        $text = 'Listed for ' . $name . '. It comes in more than one size, so confirm yours first.';
    } else {
        $text = 'Listed for ' . $name . '.';
    }
    if ( '' !== $row['caution'] ) {
        $status = 'check';
        $text  .= ' ' . $row['caution'];
    }
    return array( 'status' => $status, 'text' => $text );
}

/* =====================================================
   PRODUCTS, cached for an hour and cleared when one changes
   ===================================================== */
function nss_mc_key() {
    return 'nss_mc_' . str_replace( '.', '_', wp_get_theme()->get( 'Version' ) );
}

/* Screen, battery ... from the product's specification, or from its category. */
function nss_mc_part_slug( $id, $specs ) {
    $kind = nss_ps_kind( $id );
    $map  = array( 'screen' => 'laptop-screens', 'battery' => 'laptop-batteries', 'keyboard' => 'laptop-keyboards', 'motherboard' => 'laptop-motherboards', 'hinge' => 'laptop-hinges-body-parts', 'body' => 'laptop-hinges-body-parts' );
    if ( isset( $map[ $kind ] ) ) return $map[ $kind ];
    if ( preg_match( '/adapter|charger/i', $specs['Part'] ?? '' ) ) return 'laptop-chargers-adapters';
    if ( '' !== $kind ) return '';
    foreach ( nss_search_parts() as $slug => $x ) if ( has_term( array( $slug, $x['mac'] ), 'product_cat', $id ) ) return $slug;
    return '';
}

function nss_mc_product_models( $p ) {
    if ( in_array( (int) $p->get_id(), nss_mf_excluded_ids(), true ) ) return ''; /* the listing contradicts itself */
    $own = trim( (string) $p->get_meta( '_nss_fits' ) );
    $map = nss_mc_models();
    return '' !== $own ? $own : ( $map[ (int) $p->get_id() ] ?? '' );
}

function nss_mc_row( $p ) {
    $id     = (int) $p->get_id();
    $specs  = nss_ps_get( $id );
    $price  = (float) $p->get_price();
    $repair = nss_is_cost_page( $p );
    $laptop = 'refurb' === nss_pp_type( $p );
    return array(
        'id'      => $id,
        'title'   => nss_pd_feed_title( $id, $p->get_name(), $repair ? 'repairs' : 'parts' ),
        'name'    => $p->get_name(),
        'url'     => get_permalink( $id ),
        'price'   => $price,
        'stock'   => $p->is_in_stock(),
        'image'   => (int) $p->get_image_id(),
        'type'    => $repair ? 'repair' : ( $laptop ? 'laptop' : 'part' ),
        'part'    => $repair || $laptop ? '' : nss_mc_part_slug( $id, $specs ),
        'models'  => $repair || $laptop ? '' : nss_mc_product_models( $p ),
        'caution' => nss_mc_caution( $specs ),
    );
}

function nss_mc_index() {
    static $rows = null;
    if ( null !== $rows ) return $rows;
    $rows = get_transient( nss_mc_key() );
    if ( is_array( $rows ) ) return $rows;
    $rows = array();
    foreach ( wc_get_products( array( 'status' => 'publish', 'limit' => -1, 'visibility' => 'search' ) ) as $p ) $rows[ $p->get_id() ] = nss_mc_row( $p );
    set_transient( nss_mc_key(), $rows, HOUR_IN_SECONDS );
    return $rows;
}

function nss_mc_flush() {
    delete_transient( nss_mc_key() );
}
foreach ( array( 'woocommerce_new_product', 'woocommerce_update_product', 'woocommerce_product_set_stock', 'woocommerce_product_set_stock_status', 'trashed_post', 'untrashed_post', 'edited_product_cat' ) as $nss_mc_hook ) {
    add_action( $nss_mc_hook, 'nss_mc_flush' );
}

/* =====================================================
   SEARCH
   ===================================================== */
/* Parts listed for the model, sure ones first. id => check result. */
function nss_mc_fits( $q, $slug = '' ) {
    $listed = $check = array();
    foreach ( nss_mc_index() as $id => $row ) {
        if ( '' === $row['models'] || ( '' !== $slug && $row['part'] !== $slug ) ) continue;
        $r = nss_mc_check( $row, $q );
        if ( 'listed' === $r['status'] ) $listed[ $id ] = $r;
        elseif ( 'check' === $r['status'] ) $check[ $id ] = $r;
    }
    return $listed + $check;
}

/* The kind of part named in the search ("hp 15s battery"), or ''. */
function nss_mc_part_in( $q ) {
    $words = array(
        'laptop-screens' => 'screens?|displays?|lcd|led|panel', 'laptop-batteries' => 'batter(?:y|ies)', 'laptop-keyboards' => 'keyboards?|keypad',
        'laptop-chargers-adapters' => 'chargers?|adapt[eo]rs?', 'laptop-motherboards' => 'motherboards?|logic ?boards?', 'laptop-hinges-body-parts' => 'hinges?|bezel|back cover|body',
    );
    foreach ( $words as $slug => $re ) if ( preg_match( '/\b(?:' . $re . ')\b/i', $q ) ) return $slug;
    return '';
}

/* The typed text without the name of the part: the model. */
function nss_mc_model_in( $q ) {
    return trim( preg_replace( '/\s+/', ' ', preg_replace( '/\b(?:screens?|displays?|lcd|led|panel|batter(?:y|ies)|keyboards?|keypad|chargers?|adapt[eo]rs?|mother ?boards?|logic ?boards?|hinges?|bezel|back cover|body|replacement|price|cost|repair|for)\b/i', ' ', $q ) ) );
}

/* Products with every typed word in their name. */
function nss_mc_named( $q, $slug, $type ) {
    $words = preg_split( '/[\s,\/]+/', strtolower( $q ), -1, PREG_SPLIT_NO_EMPTY );
    $out   = array();
    foreach ( $words ? nss_mc_index() : array() as $id => $row ) {
        if ( $row['type'] !== $type || ( '' !== $slug && 'part' === $type && $row['part'] !== $slug ) ) continue;
        $hay = strtolower( $row['title'] . ' ' . $row['name'] );
        foreach ( $words as $w ) {
            if ( preg_match( '/^[a-z]{4,}$/', $w ) ) $w = preg_replace( '/(?:ies|s)$/', '', $w ); /* batteries, screens */
            if ( ! preg_match( '/(?<![a-z0-9])' . preg_quote( $w, '/' ) . '/', $hay ) ) continue 2;
        }
        $out[ $id ] = array( 'status' => '', 'text' => '' );
    }
    return $out;
}

/* Parts of this brand that are not tied to a model, such as chargers. */
function nss_mc_general( $q, $slug ) {
    $brand = nss_mc_words( $q )['brand'];
    if ( '' === $brand || '' === $slug ) return array();
    $rows = nss_mc_index();
    return array_filter( nss_mc_named( $brand, $slug, 'part' ), function ( $id ) use ( $rows ) { return '' === $rows[ $id ]['models']; }, ARRAY_FILTER_USE_KEY );
}

/* Our repair listing for this brand and part, as an array of one or none. */
function nss_mc_repair( $q, $slug ) {
    $kinds = array( 'laptop-screens' => 'screen', 'laptop-batteries' => 'battery', 'laptop-keyboards' => 'keyboard', 'laptop-motherboards' => 'motherboard', 'laptop-hinges-body-parts' => 'hinge' );
    $w     = nss_mc_words( $q );
    $brand = $w['brand'];
    if ( '' === $brand && preg_match( '/\ba[12]\d{3}\b/i', $q ) ) $brand = 'Apple';
    if ( '' === $brand || ! isset( $kinds[ $slug ] ) ) return array();
    $id = nss_ps_repair_id( $brand, $kinds[ $slug ] );
    return $id && isset( nss_mc_index()[ $id ] ) ? array( $id => array( 'status' => '', 'text' => '' ) ) : array();
}

function nss_mc_suggest( $q, $slug = '' ) {
    if ( '' === $slug ) $slug = nss_mc_part_in( $q );
    $model  = nss_mc_model_in( $q );
    $fits   = '' !== $model ? nss_mc_fits( $model, $slug ) : array();
    $other  = array_diff_key( nss_mc_named( $q, $slug, 'part' ), $fits ) + nss_mc_named( $q, '', 'laptop' );
    if ( ! $fits && ! $other ) $other = nss_mc_general( $model, $slug );
    $repair = nss_mc_repair( $model, $slug ) + ( strlen( $q ) > 2 ? nss_mc_named( $q, '', 'repair' ) : array() );
    return array( 'model' => $model, 'part' => $slug, 'fits' => $fits, 'other' => $other, 'repairs' => $repair );
}

/* =====================================================
   ENDPOINT
   ===================================================== */
add_action( 'rest_api_init', 'nss_mc_rest' );
function nss_mc_rest() {
    register_rest_route( 'nss/v1', '/parts', array(
        'methods'             => 'GET',
        'callback'            => 'nss_mc_rest_parts',
        'permission_callback' => '__return_true', /* public catalogue data */
        'args'                => array(
            'q'    => array( 'type' => 'string', 'required' => true ),
            'part' => array( 'type' => 'string', 'default' => '' ),
            'id'   => array( 'type' => 'integer', 'default' => 0 ),
        ),
    ) );
}

/* The white copy of a photo, or the original. New copies are made for one
   second per request at most. */
function nss_mc_photo( $image ) {
    static $spent = 0;
    if ( ! $image ) return '';
    $start = microtime( true );
    $white = $spent < 1 ? nss_white_photo( $image ) : null;
    $spent += microtime( true ) - $start;
    if ( $white ) return nss_white_small( $white[0] ) ?: $white[0];
    return (string) wp_get_attachment_image_url( $image, 'woocommerce_gallery_thumbnail' );
}

function nss_mc_out( $results, $limit ) {
    $rows = nss_mc_index();
    $out  = array();
    foreach ( array_slice( $results, 0, $limit, true ) as $id => $r ) {
        $x     = $rows[ $id ];
        $out[] = array(
            'id'     => $id,
            'title'  => $x['title'],
            'url'    => $x['url'],
            'image'  => count( $out ) < 5 ? nss_mc_photo( $x['image'] ) : '',
            'price'  => $x['price'] > 0 ? ( 'repair' === $x['type'] ? 'from ' : '' ) . html_entity_decode( nss_pp_money( $x['price'] ), ENT_QUOTES, 'UTF-8' ) : 'Ask for the price',
            'stock'  => $x['stock'],
            'status' => $r['status'],
            'text'   => $r['text'],
        );
    }
    return $out;
}

function nss_mc_rest_parts( $request ) {
    $q    = nss_mc_clean( $request['q'] );
    $part = array_key_exists( (string) $request['part'], nss_search_parts() ) ? (string) $request['part'] : '';
    $id   = (int) $request['id'];
    $s    = strlen( $q ) > 1 ? nss_mc_suggest( $q, $part ) : array( 'model' => '', 'part' => $part, 'fits' => array(), 'other' => array(), 'repairs' => array() );
    $data = array(
        'q'       => $q,
        'model'   => $s['model'],
        'fits'    => nss_mc_out( $s['fits'], 40 ),
        'other'   => nss_mc_out( $s['other'], 5 ),
        'repairs' => nss_mc_out( $s['repairs'], 2 ),
    );
    if ( $id ) {
        $rows          = nss_mc_index();
        $data['check'] = isset( $rows[ $id ] ) && '' !== $q ? nss_mc_check( $rows[ $id ], $q ) : array( 'status' => '', 'text' => '' );
        /* Same kind of part, listed for this model. */
        $same            = isset( $rows[ $id ] ) && '' !== $rows[ $id ]['part'] && '' !== $q ? nss_mc_fits( $q, $rows[ $id ]['part'] ) : array();
        unset( $same[ $id ] );
        $data['instead'] = nss_mc_out( $same, 3 );
    }
    $response = rest_ensure_response( $data );
    $response->header( 'Cache-Control', 'public, max-age=300' );
    return $response;
}

/* =====================================================
   ON THE PAGE
   ===================================================== */
add_action( 'wp_enqueue_scripts', 'nss_mc_assets', 26 );
function nss_mc_assets() {
    if ( isset( $_GET['nss_classic'] ) || isset( $_GET['elementor-preview'] ) || ! function_exists( 'wc_get_products' ) ) return;
    $uri = get_stylesheet_directory_uri();
    $v   = wp_get_theme()->get( 'Version' );
    wp_enqueue_style( 'nss-model-check', $uri . '/css/model-check.css', array( 'nss-child-style' ), $v );
    wp_enqueue_script( 'nss-model-check', $uri . '/js/model-check.js', array(), $v, true );
    $parts = array();
    foreach ( nss_search_parts() as $slug => $x ) $parts[ $slug ] = $x['one'];
    wp_add_inline_script( 'nss-model-check', 'window.nssModel=' . wp_json_encode( array(
        'api'   => rest_url( 'nss/v1/parts' ),
        'home'  => home_url( '/' ),
        'wa'    => 'https://wa.me/' . nss_pp_facts()['wa'],
        'parts' => $parts,
        'guide' => home_url( '/#model-number' ),
    ), JSON_HEX_TAG | JSON_HEX_AMP ) . ';', 'before' );
}

/* "Your laptop" bar under the header. Hidden until this browser has a saved
   model; the script runs right away so the page does not jump. */
function nss_mc_bar() {
    ob_start();
    ?>
<div class="nss-mybar" id="nss-mybar" role="region" aria-label="Your laptop" hidden>
    <div class="nss-container nss-mybar__in">
        <p>Your laptop: <strong></strong></p>
        <a class="nss-mybar__go" href="<?php echo esc_url( home_url( '/' ) ); ?>">See parts</a>
        <button type="button" data-nss-forget>Remove</button>
    </div>
</div>
<script>
(function(){try{var m=JSON.parse(localStorage.getItem('nss_laptop')||'""');if(typeof m!=='string'||!m)return;var b=document.getElementById('nss-mybar');b.querySelector('strong').textContent=m;var a=b.querySelector('a');a.href=a.href.split('?')[0]+'?post_type=product&nss_part=&s='+encodeURIComponent(m);b.hidden=false;}catch(e){}})();
</script>
    <?php
    return ob_get_clean();
}

/* Products a fit check makes sense for: not monitors, desktop keyboards or drives. */
function nss_mc_has_check( $c ) {
    if ( 'part' !== $c['type'] ) return false;
    $specs = nss_ps_get( $c['product']->get_id() );
    return ! $specs || isset( $specs['Part'] );
}

/* Fit check in the buy box. Without JavaScript the form searches the shop. */
function nss_mc_box( $c ) {
    ?>
        <div class="nss-fit" id="nss-fitbox" data-product="<?php echo (int) $c['product']->get_id(); ?>" data-name="<?php echo esc_attr( $c['name'] ); ?>">
            <form class="nss-fit__form" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                <input type="hidden" name="post_type" value="product">
                <label for="nss-fit-model">Does it fit your laptop?</label>
                <div class="nss-fit__row">
                    <input type="text" id="nss-fit-model" name="s" maxlength="60" autocomplete="off" autocapitalize="off" spellcheck="false" placeholder="Model number, e.g. HP 15s-du0094tu">
                    <button type="submit">Check</button>
                </div>
            </form>
            <div class="nss-fit__result" role="status" hidden></div>
            <a class="nss-fit__wa" href="<?php echo esc_url( $c['wa'] ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> <span>Ask a technician on WhatsApp</span></a>
            <details class="nss-fit__guide">
                <summary>Where is my model number?</summary>
                <?php nss_mc_guide(); ?>
            </details>
        </div>
    <?php
}

function nss_mc_guide() {
    ?>
                <dl>
                    <div><dt>HP</dt><dd>Sticker under the laptop, next to "Model" or "ProdID". It looks like 15s-du0094tu.</dd></div>
                    <div><dt>Dell</dt><dd>Sticker under the laptop, for example Inspiron 15 3511. The Service Tag works too when you ask us.</dd></div>
                    <div><dt>Lenovo</dt><dd>Sticker under the laptop, next to "Model name", for example IdeaPad 110-15ISK.</dd></div>
                    <div><dt>Asus, Acer</dt><dd>Sticker under the laptop, for example UX433FA or AN16-41.</dd></div>
                    <div><dt>MacBook</dt><dd>Small print on the bottom case: A and four digits, for example A1466. The year is under Apple menu, About This Mac.</dd></div>
                    <div><dt>Any Windows laptop</dt><dd>Press Windows and R, type msinfo32 and press Enter. Read "System Model".</dd></div>
                </dl>
    <?php
}

/* Label on a result card. */
function nss_mc_badge( $r ) {
    if ( empty( $r['status'] ) ) return '';
    $text = esc_html( $r['text'] );
    if ( 'listed' === $r['status'] ) return '<p class="nss-fitnote nss-fitnote--listed"><strong>' . $text . '</strong></p>';
    return '<p class="nss-fitnote nss-fitnote--check"><strong>Confirm before you order</strong> ' . $text . '</p>';
}

/* =====================================================
   PRODUCT SETTING IN WOOCOMMERCE
   ===================================================== */
add_action( 'woocommerce_product_options_general_product_data', 'nss_mc_field' );
function nss_mc_field() {
    global $post;
    $map = nss_mc_models();
    $now = $post && isset( $map[ (int) $post->ID ] ) ? $map[ (int) $post->ID ] : '';
    woocommerce_wp_textarea_input( array(
        'id'          => '_nss_fits',
        'label'       => 'Fits laptop models',
        'placeholder' => '' !== $now ? $now : 'HP 15s-du0094tu, Dell Inspiron 3511',
        'description' => 'Used by the model check on the website. Separate models with commas. HP 15-da* means every model that starts with 15-da. MacBook Air A1466 [2013-2017] limits the years. #SR03XL is a part number. Add ? after a model that also comes in versions this part does not fit.' . ( '' !== $now ? ' Empty: the models shown in grey are used.' : '' ),
    ) );
}
add_action( 'woocommerce_admin_process_product_object', 'nss_mc_save' );
function nss_mc_save( $product ) {
    if ( isset( $_POST['_nss_fits'] ) ) $product->update_meta_data( '_nss_fits', sanitize_textarea_field( wp_unslash( $_POST['_nss_fits'] ) ) );
}
