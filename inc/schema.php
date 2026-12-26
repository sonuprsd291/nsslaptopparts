<?php
/**
 * NSS Laptop Parts — Schema Functions
 *
 * Outputs JSON-LD structured data for:
 *  - WebSite + Organization + LocalBusiness  (homepage)
 *  - Service                                  (repair cost pages; native Product schema elsewhere)
 *  - FAQPage                                  (cost/service pages)
 *  - BreadcrumbList                           (all pages)
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =====================================================
   1. WEBSITE + ORGANIZATION + LOCAL BUSINESS (homepage)
   ===================================================== */
function nss_schema_website_org() {
    if ( ! is_front_page() ) return;

    $schema = array(
        array(
            '@context'        => 'https://schema.org',
            '@type'           => 'WebSite',
            '@id'             => home_url( '/#website' ),
            'url'             => home_url( '/' ),
            'name'            => 'NSS Laptop Parts',
            'description'     => 'Laptop parts, batteries, screens, keyboards and accessories for all major brands. Fast delivery across India.',
            'potentialAction' => array(
                '@type'       => 'SearchAction',
                'target'      => array(
                    '@type'       => 'EntryPoint',
                    'urlTemplate' => home_url( '/?s={search_term_string}' ),
                ),
                'query-input' => 'required name=search_term_string',
            ),
        ),
        array(
            '@context'    => 'https://schema.org',
            '@type'       => array( 'Organization', 'ComputerStore' ),
            '@id'         => home_url( '/#organization' ),
            'name'        => 'NSS Laptop Parts',
            'alternateName' => 'NSS Laptop Parts',
            'url'         => home_url( '/' ),
            'logo'        => array(
                '@type'   => 'ImageObject',
                'url'     => nss_logo_url(),
                'width'   => 1045,
                'height'  => 141,
            ),
            'image'       => nss_logo_url(),
            'description' => 'NSS Laptop Service Center provides professional laptop repair, spare parts and service across multiple cities in India.',
            'telephone'   => '+91-9711308884',
            'email'       => 'support@nsslaptopparts.in',
            'address'     => array(
                '@type'           => 'PostalAddress',
                'streetAddress'   => 'A 357, Gulab Bagh, Uttam Nagar, Near Nawada Metro Station Gate No 3',
                'addressLocality' => 'New Delhi',
                'addressRegion'   => 'Delhi',
                'postalCode'      => '110059',
                'addressCountry'  => 'IN',
            ),
            'openingHoursSpecification' => array(
                array(
                    '@type'     => 'OpeningHoursSpecification',
                    'dayOfWeek' => array( 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday' ),
                    'opens'     => '10:00',
                    'closes'    => '19:00',
                ),
                array(
                    '@type'     => 'OpeningHoursSpecification',
                    'dayOfWeek' => array( 'Sunday' ),
                    'opens'     => '11:00',
                    'closes'    => '17:00',
                ),
            ),
            'priceRange'  => '₹₹',
            'currenciesAccepted' => 'INR',
            'paymentAccepted'    => 'Cash, Credit Card, UPI',
            'areaServed'  => array_map( function ( $city ) {
                return array( '@type' => 'City', 'name' => $city );
            }, function_exists( 'nss_pp_facts' ) ? array_keys( nss_pp_facts()['cities'] ) : array( 'Delhi', 'Mumbai', 'Bangalore', 'Pune' ) ),
        ),
    );

    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) . '</script>' . "\n";
}
add_action( 'wp_head', 'nss_schema_website_org', 5 );


/* =====================================================
   2. SERVICE SCHEMA (cost products)
   Physical product schema is owned by WooCommerce / Rank Math so there is
   one authoritative Product entity, including variable-product support.
   ===================================================== */
function nss_schema_product() {
    if ( ! nss_is_product() ) return;
    $product = nss_get_current_product();
    if ( ! nss_is_cost_page( $product ) ) return;

    $price = $product->get_price();
    $description = nss_plain_text( $product->get_description() ?: $product->get_short_description() );
    $named = nss_pl_repair_of( $product );
    $photo = nss_pd_feed_images( $product->get_id(), nss_get_product_images( $product ), 'repairs' );
    $facts = nss_pp_facts();
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        '@id' => get_permalink() . '#service',
        'name' => $named ? $named['name'] : $product->get_name(),
        'description' => $description ?: $product->get_name(),
        'url' => get_permalink(),
        'image' => $photo,
        'provider' => array(
            '@type' => 'LocalBusiness', '@id' => home_url( '/#organization' ), 'name' => 'NSS Laptop Parts', 'url' => home_url( '/' ),
            'telephone' => '+91-9711308884', 'image' => nss_logo_url(),
            'address' => array( '@type' => 'PostalAddress', 'streetAddress' => 'A 357, Gulab Bagh, Uttam Nagar, Near Nawada Metro Station Gate No 3', 'addressLocality' => 'New Delhi', 'addressRegion' => 'Delhi', 'postalCode' => '110059', 'addressCountry' => 'IN' ),
        ),
        'serviceType' => $named ? $named['name'] : 'Laptop Repair',
        'areaServed' => array_map( function ( $city ) { return array( '@type' => 'City', 'name' => $city ); }, array_keys( $facts['cities'] ) ),
    );
    if ( $named ) $schema['brand'] = array( '@type' => 'Brand', 'name' => 'macbook' === $named['brand'] ? 'Apple' : str_replace( ' Surface', '', nss_pl_repair_brands()[ $named['brand'] ][0] ) );
    if ( '' !== $price ) {
        $schema['offers'] = array(
            '@type' => 'Offer',
            'url' => get_permalink(),
            'priceCurrency' => get_woocommerce_currency(),
            'price' => (string) wc_get_price_to_display( $product ),
            'priceSpecification' => array( '@type' => 'PriceSpecification', 'priceCurrency' => get_woocommerce_currency(), 'minPrice' => (string) wc_get_price_to_display( $product ) ),
            'availability' => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'seller' => array( '@id' => home_url( '/#organization' ) ),
        );
    }
    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) . '</script>' . "\n";
}
add_action( 'wp_head', 'nss_schema_product', 6 );


