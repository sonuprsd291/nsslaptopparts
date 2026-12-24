<?php
/**
 * Policy page corrections for Google Merchant Center (misrepresentation review).
 *
 * The policy pages are edited in WordPress, so these filters correct them at
 * render time without touching the stored content:
 *  - Shipping policy: a complete policy that states the free delivery, prepaid
 *    payment and dispatch time the site advertises everywhere else.
 *  - Terms: payment terms that say orders are prepaid only, and no "images are illustrative".
 *  - Any page: transit damage is covered by the 7-day replacement, matching the
 *    Return & Refund policy, instead of "not responsible".
 *  - Shipping & Return (/shipping-return/): had unfilled "[Your Email Address]"
 *    placeholders and different terms; now a summary of the two real policies.
 *  - Section headings: H5 -> H2 / H3, so each policy has a proper outline.
 *  - Privacy policy: states what inc/ga4-tracking.php sends to Google.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function nss_policy_replacements() {
    return array(
        'We are not responsible for any damages caused during transit but will assist in filing claims with courier partners where applicable.'
            => 'If your parcel arrives damaged, tell us within 7 days of delivery and we will replace the part or refund you under our Return &amp; Refund Policy.',
        'We accept online payments through secure and PCI-compliant gateways.'
            => 'We accept UPI, cards and netbanking through Razorpay, a secure and PCI-compliant gateway. All orders are prepaid. We do not offer Cash on Delivery.',
        'No order is confirmed until full payment is received.'
            => 'Orders are confirmed once payment is received.',
        'All images are for illustrative purposes only.'
            => 'Product photos show the part listed. If a photo and the model number in the description ever differ, contact us before ordering.',
    );
}

function nss_policy_shipping_html() {
    $returns = esc_url( home_url( '/return-refund-policy/' ) );
    $contact = esc_url( home_url( '/contact-us/' ) );
    return '<h2>Delivery charges</h2>'
        . '<p>Delivery is free on every order to any serviceable PIN code in India. There is no minimum order value.</p>'
        . '<h2>Payment</h2>'
        . '<p>Pay online by UPI, card or netbanking (Razorpay). We take prepaid orders only and do not offer Cash on Delivery. If you want to check that a part fits, talk to our support team on WhatsApp or by phone first, then place your order.</p>'
        . '<h2>Dispatch time</h2>'
        . '<p>Orders are dispatched within 1&ndash;3 business days (Monday to Saturday, excluding public holidays). If a part needs to be confirmed for your model, we contact you before dispatch.</p>'
        . '<h2>Delivery time</h2>'
        . '<p>Delivery time after dispatch depends on your location and our courier partner. Delays caused by weather, strikes or other events outside our control can happen, and we will keep you informed.</p>'
        . '<h2>Damaged or wrong parcel</h2>'
        . '<p>If your parcel arrives damaged, or you receive the wrong part, tell us within 7 days of delivery and we will replace it or refund you. See our <a href="' . $returns . '">Return &amp; Refund Policy</a>.</p>'
        . '<h2>Order cancellation</h2>'
        . '<p>You can cancel an order before it is dispatched by contacting us. Once dispatched, it follows the return process.</p>'
        . '<h2>Contact</h2>'
        . '<p>NSS Laptop Parts, A-357, Ground Floor, Gulab Bagh, Uttam Nagar, New Delhi 110059. Phone and WhatsApp +91 97113 08884, email support@nsslaptopparts.in. <a href="' . $contact . '">Contact us</a>.</p>';
}

/* Summary of the shipping policy and the Return & Refund Policy. Keep the
 * terms the same as those two pages. */
