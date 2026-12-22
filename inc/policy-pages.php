<?php
/**
 * Policy page corrections for Google Merchant Center (misrepresentation review).
 *
 * The policy pages are edited in WordPress, so these filters correct them at
 * render time without touching the stored content:
 *  - Shipping policy: a complete policy that states the free delivery, Cash on
 *    Delivery and dispatch time the site advertises everywhere else.
 *  - Terms: payment terms that allow Cash on Delivery (the old text said no
 *    order is confirmed until full payment), and no "images are illustrative".
 *  - Any page: transit damage is covered by the 7-day replacement, matching the
 *    Return & Refund policy, instead of "not responsible".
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
            => 'We accept UPI, cards and netbanking through Razorpay, a secure and PCI-compliant gateway, and Cash on Delivery.',
        'No order is confirmed until full payment is received.'
            => 'Prepaid orders are confirmed once payment is received. Cash on Delivery orders are confirmed when placed and paid for on delivery.',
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
        . '<p>Pay online by UPI, card or netbanking (Razorpay), or choose Cash on Delivery at checkout.</p>'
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
    if ( is_page( 'privacy-policy' ) ) $content .= nss_policy_analytics_html();
    return strtr( $content, nss_policy_replacements() );
}

/* Shipping page meta: Rank Math reads the saved page text, which still had the
 * old "not responsible for transit damage" line. */
function nss_policy_shipping_meta( $desc ) {
    if ( function_exists( 'is_page' ) && is_page( 'shipping-policy' ) ) {
        return 'Free delivery across India on every order. Dispatch in 1-3 business days, Cash on Delivery available, and damaged parcels replaced or refunded.';
    }
    return $desc;
}
add_filter( 'rank_math/frontend/description', 'nss_policy_shipping_meta', 30 );
add_filter( 'rank_math/opengraph/facebook/og_description', 'nss_policy_shipping_meta', 30 );
add_filter( 'rank_math/opengraph/twitter/twitter_description', 'nss_policy_shipping_meta', 30 );