/* =====================================================
   3. FAQ PAGE SCHEMA (all product pages)
   ===================================================== */
function nss_schema_faq() {
    if ( ! nss_is_product() ) return;

    $product = nss_get_current_product();
    if ( ! $product ) return;
    $c = nss_pp_ctx();
    if ( ! $c ) return;

    $schema = nss_pf_schema( nss_pp_faqs( $c ) );

    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) . '</script>' . "\n";
}
add_action( 'wp_head', 'nss_schema_faq', 7 );

/* Cost listings describe a repair service. Keep plugins from also describing
 * the same listing as a physical Product alongside the Service above. */
add_filter( 'rank_math/json_ld', 'nss_service_schema_only', 99 );
function nss_service_schema_only( $data ) {
    if ( ! nss_is_product() || ! nss_is_cost_page( nss_get_current_product() ) ) return $data;
    foreach ( $data as $key => $entity ) {
        if ( is_array( $entity ) && in_array( 'Product', (array) ( $entity['@type'] ?? array() ), true ) ) unset( $data[ $key ] );
    }
    return $data;
}
add_filter( 'woocommerce_structured_data_product', 'nss_skip_service_product_schema' );
function nss_skip_service_product_schema( $data ) {
    return nss_is_product() && nss_is_cost_page( nss_get_current_product() ) ? array() : $data;
}


/* =====================================================
   4. BREADCRUMB SCHEMA (all pages)
   ===================================================== */
function nss_schema_breadcrumb() {
    /* Only run on singular product/page/post or archives */
    if ( is_front_page() ) return;

    $items    = array();
    $position = 1;

    /* Home */
    $items[] = array(
        '@type'    => 'ListItem',
        'position' => $position++,
        'name'     => 'Home',
        'item'     => home_url( '/' ),
    );

    if ( nss_is_product() ) {
        /* Shop */
        $shop_url = get_permalink( wc_get_page_id( 'shop' ) );
        $items[] = array(
            '@type'    => 'ListItem',
            'position' => $position++,
            'name'     => 'Shop',
            'item'     => $shop_url,
        );
        /* Primary category */
        $terms = get_the_terms( get_the_ID(), 'product_cat' );
        $brand_page = nss_schema_repair_brand( nss_get_current_product() );
        if ( $brand_page ) {
            /* Repair listing: Home > Laptop Repair Cost > brand page > listing */
            $items[1]['name'] = 'Laptop Repair Cost';
            $items[1]['item'] = nss_rc_url( 'hub' );
            $items[] = array( '@type' => 'ListItem', 'position' => $position++, 'name' => nss_rc_title( $brand_page ), 'item' => nss_rc_url( $brand_page ) );
        } elseif ( $terms && ! is_wp_error( $terms ) ) {
            $term = null; /* the deepest category, "Laptop Batteries" before "Laptop Parts" */
            $best = -1;
            foreach ( $terms as $t ) {
                $depth = count( get_ancestors( $t->term_id, 'product_cat', 'taxonomy' ) ) + ( 'laptop-parts' === $t->slug || 'uncategorized' === $t->slug ? 0 : 0.5 );
                if ( $depth > $best ) list( $term, $best ) = array( $t, $depth );
            }
            $items[] = array(
                '@type'    => 'ListItem',
                'position' => $position++,
                'name'     => $term->name,
                'item'     => get_term_link( $term ),
            );
        }
        /* Current product */
        $current = nss_get_current_product();
        $items[] = array(
            '@type'    => 'ListItem',
            'position' => $position++,
            'name'     => $current ? nss_pd_feed_title( $current->get_id(), $current->get_name(), nss_is_cost_page( $current ) ? 'repairs' : 'parts' ) : get_the_title(),
            'item'     => get_permalink(),
        );

    } elseif ( nss_is_product_category() ) {
        $term    = get_queried_object();
        $repair  = function_exists( 'nss_rt_current_term' ) && nss_rt_current_term();
        $items[] = array(
            '@type'    => 'ListItem',
            'position' => $position++,
            'name'     => $repair ? 'Laptop Repair Cost' : 'Shop',
            'item'     => $repair ? nss_rc_url( 'hub' ) : get_permalink( wc_get_page_id( 'shop' ) ),
        );
        $items[] = array(
            '@type'    => 'ListItem',
            'position' => $position++,
            'name'     => $term->name,
            'item'     => get_term_link( $term ),
        );

    } elseif ( is_singular() ) {
        $items[] = array(
            '@type'    => 'ListItem',
            'position' => $position++,
            'name'     => get_the_title(),
            'item'     => get_permalink(),
        );
    }

    if ( count( $items ) < 2 ) return;

    $schema = array(
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $items,
    );

    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'nss_schema_breadcrumb', 8 );

