<?php
/**
 * NSS Laptop Parts — Schema Functions
 *
 * Outputs JSON-LD structured data for:
 *  - WebSite + Organization + LocalBusiness  (homepage)
 *  - Product                                  (product pages)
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
            'description'     => 'Genuine laptop parts, batteries, screens, keyboards and accessories for all major brands. Fast delivery across India.',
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
            '@type'       => array( 'Organization', 'LocalBusiness' ),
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
            'description' => 'NSS Laptop Service Center provides professional laptop repair, genuine spare parts, and service across multiple cities in India.',
            'telephone'   => '+91-9560998071',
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
            ),
            'priceRange'  => '₹₹',
            'currenciesAccepted' => 'INR',
            'paymentAccepted'    => 'Cash, Credit Card, UPI',
            'areaServed'  => array(
                array( '@type' => 'City', 'name' => 'Pune' ),
                array( '@type' => 'City', 'name' => 'Mumbai' ),
                array( '@type' => 'City', 'name' => 'Bangalore' ),
            ),
        ),
    );

    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) . '</script>' . "\n";
}
add_action( 'wp_head', 'nss_schema_website_org', 5 );


/* =====================================================
   2. PRODUCT SCHEMA (all WooCommerce product pages)
   ===================================================== */
function nss_schema_product() {
    if ( ! nss_is_product() ) return;

    $product = nss_get_current_product();
    if ( ! $product ) return;
    if ( ! $product instanceof WC_Product ) return;

    $is_cost_page = nss_is_cost_page( $product );
    $price        = $product->get_price();
    $sku          = $product->get_sku();
    $brand        = nss_get_product_brand( $product );
    $images       = nss_get_product_images( $product );
    $description  = wp_strip_all_tags( $product->get_description() ?: $product->get_short_description() );

    if ( $is_cost_page ) {
        /* Cost/service pages use Service schema */
        $schema = array(
            '@context'    => 'https://schema.org',
            '@type'       => 'Service',
            '@id'         => get_permalink() . '#service',
            'name'        => $product->get_name(),
            'description' => $description ?: $product->get_name() . ' — Professional repair service with genuine parts. Free pickup & delivery.',
            'url'         => get_permalink(),
            'image'       => $images,
            'provider'    => array( '@id' => home_url( '/#organization' ) ),
            'areaServed'  => array(
                array( '@type' => 'Country', 'name' => 'India' ),
            ),
            'serviceType' => 'Laptop Repair',
            'offers'      => array(
                '@type'         => 'Offer',
                'url'           => get_permalink(),
                'priceCurrency' => get_woocommerce_currency(),
                'price'         => $price,
                'priceValidUntil' => date( 'Y-m-d', strtotime( '+6 months' ) ),
                'availability'  => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'seller'        => array( '@id' => home_url( '/#organization' ) ),
            ),
        );
    } else {
        /* Genuine part pages use Product schema */
        $schema = array(
            '@context'    => 'https://schema.org',
            '@type'       => 'Product',
            '@id'         => get_permalink() . '#product',
            'name'        => $product->get_name(),
            'description' => $description,
            'url'         => get_permalink(),
            'image'       => $images,
            'sku'         => $sku ?: 'NSS-' . $product->get_id(),
            'mpn'         => $sku,
            'brand'       => array(
                '@type' => 'Brand',
                'name'  => $brand ?: 'Generic',
            ),
            'manufacturer' => $brand ? array( '@type' => 'Organization', 'name' => $brand ) : null,
            'category'    => nss_get_primary_category( $product ),
            'offers'      => array(
                '@type'         => 'Offer',
                'url'           => get_permalink(),
                'priceCurrency' => get_woocommerce_currency(),
                'price'         => $price,
                'priceValidUntil' => date( 'Y-m-d', strtotime( '+3 months' ) ),
                'itemCondition' => 'https://schema.org/NewCondition',
                'availability'  => $product->is_in_stock()
                    ? 'https://schema.org/InStock'
                    : 'https://schema.org/OutOfStock',
                'seller'        => array(
                    '@type' => 'Organization',
                    '@id'   => home_url( '/#organization' ),
                    'name'  => 'NSS Laptop Parts',
                    'url'   => home_url( '/' ),
                ),
                'hasMerchantReturnPolicy' => array(
                    '@type'               => 'MerchantReturnPolicy',
                    'applicableCountry'   => 'IN',
                    'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
                    'merchantReturnDays'  => 7,
                    'returnMethod'        => 'https://schema.org/ReturnByMail',
                    'merchantReturnLink'  => home_url( '/return-refund-policy/' ),
                ),
            ),
            'aggregateRating' => nss_get_aggregate_rating( $product ),
        );
        /* Remove null fields */
        $schema = array_filter( $schema, function( $v ) { return ! is_null( $v ); } );
    }

    if ( '' === $price ) unset( $schema['offers'] );

    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) . '</script>' . "\n";
}
add_action( 'wp_head', 'nss_schema_product', 6 );


/* =====================================================
   3. FAQ PAGE SCHEMA (cost pages only)
   ===================================================== */
function nss_schema_faq() {
    if ( ! nss_is_product() ) return;

    $product = nss_get_current_product();
    if ( ! $product ) return;
    if ( ! nss_is_cost_page( $product ) ) return;

    $faqs = nss_service_faqs( $product );

    $schema = array(
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => array_map( function( $faq ) {
            return array(
                '@type'          => 'Question',
                'name'           => $faq['q'],
                'acceptedAnswer' => array(
                    '@type' => 'Answer',
                    'text'  => $faq['a'],
                ),
            );
        }, $faqs ),
    );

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
        if ( $terms && ! is_wp_error( $terms ) ) {
            $term = reset( $terms );
            $items[] = array(
                '@type'    => 'ListItem',
                'position' => $position++,
                'name'     => $term->name,
                'item'     => get_term_link( $term ),
            );
        }
        /* Current product */
        $items[] = array(
            '@type'    => 'ListItem',
            'position' => $position++,
            'name'     => get_the_title(),
            'item'     => get_permalink(),
        );

    } elseif ( nss_is_product_category() ) {
        $term    = get_queried_object();
        $items[] = array(
            '@type'    => 'ListItem',
            'position' => $position++,
            'name'     => 'Shop',
            'item'     => get_permalink( wc_get_page_id( 'shop' ) ),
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


/* =====================================================
   HELPER FUNCTIONS
   ===================================================== */

/**
 * Detect cost/service pages by slug keywords.
 */
function nss_is_cost_page( $product ) {
    if ( ! $product instanceof WC_Product ) return false;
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