function nss_policy_shipping_return_html() {
    $ship    = esc_url( home_url( '/shipping-policy/' ) );
    $returns = esc_url( home_url( '/return-refund-policy/' ) );
    $contact = esc_url( home_url( '/contact-us/' ) );
    return '<h1>Shipping &amp; Return</h1><p>A summary of how we deliver orders and handle returns. The full terms are in our <a href="' . $ship . '">Shipping Policy</a> and <a href="' . $returns . '">Return &amp; Refund Policy</a>.</p>'
        . '<h2>Shipping</h2>'
        . '<ul><li>Delivery is free on every order to any serviceable PIN code in India.</li><li>Orders are dispatched within 1&ndash;3 business days, Monday to Saturday, excluding public holidays.</li><li>Delivery time after dispatch depends on your location and our courier partner.</li><li>Pay online by UPI, card or netbanking. We take prepaid orders only, with no Cash on Delivery.</li><li>We ship only within India.</li></ul>'
        . '<h2>What you can return</h2>'
        . '<p>You can ask for a replacement or refund within 7 days of delivery if the item is damaged, defective or not as described. It must be unused, in its original condition and packaging, with all accessories and labels.</p>'
        . '<h2>What cannot be returned</h2>'
        . '<ul><li>Items that have been used, installed or altered</li><li>Items with physical damage, burn marks or signs of tampering</li><li>Items ordered by mistake or no longer needed</li><li>Requests made more than 7 days after delivery</li></ul>'
        . '<h2>How to request a return</h2>'
        . '<ol><li>Email support@nsslaptopparts.in with your order ID, the reason and clear photos if the item is damaged or defective.</li><li>We check the request and guide you through the return.</li><li>Once approved, send the item to our return address. Return shipping charges may apply in some cases, unless the fault is ours.</li></ol>'
        . '<h2>Refunds</h2>'
        . '<p>After we receive and inspect the item, we replace it or refund you. Refunds go to your original payment method within 7&ndash;10 business days of approval.</p>'
        . '<h2>Contact</h2>'
        . '<p>NSS Laptop Parts, A-357, Ground Floor, Gulab Bagh, Uttam Nagar, New Delhi 110059. Phone and WhatsApp +91 97113 08884, email support@nsslaptopparts.in. <a href="' . $contact . '">Contact us</a>.</p>';
}

/* The saved policies use H5 for every heading. Numbered sections become H2,
 * the unnumbered ones inside a section H3. */
function nss_policy_headings( $html ) {
    return preg_replace_callback( '#<h5(\s[^>]*)?>(.*?)</h5>#is', function ( $m ) {
        $text = trim( html_entity_decode( strip_tags( $m[2] ), ENT_QUOTES, 'UTF-8' ) );
        $tag  = preg_match( '/^(\d+\.|Analytics)/', $text ) ? 'h2' : 'h3';
        return '<' . $tag . $m[1] . '>' . $m[2] . '</' . $tag . '>';
    }, $html );
}

function nss_policy_analytics_html() {
    return '<h5><strong>Analytics and ad measurement</strong></h5>'
        . '<p>We use Google Analytics to understand how visitors use our website and which pages lead to enquiries and orders. It records page visits, WhatsApp and call button clicks, enquiry form submissions and purchases.</p>'
        . '<p>When you send us an enquiry, place an order or are signed in to your account, we may share your email address, phone number and name with Google in hashed (scrambled) form, along with your city, state and PIN code. This helps us measure our website and advertising. Google may match it with Google accounts, as described in <a href="https://policies.google.com/technologies/partner-sites" rel="noopener">how Google uses information from sites that use its services</a>.</p>'
        . '<p>The hashed details are kept in your browser for up to 90 days so that later visits can be linked to your enquiry or order. You can clear them at any time by clearing this site\'s data in your browser. You can opt out of Google Analytics with <a href="https://tools.google.com/dlpage/gaoptout" rel="noopener">Google\'s browser add-on</a>, or email support@nsslaptopparts.in to ask us to delete your data.</p>';
}

add_filter( 'the_content', 'nss_policy_content', 20 );
function nss_policy_content( $content ) {
    if ( ! is_string( $content ) || ! function_exists( 'is_page' ) || ! is_page() ) return $content;
    if ( is_page( 'shipping-policy' ) ) return nss_policy_shipping_html();
    if ( is_page( 'shipping-return' ) ) return nss_policy_shipping_return_html();
    if ( is_page( 'privacy-policy' ) ) $content .= nss_policy_analytics_html();
    $content = strtr( $content, nss_policy_replacements() );
    foreach ( array( 'privacy-policy', 'terms-conditions', 'return-refund-policy', 'disclaimer' ) as $slug ) {
        if ( is_page( $slug ) ) return (string) nss_policy_headings( $content );
    }
    return $content;
}

/* Shipping page meta: Rank Math reads the saved page text, which still had the
 * old "not responsible for transit damage" line. */
function nss_policy_shipping_meta( $desc ) {
    if ( function_exists( 'is_page' ) && is_page( 'shipping-policy' ) ) {
        return 'Free delivery across India on every order. Dispatch in 1-3 business days, prepaid orders only, and damaged parcels replaced or refunded.';
    }
    return $desc;
}
add_filter( 'rank_math/frontend/description', 'nss_policy_shipping_meta', 30 );
add_filter( 'rank_math/opengraph/facebook/og_description', 'nss_policy_shipping_meta', 30 );
add_filter( 'rank_math/opengraph/twitter/twitter_description', 'nss_policy_shipping_meta', 30 );