/* Key of the brand repair-cost page a repair listing belongs to, or ''. */
function nss_schema_repair_brand( $product ) {
    if ( ! $product || ! function_exists( 'nss_rc_brands' ) || ! nss_is_cost_page( $product ) ) return '';
    $brand = strtolower( nss_get_product_brand( $product ) );
    if ( '' === $brand && false !== stripos( $product->get_name(), 'macbook' ) ) $brand = 'apple';
    return isset( nss_rc_brands()[ $brand ] ) ? $brand : '';
}


/* =====================================================
   HELPER FUNCTIONS
   ===================================================== */

/**
 * Detect cost/service pages by slug keywords.
 */
function nss_is_cost_page( $product ) {
    if ( ! $product instanceof WC_Product ) return false;
    if ( in_array( (int) $product->get_id(), array( 12171, 12303 ), true ) ) return true; /* repairs with no "cost" in their address */
    $slug = $product->get_slug();
    return (
        strpos( $slug, '-cost' )             !== false ||
        strpos( $slug, 'replacement-cost' )  !== false ||
        strpos( $slug, 'repair-cost' )       !== false ||
        strpos( $slug, '-price' )            !== false
    );
}

/**
 * Get the brand from product attributes or name.
 */
function nss_get_product_brand( $product ) {
    /* Try WooCommerce attribute */
    $attr = $product->get_attribute( 'brand' ) ?: $product->get_attribute( 'pa_brand' );
    if ( $attr ) return sanitize_text_field( $attr );

    /* Fallback: infer from product name */
    $brands = array( 'HP', 'Dell', 'Lenovo', 'Acer', 'Asus', 'Apple', 'Samsung', 'Sony', 'Toshiba', 'MSI', 'Razer', 'LG', 'Huawei', 'Microsoft' );
    $name   = strtoupper( $product->get_name() );
    foreach ( $brands as $b ) {
        if ( strpos( $name, strtoupper( $b ) ) !== false ) return $b;
    }
    return '';
}

/**
 * Get product images as an array of URLs.
 */
function nss_get_product_images( $product ) {
    $images = array();
    $main   = get_the_post_thumbnail_url( $product->get_id(), 'woocommerce_single' );
    if ( $main ) $images[] = $main;

    $gallery_ids = $product->get_gallery_image_ids();
    foreach ( array_slice( $gallery_ids, 0, 4 ) as $id ) {
        $url = wp_get_attachment_image_url( $id, 'woocommerce_single' );
        if ( $url ) $images[] = $url;
    }
    return $images ?: array( nss_logo_url() );
}

/**
 * Get primary product category name.
 */
function nss_get_primary_category( $product ) {
    $terms = get_the_terms( $product->get_id(), 'product_cat' );
    if ( $terms && ! is_wp_error( $terms ) ) {
        return reset( $terms )->name;
    }
    return 'Laptop Parts';
}

/**
 * Get aggregate rating if reviews exist.
 */
function nss_get_aggregate_rating( $product ) {
    $count  = $product->get_review_count();
    $rating = $product->get_average_rating();
    if ( ! $count || ! $rating ) return null;
    return array(
        '@type'       => 'AggregateRating',
        'ratingValue' => number_format( (float) $rating, 1 ),
        'reviewCount' => (int) $count,
        'bestRating'  => '5',
        'worstRating' => '1',
    );
}

/**
 * Infer part type from product name for FAQ copy.
 */
function nss_get_part_type( $name ) {
    $parts = array(
        'battery'    => 'battery',
        'screen'     => 'screen',
        'display'    => 'display',
        'keyboard'   => 'keyboard',
        'charger'    => 'charger',
        'adapter'    => 'charger adapter',
        'fan'        => 'cooling fan',
        'motherboard'=> 'motherboard',
        'ram'        => 'RAM',
        'ssd'        => 'SSD',
        'hdd'        => 'hard drive',
        'hinge'      => 'hinge',
        'trackpad'   => 'trackpad',
        'touchpad'   => 'touchpad',
        'speaker'    => 'speaker',
        'webcam'     => 'webcam',
        'dc jack'    => 'DC jack',
    );
    $lower = strtolower( $name );
    foreach ( $parts as $key => $label ) {
        if ( strpos( $lower, $key ) !== false ) return $label;
    }
    return 'part';
}

